<?php

namespace App\Services;

use App\Interfaces\IManageOrderService;
use App\Models\Order;
use App\Models\OrderItem;

class ManageOrderService implements IManageOrderService
{
    public function getOrdersByStatus(string $status)
    {
        return Order::where('status', $status)->orderBy('id', 'desc')->get();
    }

    public function getOrderDetails(int $id)
    {
        $order = Order::with('user')->findOrFail($id);
        $orderItem = OrderItem::with('product')->where('order_id', $id)->get();

        $totalPrice = $orderItem->sum(fn($item) => $item->price * $item->qty);

        return compact('order', 'orderItem', 'totalPrice');
    }

    public function updateOrderStatus(int $id, string $status)
    {
        Order::findOrFail($id)->update(['status' => $status]);
    }

    public function getClientOrderDetails(int $id)
    {
        $clientId = auth('client')->id();
        $order = Order::with('user')->findOrFail($id);
        $orderItem = OrderItem::with('product')->where('order_id', $id)->where('client_id', $clientId)->get();

        $totalPrice = $orderItem->sum(fn($item) => $item->price * $item->qty);

        return compact('order', 'orderItem', 'totalPrice');
    }

    public function getAllClientOrders(int $clientId)
    {
        return OrderItem::with(['product', 'order'])
            ->where('client_id', $clientId)
            ->get()
            ->groupBy('order_id');
    }

    public function getUserOrders(int $userId)
    {
        return Order::where('user_id', $userId)->orderBy('id', 'desc')->get();
    }

    public function getUserOrderDetails(int $id, int $userId)
    {
        $order = Order::with('user')->where('id', $id)->where('user_id', $userId)->firstOrFail();
        $orderItems = OrderItem::with('product')->where('order_id', $id)->get();

        $totalPrice = $orderItems->sum(fn($item) => $item->price * $item->qty);

        return compact('order', 'orderItems', 'totalPrice');
    }

    public function getInvoiceData(int $id, int $userId)
    {
        return $this->getUserOrderDetails($id, $userId);
    }
}
