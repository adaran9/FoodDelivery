<?php

namespace App\Http\Controllers\Client;

use App\Http\Requests\ReportSearchRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\ReportService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ClientReportController extends Controller
{
    /**
     * @var ReportService
     */
    private ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }
    public function ClientAllReports()
    {
        return view('client.backend.report.all_report');
    }
//    public function ClientSearchByDate(Request $request){
//        $date = new DateTime($request->date);
//        $formatDate = $date->format('d F Y');
//
//        $cid = Auth::guard('client')->id();
//
//        $orders = Order::where('order_date',$formatDate)
//            ->whereHas('OrderItems', function ($query) use ($cid){
//                $query->where('client_id',$cid);
//            })
//            ->latest()
//            ->get();
//
//        $orderItemGroupData = OrderItem::with(['order','product'])
//            ->whereIn('order_id',$orders->pluck('id'))
//            ->where('client_id',$cid)
//            ->orderBy('order_id','desc')
//            ->get()
//            ->groupBy('order_id');
//
//        return view('client.backend.report.search_by_date',compact('orderItemGroupData','formatDate'));
//    }
    public function ClientSearchByDate(ReportSearchRequest $request)
    {
        $result = $this->reportService->getClientOrdersByDate($request->date, Auth::guard('client')->id());
        return view('client.backend.report.search_by_date', $result);
    }
//    public function ClientSearchByMonth(Request $request){
//        $month = $request->month;
//        $years = $request->year_name;
//
//        $cid = Auth::guard('client')->id();
//
//        $orders = Order::where('order_month',$month)->where('order_year',$years)
//            ->whereHas('OrderItems', function ($query) use ($cid){
//                $query->where('client_id',$cid);
//            })
//            ->latest()
//            ->get();
//
//        $orderItemGroupData = OrderItem::with(['order','product'])
//            ->whereIn('order_id',$orders->pluck('id'))
//            ->where('client_id',$cid)
//            ->orderBy('order_id','desc')
//            ->get()
//            ->groupBy('order_id');
//
//        return view('client.backend.report.search_by_month',compact('orderItemGroupData','month','years'));
//    }
//    // End Method
    public function ClientSearchByMonth(ReportSearchRequest $request)
    {
        $result = $this->reportService->getClientOrdersByMonth($request->month, $request->year_name, Auth::guard('client')->id());
        return view('client.backend.report.search_by_month', $result);
    }
//    public function ClientSearchByYear(Request $request){
//
//        $years = $request->year;
//
//        $cid = Auth::guard('client')->id();
//
//        $orders = Order::where('order_year',$years)
//            ->whereHas('OrderItems', function ($query) use ($cid){
//                $query->where('client_id',$cid);
//            })
//            ->latest()
//            ->get();
//
//        $orderItemGroupData = OrderItem::with(['order','product'])
//            ->whereIn('order_id',$orders->pluck('id'))
//            ->where('client_id',$cid)
//            ->orderBy('order_id','desc')
//            ->get()
//            ->groupBy('order_id');
//
//        return view('client.backend.report.search_by_year',compact('orderItemGroupData','years'));
//    }
    public function ClientSearchByYear(ReportSearchRequest $request)
    {
        $result = $this->reportService->getClientOrdersByYear($request->year, Auth::guard('client')->id());
        return view('client.backend.report.search_by_year', $result);
    }
}
