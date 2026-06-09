<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class VerifyBackup extends Command
{
    protected $signature = 'luminary:backup:verify
        {--manifest= : Specific manifest path to verify}
        {--path= : Override configured backup path}';

    protected $description = 'Verify the latest Luminary backup manifest and write restore-drill evidence.';

    public function handle(): int
    {
        $diskName = config('luminary.backups.disk', 'local');
        $path = trim((string) ($this->option('path') ?: config('luminary.backups.path', 'backups')), '/');
        $disk = Storage::disk($diskName);
        $manifestPath = $this->option('manifest') ?: $this->latestManifest($disk, $path);

        if (! $manifestPath || ! $disk->exists($manifestPath)) {
            $this->error('No backup manifest was found.');

            return self::FAILURE;
        }

        $manifest = json_decode($disk->get($manifestPath), true, 512, JSON_THROW_ON_ERROR);
        $backupPath = $manifest['path'] ?? null;

        if (! is_string($backupPath) || ! $disk->exists($backupPath)) {
            $this->writeEvidence($disk, $path, $manifestPath, false, 'Backup file referenced by manifest was not found.');
            $this->error('Backup file referenced by manifest was not found.');

            return self::FAILURE;
        }

        $actualChecksum = hash('sha256', $disk->get($backupPath));
        $expectedChecksum = $manifest['sha256'] ?? null;
        $passed = hash_equals((string) $expectedChecksum, $actualChecksum);
        $message = $passed ? 'Backup checksum verified.' : 'Backup checksum mismatch.';

        $this->writeEvidence($disk, $path, $manifestPath, $passed, $message, [
            'backup_path' => $backupPath,
            'expected_sha256' => $expectedChecksum,
            'actual_sha256' => $actualChecksum,
            'table_counts' => $manifest['table_counts'] ?? [],
        ]);

        $passed ? $this->info($message) : $this->error($message);

        return $passed ? self::SUCCESS : self::FAILURE;
    }

    private function latestManifest($disk, string $path): ?string
    {
        return collect($disk->files($path))
            ->filter(fn (string $file): bool => str_ends_with($file, '.manifest.json'))
            ->sortByDesc(fn (string $file): int => $disk->lastModified($file))
            ->first();
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function writeEvidence($disk, string $path, string $manifestPath, bool $passed, string $message, array $extra = []): void
    {
        $evidencePath = "{$path}/restore-drills/restore-drill-".now()->format('Ymd-His').'.json';
        $disk->makeDirectory("{$path}/restore-drills");
        $disk->put($evidencePath, json_encode([
            'application' => 'Luminary',
            'checked_at' => now()->toIso8601String(),
            'manifest_path' => $manifestPath,
            'passed' => $passed,
            'message' => $message,
            ...$extra,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }
}
