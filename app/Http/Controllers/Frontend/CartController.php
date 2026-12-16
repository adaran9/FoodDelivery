<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartQuantityRequest;
use App\Interfaces\ICartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private ICartService $cartService;

    public function __construct(ICartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function AddToCart(int $id)
    {
        $this->cartService->addToCart($id);

        return redirect()->back()->with([
            'message' => 'Add to Cart Successfully',
            'alert-type' => 'success',
        ]);
    }

    public function updateCartQuanity(CartQuantityRequest $request)
    {
        $this->cartService->updateQuantity($request->validated('id'), $request->validated('quantity'));

        return response()->json([
            'message' => 'Quantity Updated',
            'alert-type' => 'success',
        ]);
    }

    public function CartRemove(Request $request)
    {
        $this->cartService->removeFromCart((int) $request->id);

        return response()->json([
            'message' => 'Cart Remove Successfully',
            'alert-type' => 'success',
        ]);
    }

    public function ApplyCoupon(Request $request)
    {
        return response()->json($this->cartService->applyCoupon($request->coupon_name));
    }

    public function CouponRemove()
    {
        $this->cartService->removeCoupon();

        return response()->json(['success' => 'Coupon Remove Successfully']);
    }

    public function ShopCheckout()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with([
                'message' => 'Please Login First',
                'alert-type' => 'success',
            ]);
        }

        if (!$this->cartService->hasItems()) {
            return redirect()->to('/')->with([
                'message' => 'Shopping at list one item',
                'alert-type' => 'error',
            ]);
        }

        $cart = $this->cartService->getCart();

        return view('frontend.checkout.view_checkout', compact('cart'));
    }
}
