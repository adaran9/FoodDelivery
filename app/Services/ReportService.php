<?php

namespace App\Services;

use App\Interfaces\IReportService;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;

class ReportService implements IReportService
{
    public function getOrdersByDate(string $date)
    {
        $formattedDate = Carbon::parse($date)->format('d F Y');
        $orders = Order::where('order_date', $formattedDate)->latest()->get();

        return [
            'orderDate' => $orders,
            'formatDate' => $formattedDate,
        ];
    }

    public function getOrdersByMonth(string $month, string $year)
    {
        $orders = Order::where('order_month', $month)
            ->where('order_year', $year)
            ->latest()
            ->get();

        return [
            'orderMonth' => $orders,
            'month' => $month,
            'years' => $year,
        ];
    }

    public function getOrdersByYear(string $year)
    {
        $orders = Order::where('order_year', $year)->latest()->get();

        return [
            'orderYear' => $orders,
            'years' => $year,
        ];
    }

    public function getClientOrdersByDate(string $date, int $clientId)
    {
        $formattedDate = Carbon::parse($date)->format('d F Y');
        $orders = Order::where('order_date', $formattedDate)
            ->whereHas('orderItem', fn($query) => $query->where('client_id', $clientId))
            ->latest()
            ->get();

        $orderItemGroupData = $this->groupOrderItemsByOrders($orders->pluck('id'), $clientId);

        return [
            'orderItemGroupData' => $orderItemGroupData,
            'formatDate' => $formattedDate,
        ];
    }

    public function getClientOrdersByMonth(string $month, string $year, int $clientId)
    {
        $orders = Order::where('order_month', $month)
            ->where('order_year', $year)
            ->whereHas('orderItem', fn($query) => $query->where('client_id', $clientId))
            ->latest()
            ->get();

        $orderItemGroupData = $this->groupOrderItemsByOrders($orders->pluck('id'), $clientId);

        return [
            'orderItemGroupData' => $orderItemGroupData,
            'month' => $month,
            'years' => $year,
        ];
    }

    public function getClientOrdersByYear(string $year, int $clientId)
    {
        $orders = Order::where('order_year', $year)
            ->whereHas('orderItem', fn($query) => $query->where('client_id', $clientId))
            ->latest()
            ->get();

        $orderItemGroupData = $this->groupOrderItemsByOrders($orders->pluck('id'), $clientId);

        return [
            'orderItemGroupData' => $orderItemGroupData,
            'years' => $year,
        ];
    }

    private function groupOrderItemsByOrders($orderIds, int $clientId)
    {
        return OrderItem::with(['order', 'product'])
            ->whereIn('order_id', $orderIds)
            ->where('client_id', $clientId)
            ->orderBy('order_id', 'desc')
            ->get()
            ->groupBy('order_id');
    }
}
