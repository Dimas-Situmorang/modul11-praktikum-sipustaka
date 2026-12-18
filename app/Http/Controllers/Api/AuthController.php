<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::create($request->safe()->only(['name', 'email', 'password']));
        $token = $user->createToken($request->input('device_name', 'mobile'))->plainTextToken;

        return response()->json(['data' => ['user' => $user->only(['id', 'name', 'email']), 'token' => $token]], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (! Auth::attempt($credentials)) {
            return response()->json(['message' => 'Email atau kata sandi tidak sesuai.'], 401);
        }
        $user = User::where('email', $credentials['email'])->firstOrFail();
        $token = $user->createToken($request->input('device_name', 'mobile'))->plainTextToken;

        return response()->json(['data' => ['user' => $user->only(['id', 'name', 'email']), 'token' => $token]]);
    }

    public function me(Request $request)
    {
        return response()->json(['data' => $request->user()->only(['id', 'name', 'email'])]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }
}
