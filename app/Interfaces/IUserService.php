<?php

namespace App\Interfaces;

interface IUserService
{
    public function updateProfile(int $userId, array $data);

    public function updatePassword(int $userId, array $data);


}
