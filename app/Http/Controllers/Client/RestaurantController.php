<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Interfaces\IProductService;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    private IProductService $productService;

    public function __construct(IProductService $productService)
    {
        $this->productService = $productService;
    }

    public function ChangeStatus(Request $request)
    {
        $this->productService->changeStatus((int) $request->product_id, $request->status);
        return response()->json(['success' => 'Status Change Successfully']);
    }
}
