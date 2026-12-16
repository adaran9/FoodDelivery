<?php

namespace App\Interfaces;


interface ICityService
{
    public function createCity(array $data);

    public function updateCity(int $id, array $data);
    public function deleteCity(int $id);
    public function findCityById(int $id);

    public function getAllCities();
}
