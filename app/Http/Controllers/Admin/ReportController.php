<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportSearchRequest;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use DateTime;

class ReportController extends Controller
{
    /**
     * @var ReportService
     */
    private ReportService $reportService;

    /**
     * @param ReportService $reportService
     */
    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function AdminAllReports()
    {
        return view('admin.backend.report.all_report');
    }

    /**
     * @param ReportSearchRequest $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function AdminSearchByDate(ReportSearchRequest $request)
    {
        $result = $this->reportService->getOrdersByDate($request->date);
        return view('admin.backend.report.search_by_date', $result);
    }

    /**
     * @param ReportSearchRequest $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function AdminSearchByMonth(ReportSearchRequest $request)
    {
        $result = $this->reportService->getOrdersByMonth($request->month, $request->year_name);
        return view('admin.backend.report.search_by_month', $result);
    }

    /**
     * @param ReportSearchRequest $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function AdminSearchByYear(ReportSearchRequest $request)
    {
        $result = $this->reportService->getOrdersByYear($request->year);
        return view('admin.backend.report.search_by_year', $result);
    }
}
