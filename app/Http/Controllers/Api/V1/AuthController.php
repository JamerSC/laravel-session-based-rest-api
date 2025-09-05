<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\LoginRequest;
use App\Http\Requests\V1\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        // validate fields
        $fields = $request->validated();

        // create user
        $user = User::create([
            'name'=> $fields['name'],
            'email'=> $fields['email'],
            'password'=> bcrypt($fields['password']),
        ]);

        // auth-login after register
        Auth::login($user); // session based

        // response
        return response()->json([
            'message'=> 'User registered successufully!',
            'user'=> $user,
        ], 200);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if(!Auth::attempt($credentials)) {
            return response()->json([
                'message'=> 'Invalid email or password',
            ], 401);
        }

        return response()->json([
            'message'=> 'Login successfully',
            'user'=> Auth::user()
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();

        return response()->json([
            'message'=> 'Logged out',
        ], 200);
    }
}
