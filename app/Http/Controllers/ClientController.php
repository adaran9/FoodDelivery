<?php

namespace App\Http\Controllers;

use App\Http\Requests\Client\ClientRegisterRequest;
use App\Http\Requests\Client\ClientLoginRequest;
use App\Http\Requests\Client\ClientProfileUpdateRequest;
use App\Http\Requests\Client\ClientPasswordUpdateRequest;
use App\Models\City;
use App\Services\ClientService;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    private ClientService $clientService;

    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;
    }

    public function clientLogin()
    {
        return view('client.client_login');
    }

    public function clientRegister()
    {
        return view('client.client_register');
    }

    public function clientRegisterSubmit(ClientRegisterRequest $request)
    {
        $this->clientService->registerClient($request->validated());

        return redirect()->route('client.login')->with([
            'message' => 'Client Registered Successfully',
            'alert-type' => 'success',
        ]);
    }

    public function clientLoginSubmit(ClientLoginRequest $request)
    {
        if ($this->clientService->loginClient($request->validated())) {
            return redirect()->route('client.dashboard')->with('success', 'Login Successfully');
        }

        return redirect()->route('client.login')->with('error', 'Invalid Credentials');
    }

    public function clientDashboard()
    {
        return view('client.index');
    }

    public function clientLogout()
    {
        Auth::guard('client')->logout();

        return redirect()->route('client.login')->with('success', 'Logout Success');
    }

    public function clientProfile()
    {
        $profileData = Auth::guard('client')->user(); // Authenticated client
        $city = City::all(); // Fetch cities

        return view('client.client_profile', compact('profileData', 'city'));
    }


    public function clientProfileStore(ClientProfileUpdateRequest $request)
    {
        $this->clientService->updateClientProfile($request->validated());

        return redirect()->back()->with([
            'message' => 'Profile Updated Successfully',
            'alert-type' => 'success',
        ]);
    }

    public function clientChangePassword()
    {
        $profileData = $this->clientService->getClientProfile();

        return view('client.client_change_password', compact('profileData'));
    }

    public function clientPasswordUpdate(ClientPasswordUpdateRequest $request)
    {
        $this->clientService->updateClientPassword($request->validated());

        return redirect()->back()->with([
            'message' => 'Password Changed Successfully',
            'alert-type' => 'success',
        ]);
    }

    public function clientForgotPassword()
    {
        return view('client.forgot_password');
    }
}
