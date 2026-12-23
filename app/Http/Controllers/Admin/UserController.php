<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $users = User::whereHas('roles', function ($query) {
                $query->where('name', 'customer');
            })->get();

            return $this->successResponse(UserResource::collection($users), 'Users retrieved successfully');
        } catch (\Throwable $e) {

            Log::error('Failed to create sauce: '.$e->getMessage());

            return $this->errorResponse(null, 'Failed to create sauce', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        try {
            $validatedData = $request->validated();

            $user = User::create($validatedData);

            $user->assignRole('customer');

            return $this->successResponse(new UserResource($user), 'User created successfully', 201);
        }
        catch (\Throwable $e)
        {
            Log::error('Failed to create sauce: '.$e->getMessage());

            return $this->errorResponse(null, 'Failed to create sauce', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $customer)
    {
        try {
            return $this->successResponse(new UserResource($customer), 'User retrieved successfully');
        } catch (\Throwable $e) {
            Log::error('Failed to create sauce: '.$e->getMessage());

            return $this->errorResponse(null, 'Failed to create sauce', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */

public function update(UpdateUserRequest $request, User $customer)
{
    $validatedData = $request->validated();

    $customer->update($validatedData);

    return $this->successResponse(
        new UserResource($customer->refresh()),
        'User updated successfully'
    );
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $customer)
    {
        try {
            $customer->delete();

            return $this->successResponse(null, 'User deleted successfully');
        } catch (\Throwable $e) {

            Log::error('Failed to create sauce: '.$e->getMessage());
            return $this->errorResponse(null, 'Failed to create sauce', 500);
        }
    }
}
