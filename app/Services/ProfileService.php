<?php

namespace App\Services;

use App\Models\User;
use App\Interfaces\IProfileService;
use Illuminate\Support\Facades\Hash;

class ProfileService implements IProfileService
{
    /**
     * @param int $userId
     * @param array $data
     * @return void
     */
    public function updateProfile(int $userId, array $data): void
    {
        $user = User::findOrFail($userId);

        $user->fill($data);

        if (array_key_exists('email', $data) && $user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
    }

    /**
     * @param int $userId
     * @return void
     */
    public function deleteAccount(int $userId): void
    {
        $user = User::findOrFail($userId);

        $user->delete();
    }
}
