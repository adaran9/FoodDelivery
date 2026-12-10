<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminLoginRequest;
use App\Http\Requests\AdminPasswordUpdateRequest;
use App\Http\Requests\AdminProfileUpdateRequest;
use App\Services\AdminAuthService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    protected AdminAuthService $adminAuthService;

    public function __construct(AdminAuthService $adminAuthService)
    {
        $this->adminAuthService = $adminAuthService;
    }

    public function AdminLogin()
    {
        return view('admin.login');
    }

    public function index()
    {
        return view('admin.index');
    }

    public function AdminLoginSubmit(AdminLoginRequest $request)
    {
        if ($this->adminAuthService->login($request->validated())) {
            return redirect()->route('admin.dashboard')->with('success', 'Login successful.');
        }

        return back()->withErrors(['error' => 'Invalid email or password.']);
    }

    public function AdminLogout()
    {
        $this->adminAuthService->logout();
        return redirect()->route('admin.login')->with('success', 'Logout successful.');
    }

    public function AdminForgotPassword()
    {
        return view('admin.forgot_password');
    }

    public function AdminPasswordSubmit(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $this->adminAuthService->sendResetPasswordEmail($request->email);
        return redirect()->route('admin.login')->with('success', 'Reset password link has been sent to your email.');
    }

    public function AdminResetPassword($token, $email)
    {
        if (!$this->adminAuthService->validateResetPasswordToken($email, $token)) {
            return redirect()->route('admin.login')->with('error', 'Reset password link is invalid.');
        }

        return view('admin.reset_password', compact('token', 'email'));
    }

    public function AdminResetPasswordSubmit(Request $request)
    {
        $request->validate([
            'password' => 'required|min:3|confirmed',
            'password_confirmation' => 'required|same:password',
        ]);

        $this->adminAuthService->resetPassword($request->email, $request->token, $request->password);

        return redirect()->route('admin.login')->with('success', 'Password has been reset successfully.');
    }

    public function AdminProfile()
    {
        $profileData = $this->adminAuthService->getProfile();
        return view('admin.admin_profile', compact('profileData'));
    }

    public function AdminProfileStore(AdminProfileUpdateRequest $request)
    {
        $this->adminAuthService->updateProfile($request->validated());

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function AdminChangePassword()
    {
        $profileData = $this->adminAuthService->getProfile();
        return view('admin.admin_change_password', compact('profileData'));
    }

    public function AdminPasswordUpdate(AdminPasswordUpdateRequest $request)
    {
        $this->adminAuthService->updatePassword($request->validated());

        return redirect()->back()->with('success', 'Password updated successfully.');
    }
}
