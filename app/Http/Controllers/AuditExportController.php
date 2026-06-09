<?php

namespace App\Http\Controllers;

use App\Models\VerificationLog;
use Spatie\Activitylog\Models\Activity;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditExportController extends Controller
{
    public function activity(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');

            fputcsv($output, ['event', 'user', 'subject', 'subject_id', 'event_hash', 'time']);

            Activity::query()
                ->with('causer')
                ->latest()
                ->chunk(500, function ($activities) use ($output): void {
                    foreach ($activities as $activity) {
                        fputcsv($output, [
                            $activity->event ?? $activity->description,
                            $activity->causer?->name ?? 'System',
                            class_basename($activity->subject_type),
                            $activity->subject_id,
                            (string) $activity->properties->get('event_hash'),
                            $activity->created_at?->toIso8601String(),
                        ]);
                    }
                });

            fclose($output);
        }, 'luminary-audit-activity-'.now()->format('Ymd-His').'.csv', $this->headers());
    }

    public function verification(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');

            fputcsv($output, ['uuid_searched', 'drug', 'result_status', 'ip_address', 'time']);

            VerificationLog::query()
                ->with('medicineUnit.drugType')
                ->latest()
                ->chunk(500, function ($logs) use ($output): void {
                    foreach ($logs as $log) {
                        fputcsv($output, [
                            $log->uuid_searched,
                            $log->medicineUnit?->drugType?->name,
                            $log->result_status,
                            $log->ip_address,
                            $log->created_at?->toIso8601String(),
                        ]);
                    }
                });

            fclose($output);
        }, 'luminary-verification-logs-'.now()->format('Ymd-His').'.csv', $this->headers());
    }

    /**
     * @return array<string, string>
     */
    private function headers(): array
    {
        return [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ];
    }
}
