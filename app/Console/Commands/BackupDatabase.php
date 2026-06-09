<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    protected $signature = 'luminary:backup
        {--dry-run : Show backup target and checks without writing a backup}
        {--path= : Override configured backup path}';

    protected $description = 'Create a Luminary database backup with checksum manifest and retention cleanup.';

    public function handle(): int
    {
        $diskName = config('luminary.backups.disk', 'local');
        $path = trim((string) ($this->option('path') ?: config('luminary.backups.path', 'backups')), '/');
        $disk = Storage::disk($diskName);
        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");
        $timestamp = now()->format('Ymd-His');
        $baseName = "luminary-{$connection}-{$timestamp}";

        if ($this->option('dry-run')) {
            $this->info("Backup dry run passed for {$driver} on disk [{$diskName}] at [{$path}].");
            $this->line('Core table counts: '.json_encode($this->tableCounts(), JSON_THROW_ON_ERROR));

            return self::SUCCESS;
        }

        $disk->makeDirectory($path);

        $relativePath = match ($driver) {
            'sqlite' => $this->backupSqlite($disk, $path, $baseName),
            'mysql', 'mariadb' => $this->backupMysql($disk, $path, $baseName, $connection),
            default => throw new \RuntimeException("Automated backups are not configured for the [{$driver}] database driver."),
        };

        if ((bool) config('luminary.backups.encrypt', false)) {
            $relativePath = $this->encryptBackup($disk, $relativePath);
        }

        $manifest = [
            'application' => 'Luminary',
            'created_at' => now()->toIso8601String(),
            'disk' => $diskName,
            'path' => $relativePath,
            'driver' => $driver,
            'connection' => $connection,
            'encrypted' => str_ends_with($relativePath, '.enc'),
            'size_bytes' => strlen($disk->get($relativePath)),
            'sha256' => hash('sha256', $disk->get($relativePath)),
            'table_counts' => $this->tableCounts(),
        ];

        $manifestPath = "{$path}/{$baseName}.manifest.json";
        $disk->put($manifestPath, json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));

        $this->pruneOldBackups($disk, $path);
        $this->info("Backup written to [{$relativePath}].");
        $this->info("Manifest written to [{$manifestPath}].");

        return self::SUCCESS;
    }

    private function backupSqlite($disk, string $path, string $baseName): string
    {
        $databasePath = config('database.connections.sqlite.database');

        if (! is_string($databasePath) || ! is_file($databasePath)) {
            throw new \RuntimeException('SQLite database file was not found.');
        }

        $relativePath = "{$path}/{$baseName}.sqlite";
        $disk->put($relativePath, fopen($databasePath, 'r'));

        return $relativePath;
    }

    private function backupMysql($disk, string $path, string $baseName, string $connection): string
    {
        $config = config("database.connections.{$connection}");
        $relativePath = "{$path}/{$baseName}.sql";
        $command = [
            'mysqldump',
            '--single-transaction',
            '--quick',
            '--host='.$config['host'],
            '--port='.$config['port'],
            '--user='.$config['username'],
        ];

        if (! empty($config['password'])) {
            $command[] = '--password='.$config['password'];
        }

        if (! empty($config['unix_socket'])) {
            $command[] = '--socket='.$config['unix_socket'];
        }

        $command[] = $config['database'];

        $process = new Process($command);
        $process->setTimeout(300);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new \RuntimeException(trim($process->getErrorOutput()) ?: 'mysqldump failed.');
        }

        $disk->put($relativePath, $process->getOutput());

        return $relativePath;
    }

    private function encryptBackup($disk, string $relativePath): string
    {
        $encryptedPath = $relativePath.'.enc';
        $disk->put($encryptedPath, Crypt::encryptString($disk->get($relativePath)));
        $disk->delete($relativePath);

        return $encryptedPath;
    }

    /**
     * @return array<string, int|null>
     */
    private function tableCounts(): array
    {
        $counts = [];

        foreach (['users', 'organizations', 'drug_types', 'licenses', 'batches', 'medicine_units', 'transfers', 'verification_logs'] as $table) {
            $counts[$table] = Schema::hasTable($table) ? DB::table($table)->count() : null;
        }

        return $counts;
    }

    private function pruneOldBackups($disk, string $path): void
    {
        $retentionDays = (int) config('luminary.backups.retention_days', 30);

        if ($retentionDays < 1) {
            return;
        }

        $cutoff = now()->subDays($retentionDays)->timestamp;

        foreach ($disk->files($path) as $file) {
            if ($disk->lastModified($file) < $cutoff) {
                $disk->delete($file);
            }
        }
    }
}
