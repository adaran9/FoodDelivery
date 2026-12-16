<?php

namespace App\Http\Controllers\Client;

use App\Http\Requests\ReportSearchRequest;
use App\Interfaces\IReportService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ClientReportController extends Controller
{
    /**
     * @var ReportService
     */
    private IReportService $reportService;

    public function __construct(IReportService $reportService)
    {
        $this->reportService = $reportService;
    }
    public function ClientAllReports()
    {
        return view('client.backend.report.all_report');
    }
    public function ClientSearchByDate(ReportSearchRequest $request)
    {
        $result = $this->reportService->getClientOrdersByDate($request->date, Auth::guard('client')->id());
        return view('client.backend.report.search_by_date', $result);
    }
    public function ClientSearchByMonth(ReportSearchRequest $request)
    {
        $result = $this->reportService->getClientOrdersByMonth($request->month, $request->year_name, Auth::guard('client')->id());
        return view('client.backend.report.search_by_month', $result);
    }
    public function ClientSearchByYear(ReportSearchRequest $request)
    {
        $result = $this->reportService->getClientOrdersByYear($request->year, Auth::guard('client')->id());
        return view('client.backend.report.search_by_year', $result);
    }
}
