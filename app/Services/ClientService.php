<?php

namespace App\Services;

use App\Interfaces\IClientService;
use App\Models\City;
use App\Models\Client;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientService implements IClientService
{
    public function registerClient(array $data): void
    {
        Client::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'role' => 'client',
            'status' => 0,
        ]);
    }

    public function loginClient(array $data): bool
    {
        return Auth::guard('client')->attempt($data);
    }

    public function getClientProfile()
    {
        return Auth::guard('client')->user();
    }

    public function getAllCities(): object
    {
        return City::all();
    }

    public function updateClientProfile(array $data): void
    {
        $client = $this->getClientProfile();

        if (isset($data['photo'])) {
            $data['photo'] = $data['photo']->store('upload/client_images', 'public');
        }

        if (isset($data['cover_photo'])) {
            $data['cover_photo'] = $data['cover_photo']->store('upload/client_images', 'public');
        }

        $client->update($data);
    }

    public function updateClientPassword(array $data): void
    {
        $client = $this->getClientProfile();

        if (!Hash::check($data['old_password'], $client->password)) {
            throw new \Exception('Old Password does not match');
        }

        $client->update([
            'password' => Hash::make($data['new_password']),
        ]);
    }

    public function paginateClients(int $perPage): LengthAwarePaginator
    {
        return Client::paginate($perPage);
    }
}
