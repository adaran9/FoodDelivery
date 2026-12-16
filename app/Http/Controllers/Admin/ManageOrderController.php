<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\IManageOrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ManageOrderController extends Controller
{
    private IManageOrderService $orderService;

    public function __construct(IManageOrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function PendingOrder()
    {
        $allData = $this->orderService->getOrdersByStatus('Pending');
        return view('admin.backend.order.pending_order', compact('allData'));
    }

    public function ConfirmOrder()
    {
        $allData = $this->orderService->getOrdersByStatus('confirm');
        return view('admin.backend.order.confirm_order', compact('allData'));
    }

    public function ProcessingOrder()
    {
        $allData = $this->orderService->getOrdersByStatus('processing');
        return view('admin.backend.order.processing_order', compact('allData'));
    }

    public function DeliverdOrder()
    {
        $allData = $this->orderService->getOrdersByStatus('deliverd');
        return view('admin.backend.order.deliverd_order', compact('allData'));
    }
    public function AdminOrderDetails(int $id)
    {
        $details = $this->orderService->getOrderDetails($id);
        return view('admin.backend.order.admin_order_details', $details);
    }
    public function PendingToConfirm(int $id)
    {
        $this->orderService->updateOrderStatus($id, 'confirm');
        return redirect()->route('confirm.order')->with('success', 'Order Confirmed Successfully');
    }

    public function ConfirmToProcessing(int $id)
    {
        $this->orderService->updateOrderStatus($id, 'processing');
        return redirect()->route('processing.order')->with('success', 'Order Moved to Processing Successfully');
    }

    public function ProcessingToDiliverd(int $id)
    {
        $this->orderService->updateOrderStatus($id, 'deliverd');
        return redirect()->route('deliverd.order')->with('success', 'Order Delivered Successfully');
    }

    public function ClientOrderDetails(int $id)
    {
        $details = $this->orderService->getClientOrderDetails($id);
        return view('client.backend.order.client_order_details', $details);
    }

    public function AllClientOrders()
    {
        $orderItemGroupData = $this->orderService->getAllClientOrders(Auth::guard('client')->id());
        return view('client.backend.order.all_orders', compact('orderItemGroupData'));
    }

    public function UserOrderList()
    {
        $allUserOrder = $this->orderService->getUserOrders(Auth::id());
        return view('frontend.dashboard.order.order_list', compact('allUserOrder'));
    }

    public function UserOrderDetails(int $id)
    {
        $orderDetails = $this->orderService->getUserOrderDetails($id, Auth::id());
        $order = $orderDetails['order'];
        $orderItem = $orderDetails['orderItems'];
        return view('frontend.dashboard.order.order_details',compact("orderItem", 'order'));
    }

    public function UserInvoiceDownload(int $id)
    {
        $invoiceData = $this->orderService->getInvoiceData($id, Auth::id());
        $order = $invoiceData['order'];
        $orderItem = $invoiceData['orderItems']; // Extract the order items

        $pdf = Pdf::loadView('frontend.dashboard.order.invoice_download', compact('order', 'orderItem'))
            ->setPaper('a4')
            ->setOption(['tempDir' => public_path(), 'chroot' => public_path()]);

        return $pdf->download('invoice.pdf');
    }
}
