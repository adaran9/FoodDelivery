<?php

namespace App\Interfaces;


interface IAdminRestaurantService
{
    public function getPendingRestaurants();

    public function getApprovedRestaurants();

    public function changeClientStatus(array $data);


}
