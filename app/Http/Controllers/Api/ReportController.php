<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function activityReport(Request $request, ReportService $reportService)
    {
        $validated = $request->validate([
            'period' => ['nullable', 'string', Rule::in(['1m', '3m', '6m', '1y'])],
        ]);

        $period = $validated['period'] ?? '1y';

        $reportData = $reportService->getBorrowerActivityReport(
            $request->user(),
            $period
        );

        return response()->json([
            'message' => __('app.report_retrieved'),
            'data'    => $reportData,
        ], 200);
    }
}
