<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\SalesReportRequest;
use App\Services\PdfService;
use App\Services\SalesReportService;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function sales(SalesReportRequest $request, SalesReportService $reports, PdfService $pdf): Response
    {
        $report = $reports->build(
            Carbon::parse($request->validated('from')),
            Carbon::parse($request->validated('to')),
        );

        $filename = __('sales-report').'-'.$report['from']->format('Y-m-d').'-'.$report['to']->format('Y-m-d').'.pdf';

        return $pdf->download('pdf.sales-report', [
            'report' => $report,
            'generatedBy' => $request->user()->name,
        ], $filename);
    }
}
