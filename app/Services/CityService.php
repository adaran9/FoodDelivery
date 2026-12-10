<?php

namespace App\Services;

use App\Interfaces\ICategoryService;
use App\Interfaces\ICityService;
use App\Models\City;

class CityService implements ICityService
{
    public function createCity(array $data)
    {
        $data['city_slug'] = strtolower(str_replace(' ', '-', $data['city_name']));
        City::create($data);
    }

    public function updateCity(int $id, array $data)
    {
        $data['city_slug'] = strtolower(str_replace(' ', '-', $data['city_name']));
        $city = City::findOrFail($id);
        $city->update($data);
    }

    public function deleteCity(int $id)
    {
        City::findOrFail($id)->delete();
    }

    public function findCityById(int $id)
    {
        return City::findOrFail($id);
    }

   public function getAllCities()
   {
       return City::all();
   }
}
