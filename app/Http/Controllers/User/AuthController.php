<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\AuthResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
        ]);

        $user->assignRole('customer');

        $token = $user->createToken('user_token')->plainTextToken;

        return $this->successResponse(['user' => new AuthResource($user), 'token' => $token], 'User registered successfully', 201);
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return $this->errorResponse(null, 'Invalid credentials', 401);
        }

        $token = $user->createToken('user_token')->plainTextToken;

        return $this->successResponse(['user' => new AuthResource($user), 'token' => $token], 'User logged in successfully', 200);
    }

public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return $this->successResponse(null, 'User logged out successfully');
}
}
