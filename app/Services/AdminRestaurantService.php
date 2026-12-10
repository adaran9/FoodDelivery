<?php

namespace App\Services;

use App\Interfaces\IAdminRestaurantService;
use App\Models\Client;
use App\Models\Product;

class AdminRestaurantService implements IAdminRestaurantService
{
    public function getPendingRestaurants()
    {
        return Client::where('status', 0)->get();
    }

    public function getApprovedRestaurants()
    {
        return Client::where('status', 1)->get();
    }

    public function changeClientStatus(array $data)
    {
        $client = Client::findOrFail($data['client_id']);
        $client->status = $data['status'];
        $client->save();

        Product::where('client_id', $data['client_id'])->update(['status' => $data['status']]);
    }
}
