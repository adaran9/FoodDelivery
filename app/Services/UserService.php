<?php

namespace App\Services;

use App\Interfaces\IUserService;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserService implements IUserService
{
    public function updateProfile(int $userId, array $data): void
    {
        $user = User::findOrFail($userId);

        if (isset($data['photo'])) {
            $oldPhotoPath = $user->photo;
            $photoPath = $data['photo']->store('upload/user_images', 'public');

            $user->photo = $photoPath;

            if ($oldPhotoPath) {
                Storage::disk('public')->delete($oldPhotoPath);
            }
        }

        $user->fill($data);
        $user->save();
    }

    public function updatePassword(int $userId, array $data): void
    {
        $user = User::findOrFail($userId);

        if (!Hash::check($data['old_password'], $user->password)) {
            throw new \Exception('Old password does not match');
        }

        $user->password = Hash::make($data['new_password']);
        $user->save();
    }
}
