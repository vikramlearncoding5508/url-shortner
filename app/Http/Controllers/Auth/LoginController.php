<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(){
        return view('auth.login');
    }

    public function submitLogin(LoginRequest $request){
        $credentialsOnly = $request->only('email', 'password');
        if (Auth::attempt($credentialsOnly))
        {
            $user = Auth::user();

            // Flash messages after login
            session()->flash('success', trans('messages.login_success'));

            return response()->json([
                'success' => true,
                'redirect_url' => route('dashboard')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => trans('messages.wrong_credentials')
        ], 400);
    }

    public function logout()
    {
        Auth::guard('web')->logout();
        return response()->json([
                'success' => true,
                'redirect_url' => route('login'),
        ]);
    }
}
