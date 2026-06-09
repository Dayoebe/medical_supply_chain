<?php

namespace App\Console\Commands;

use App\Models\MedicineUnit;
use App\Services\VerificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PerformanceSmokeTest extends Command
{
    protected $signature = 'luminary:performance-smoke
        {--iterations= : Number of verification checks to run}
        {--uuid= : Specific medicine unit UUID to verify}
        {--path= : Override configured performance report path}';

    protected $description = 'Run a lightweight verification performance smoke test and write a JSON report.';

    public function handle(VerificationService $verificationService): int
    {
        $iterations = max(1, min(1000, (int) ($this->option('iterations') ?: config('luminary.performance.default_iterations', 50))));
        $targetP95 = (float) config('luminary.performance.verification_p95_target_ms', 750);
        $path = trim((string) ($this->option('path') ?: config('luminary.performance.report_path', 'performance')), '/');
        $uuid = $this->option('uuid') ?: MedicineUnit::query()->inRandomOrder()->value('uuid') ?: (string) Str::uuid();
        $durations = [];
        $statuses = [];

        for ($i = 0; $i < $iterations; $i++) {
            $started = hrtime(true);
            $result = $verificationService->verify((string) $uuid);
            $durations[] = (hrtime(true) - $started) / 1_000_000;
            $statuses[$result['status']] = ($statuses[$result['status']] ?? 0) + 1;
        }

        sort($durations);

        $average = array_sum($durations) / count($durations);
        $p95Index = max(0, (int) ceil(count($durations) * 0.95) - 1);
        $p95 = $durations[$p95Index];
        $passed = $p95 <= $targetP95;

        $report = [
            'application' => 'Luminary',
            'created_at' => now()->toIso8601String(),
            'scenario' => 'public verification service smoke test',
            'uuid' => $uuid,
            'iterations' => $iterations,
            'status_counts' => $statuses,
            'average_ms' => round($average, 2),
            'p95_ms' => round($p95, 2),
            'target_p95_ms' => $targetP95,
            'passed' => $passed,
        ];

        Storage::disk('local')->makeDirectory($path);
        $reportPath = "{$path}/luminary-performance-".now()->format('Ymd-His').'.json';
        Storage::disk('local')->put($reportPath, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));

        $this->line("Average: {$report['average_ms']}ms");
        $this->line("P95: {$report['p95_ms']}ms");
        $this->info("Report written to [{$reportPath}].");

        if (! $passed) {
            $this->error("P95 exceeded the {$targetP95}ms target.");
        }

        return $passed ? self::SUCCESS : self::FAILURE;
    }
}
