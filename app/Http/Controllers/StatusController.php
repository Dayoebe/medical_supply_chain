<?php

namespace App\Http\Controllers;

use App\Services\OperationalStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class StatusController extends Controller
{
    public function __invoke(OperationalStatusService $statusService): View
    {
        $snapshot = $statusService->snapshot();

        return view('pages.public.status', [
            'overallStatus' => $snapshot['overall'],
            'checkedAt' => $snapshot['checked_at'],
            'components' => $snapshot['components'],
        ]);
    }

    public function json(OperationalStatusService $statusService): JsonResponse
    {
        $snapshot = $statusService->snapshot();

        return response()->json([
            'status' => $snapshot['overall'],
            'checked_at' => $snapshot['checked_at']->toIso8601String(),
            'components' => $snapshot['components'],
            'monitoring_provider_url' => config('luminary.operations.monitoring_provider_url'),
            'incident_report_url' => config('luminary.operations.incident_report_url'),
        ]);
    }
}
