<?php

namespace App\Services;

use App\Mail\Websitemail;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use App\Interfaces\IAdminAuthService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AdminAuthService implements IAdminAuthService
{
    public function login(array $credentials): bool
    {
        return Auth::guard('admin')->attempt($credentials);
    }

    public function logout(): void
    {
        Auth::guard('admin')->logout();
    }

    public function sendResetPasswordEmail(string $email): void
    {
        $admin = Admin::where('email', $email)->firstOrFail();

        $token = hash('sha256', time());
        $admin->update(['token' => $token]);

        $resetLink = route('admin.reset_password', ['token' => $token, 'email' => $email]);

        $subject = "Reset Password";
        $message = "Please click on the link below to reset your password:<br>";
        $message .= "<a href='" . $resetLink . "'>Click Here</a>";

        Mail::to($email)->send(new Websitemail($subject, $message));
    }

    public function validateResetPasswordToken(string $email, string $token): bool
    {
        return Admin::where('email', $email)->where('token', $token)->exists();
    }

    public function resetPassword(string $email, string $token, string $password): void
    {
        $admin = Admin::where('email', $email)->where('token', $token)->firstOrFail();

        $admin->update([
            'password' => Hash::make($password),
            'token' => null,
        ]);
    }

    public function getProfile()
    {
        return Auth::guard('admin')->user();
    }

    public function updateProfile(array $data): void
    {
        $admin = $this->getProfile();

        if (isset($data['photo'])) {
            $data['photo'] = $data['photo']->store('upload/admin_images', 'public');
        }

        $admin->update($data);
    }

    public function updatePassword(array $data): void
    {
        $admin = $this->getProfile();

        if (!Hash::check($data['old_password'], $admin->password)) {
            throw new \Exception('Old password does not match.');
        }

        $admin->update(['password' => Hash::make($data['new_password'])]);
    }
}
