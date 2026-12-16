<?php

namespace App\Services;

use App\Interfaces\IOrderService;
use App\Models\Admin;
use App\Models\Order;
use App\Models\OrderItem;
use App\Notifications\OrderComplete;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Session;

class OrderService implements IOrderService
{
    public function placeCashOrder(array $customer): void
    {
        [$amount, $totalAmount] = $this->cartTotals();

        $this->createOrder($customer, [
            'payment_type' => 'Cash On Delivery',
            'payment_method' => 'Cash On Delivery',
            'currency' => 'USD',
            'amount' => $amount,
            'total_amount' => $totalAmount,
        ]);

        $this->clearCart();

        Notification::send(Admin::where('role', 'admin')->get(), new OrderComplete($customer['name']));
    }

    public function placeStripeOrder(array $customer, string $stripeToken): void
    {
        [$amount, $totalAmount] = $this->cartTotals();

        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        $charge = \Stripe\Charge::create([
            // charge the discounted total; Stripe needs whole cents
            'amount' => (int) round($totalAmount * 100),
            'currency' => 'usd',
            'description' => 'EasyFood  Delivery',
            'source' => $stripeToken,
            'metadata' => ['order_id' => '6735'],
        ]);

        $this->createOrder($customer, [
            'payment_type' => $charge->payment_method,
            'payment_method' => 'Stripe',
            'currency' => $charge->currency,
            'transaction_id' => $charge->balance_transaction,
            'amount' => $amount,
            'total_amount' => $totalAmount,
            'order_number' => $charge->metadata->order_id,
        ]);

        $this->clearCart();
    }

    public function markNotificationAsRead(string $notificationId): int
    {
        $admin = Auth::guard('admin')->user();
        $admin->notifications()->where('id', $notificationId)->first()?->markAsRead();

        return $admin->unreadNotifications()->count();
    }

    /** @return array{0: float, 1: float} cart total and total after coupon */
    private function cartTotals(): array
    {
        $amount = 0;
        foreach (Session::get('cart', []) as $item) {
            $amount += $item['price'] * $item['quantity'];
        }

        $totalAmount = Session::has('coupon') ? Session::get('coupon')['discount_amount'] : $amount;

        return [$amount, $totalAmount];
    }

    private function createOrder(array $customer, array $payment): void
    {
        DB::transaction(function () use ($customer, $payment) {
            $now = Carbon::now();

            $orderId = Order::insertGetId([
                'user_id' => Auth::id(),
                'name' => $customer['name'],
                'email' => $customer['email'],
                'phone' => $customer['phone'],
                'address' => $customer['address'],
                ...$payment,
                'invoice_no' => 'easyshop' . mt_rand(10000000, 99999999),
                'order_date' => $now->format('d F Y'),
                'order_month' => $now->format('F'),
                'order_year' => $now->format('Y'),
                'status' => 'Pending',
                'created_at' => $now,
            ]);

            foreach (Session::get('cart', []) as $item) {
                OrderItem::insert([
                    'order_id' => $orderId,
                    'product_id' => $item['id'],
                    'client_id' => $item['client_id'],
                    'qty' => $item['quantity'],
                    'price' => $item['price'],
                    'created_at' => $now,
                ]);
            }
        });
    }

    private function clearCart(): void
    {
        Session::forget(['coupon', 'cart']);
    }
}
