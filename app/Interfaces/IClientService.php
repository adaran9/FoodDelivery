<?php

namespace App\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface IClientService
{
    public function registerClient(array $data): void;

    public function loginClient(array $data): bool;

    public function getClientProfile();

    public function getAllCities(): object;

    public function updateClientProfile(array $data): void;

    public function updateClientPassword(array $data): void;

    public function paginateClients(int $perPage): LengthAwarePaginator;
}
