<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\AuthResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $data = $request->validated();

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return $this->errorResponse( null, 'Invalid credentials', 401);
        }

        if (! $user->can('dashboard.access')) {
            return $this->errorResponse(
                null,
                'Unauthorized',
                403
            );
        }

        $token = $user->createToken('admin_token')->plainTextToken;

        return $this->successResponse(['user' => new AuthResource($user), 'token' => $token], 'Admin logged in successfully', 200);

    }

    public function logout()
    {
        auth()->user()->tokens()->delete();

        return $this->successResponse(null, 'Admin logged out successfully', 200);
    }
}
