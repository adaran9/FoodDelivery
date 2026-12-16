<?php

namespace App\Http\Controllers;
use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Interfaces\IUserService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private IUserService $userService;

    /**
     * @param IUserService $userService
     */
    public function __construct(IUserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function index()
    {
        return view('frontend.index');
    }

    /**
     * @param ProfileUpdateRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function profileStore(ProfileUpdateRequest $request)
    {
        $this->userService->updateProfile(Auth::user()->id, $request->validated());

        return redirect()->back()->with([
            'message' => 'Profile Updated Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function userLogout()
    {
        Auth::guard('web')->logout();
        return redirect()->route('login')->with([
            'success' => 'You have been logged out.',
        ]);
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function changePassword()
    {
        return view('frontend.dashboard.change_password');
    }

    /**
     * @param PasswordUpdateRequest $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function userPasswordUpdate(PasswordUpdateRequest $request)
    {
        $this->userService->updatePassword(Auth::user()->id, $request->validated());

        return back()->with([
            'message' => 'Password Changed Successfully',
            'alert-type' => 'success',
        ]);
    }

}
