<?php

namespace App\Interfaces;

interface IAdminAuthService
{
    public function login(array $credentials): bool;

    public function logout(): void;

    public function sendResetPasswordEmail(string $email): void;

    public function validateResetPasswordToken(string $email, string $token): bool;

    public function resetPassword(string $email, string $token, string $password): void;

    public function getProfile();

    public function updateProfile(array $data): void;

    public function updatePassword(array $data): void;
}
