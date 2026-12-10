<?php

namespace App\Interfaces;

interface IProfileService
{
    /**
     * @param int $userId
     * @param array $data
     * @return void
     */
    public function updateProfile(int $userId, array $data): void;

    /**
     * @param int $userId
     * @return void
     */
    public function deleteAccount(int $userId): void;
}
