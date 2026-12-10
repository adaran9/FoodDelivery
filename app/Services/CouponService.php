<?php

namespace App\Services;

use App\Interfaces\ICouponService;
use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CouponService implements ICouponService
{
    public function getAllCoupons()
    {
        $clientId = Auth::guard('client')->id();
        return Coupon::where('client_id', $clientId)->latest()->get();
    }

    public function createCoupon(array $data): void
    {
        $data['client_id'] = Auth::guard('client')->id();
        $data['coupon_name'] = strtoupper($data['coupon_name']);
        $data['created_at'] = Carbon::now();

        Coupon::create($data);
    }

    public function findCouponById(int $id): Coupon
    {
        return Coupon::findOrFail($id);
    }

    public function updateCoupon(int $id, array $data): void
    {
        $coupon = $this->findCouponById($id);

        $data['coupon_name'] = strtoupper($data['coupon_name']);
        $data['created_at'] = Carbon::now();

        $coupon->update($data);
    }

    public function deleteCoupon(int $id): void
    {
        $coupon = $this->findCouponById($id);
        $coupon->delete();
    }
}
