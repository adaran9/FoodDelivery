<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Interfaces\ICouponService;
use Illuminate\Http\RedirectResponse;

class CouponController extends Controller
{
    private ICouponService $couponService;

    public function __construct(ICouponService $couponService)
    {
        $this->couponService = $couponService;
    }

    public function AllCoupon()
    {
        $coupon = $this->couponService->getAllCoupons();
        return view('client.backend.coupon.all_coupon', compact('coupon'));
    }

    public function AddCoupon()
    {
        return view('client.backend.coupon.add_coupon');
    }

    public function StoreCoupon(CouponRequest $request): RedirectResponse
    {
        $this->couponService->createCoupon($request->validated());

        return redirect()->route('all.coupon')->with('success', 'Coupon inserted successfully.');
    }

    public function EditCoupon(int $id)
    {
        $coupon = $this->couponService->findCouponById($id);
        return view('client.backend.coupon.edit_coupon', compact('coupon'));
    }

    public function UpdateCoupon(CouponRequest $request, int $id): RedirectResponse
    {
        $this->couponService->updateCoupon($id, $request->validated());

        return redirect()->route('all.coupon')->with('success', 'Coupon updated successfully.');
    }

    public function DeleteCoupon(int $id): RedirectResponse
    {
        $this->couponService->deleteCoupon($id);

        return redirect()->back()->with('success', 'Coupon deleted successfully.');
    }
}
