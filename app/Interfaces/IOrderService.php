<?php

namespace App\Interfaces;

interface IOrderService
{
    public function placeCashOrder(array $customer): void;

    public function placeStripeOrder(array $customer, string $stripeToken): void;

    /** Marks the admin's notification as read and returns the unread count. */
    public function markNotificationAsRead(string $notificationId): int;
}
