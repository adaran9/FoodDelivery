<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Interfaces\IOrderService;

class OrderController extends Controller
{
    private IOrderService $orderService;

    public function __construct(IOrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function CashOrder(CheckoutRequest $request)
    {
        $this->orderService->placeCashOrder($request->validated());

        return $this->thanks();
    }

    public function StripeOrder(CheckoutRequest $request)
    {
        $this->orderService->placeStripeOrder($request->validated(), (string) $request->input('stripeToken'));

        return $this->thanks();
    }

    public function MarkAsRead(string $notification)
    {
        return response()->json(['count' => $this->orderService->markNotificationAsRead($notification)]);
    }

    private function thanks()
    {
        return view('frontend.checkout.thanks')->with([
            'message' => 'Order Placed Successfully',
            'alert-type' => 'success',
        ]);
    }
}
