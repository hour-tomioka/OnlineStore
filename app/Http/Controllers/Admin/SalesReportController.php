<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesReportService;
use Illuminate\Http\JsonResponse;

/**
 * JSON for the dashboard charts (fetched by resources/js/admin-dashboard.js).
 */
class SalesReportController extends Controller
{
    public function __invoke(SalesReportService $report): JsonResponse
    {
        return response()->json($report->lastThirtyDays());
    }
}
