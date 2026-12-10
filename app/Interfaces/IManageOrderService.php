<?php

namespace App\Interfaces;


interface IManageOrderService
{
    public function getOrdersByStatus(string $status);
    public function getOrderDetails(int $id);
    public function updateOrderStatus(int $id, string $status);
    public function getClientOrderDetails(int $id);
    public function getAllClientOrders(int $clientId);
    public function getUserOrders(int $userId);
    public function getUserOrderDetails(int $id, int $userId);
    public function getInvoiceData(int $id, int $userId);
}
