<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientStatusRequest;
use App\Interfaces\IAdminRestaurantService;

class AdminRestaurantController extends Controller
{
    private IAdminRestaurantService $adminRestaurantService;

    public function __construct(IAdminRestaurantService $adminRestaurantService)
    {
        $this->adminRestaurantService = $adminRestaurantService;
    }

    public function PendingRestaurant()
    {
        $client = $this->adminRestaurantService->getPendingRestaurants();
        return view('admin.backend.restaurant.pending_restaurant', compact('client'));
    }

    public function ClientChangeStatus(ClientStatusRequest $request)
    {
        try {
            $this->adminRestaurantService->changeClientStatus($request->validated());
            return response()->json(['success' => 'Status Changed Successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to change status'], 500);
        }
    }

    public function ApproveRestaurant()
    {
        $client = $this->adminRestaurantService->getApprovedRestaurants();
        return view('admin.backend.restaurant.approve_restaurant', compact('client'));
    }
}
