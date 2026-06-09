<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class RestoreBackup extends Command
{
    protected $signature = 'luminary:backup:restore
        {manifest : Backup manifest path}
        {--force : Actually restore the backup}
        {--skip-current-backup : Do not attempt to back up the current state before restore}';

    protected $description = 'Restore a Luminary database backup from a verified manifest. Requires --force.';

    public function handle(): int
    {
        $diskName = config('luminary.backups.disk', 'local');
        $disk = Storage::disk($diskName);
        $manifestPath = (string) $this->argument('manifest');

        if (! $disk->exists($manifestPath)) {
            $this->error('Manifest file was not found.');

            return self::FAILURE;
        }

        $manifest = json_decode($disk->get($manifestPath), true, 512, JSON_THROW_ON_ERROR);
        $backupPath = $manifest['path'] ?? null;

        if (! is_string($backupPath) || ! $disk->exists($backupPath)) {
            $this->error('Backup file referenced by manifest was not found.');

            return self::FAILURE;
        }

        $actualChecksum = hash('sha256', $disk->get($backupPath));

        if (! hash_equals((string) ($manifest['sha256'] ?? ''), $actualChecksum)) {
            $this->error('Backup checksum mismatch. Restore aborted.');

            return self::FAILURE;
        }

        if (! $this->option('force')) {
            $this->warn('Backup verified. Re-run with --force to restore.');

            return self::SUCCESS;
        }

        if (! $this->option('skip-current-backup')) {
            $this->info('Creating a pre-restore backup of the current state.');
            $exitCode = Artisan::call('luminary:backup');

            if ($exitCode !== self::SUCCESS) {
                $this->error('Pre-restore backup failed. Use --skip-current-backup only after operator approval.');

                return self::FAILURE;
            }
        }

        $payload = $this->backupPayload($disk, $backupPath, (bool) ($manifest['encrypted'] ?? false));
        $driver = config('database.connections.'.config('database.default').'.driver');

        match ($driver) {
            'sqlite' => $this->restoreSqlite($payload),
            'mysql', 'mariadb' => $this->restoreMysql($payload),
            default => throw new \RuntimeException("Restore is not configured for the [{$driver}] database driver."),
        };

        $this->writeEvidence($disk, dirname($manifestPath), $manifestPath, $backupPath);
        $this->info('Restore completed. Run migrations, cache rebuilds, and smoke checks before reopening production.');

        return self::SUCCESS;
    }

    private function backupPayload($disk, string $backupPath, bool $encrypted): string
    {
        $payload = $disk->get($backupPath);

        return $encrypted ? Crypt::decryptString($payload) : $payload;
    }

    private function restoreSqlite(string $payload): void
    {
        $databasePath = config('database.connections.sqlite.database');

        if (! is_string($databasePath)) {
            throw new \RuntimeException('SQLite database path is not configured.');
        }

        file_put_contents($databasePath, $payload, LOCK_EX);
    }

    private function restoreMysql(string $payload): void
    {
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $command = [
            'mysql',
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
        $process->setInput($payload);
        $process->setTimeout(300);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new \RuntimeException(trim($process->getErrorOutput()) ?: 'mysql restore failed.');
        }
    }

    private function writeEvidence($disk, string $path, string $manifestPath, string $backupPath): void
    {
        $evidencePath = "{$path}/restore-drills/restore-".now()->format('Ymd-His').'.json';
        $disk->makeDirectory("{$path}/restore-drills");
        $disk->put($evidencePath, json_encode([
            'application' => 'Luminary',
            'restored_at' => now()->toIso8601String(),
            'manifest_path' => $manifestPath,
            'backup_path' => $backupPath,
            'operator_confirmation' => '--force',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }
}
