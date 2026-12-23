<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // قايمة الأدمنز
    public function index()
    {
        $admins = User::role('admin')->get(['id', 'name', 'phone', 'email']);

        return $this->successResponse($admins, 'Admins retrieved successfully');
    }

    // إضافة أدمن
    public function store(Request $request)
    {
        // في store()
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:users,phone',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $admin = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        $admin->assignRole('admin');
        $admin->syncPermissions($data['permissions'] ?? []);

        return $this->successResponse($this->format($admin), 'Admin created successfully', 201);
    }

    // عرض أدمن (عشان فورم التعديل)
    public function show(User $admin)
    {
        if (! $admin->hasRole('admin')) {
            return $this->errorResponse(null, 'Admin not found', 404);
        }

        return $this->successResponse($this->format($admin), 'Admin retrieved successfully');
    }

    // تعديل أدمن
    public function update(Request $request, User $admin)
    {
        if (! $admin->hasRole('admin')) {
            return $this->errorResponse(null, 'Admin not found', 404);
        }

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'sometimes|required|string|unique:users,phone,'.$admin->id,
            'email' => 'sometimes|required|email|unique:users,email,' . $admin->id,
            'password' => 'nullable|string|min:8',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $admin->fill($request->only(['name', 'phone', 'email']));

        if (! empty($data['password'])) {
            $admin->password = $data['password'];
        }

        $admin->save();

        if (array_key_exists('permissions', $data)) {
            $admin->syncPermissions($data['permissions']);
        }

        return $this->successResponse($this->format($admin), 'Admin updated successfully');
    }

    // شكل الرد: بيانات الأدمن + أسامي صلاحياته
    private function format(User $admin): array
    {
        return [
            'id' => $admin->id,
            'name' => $admin->name,
            'phone' => $admin->phone,
            'email' => $admin->email,
            'permissions' => $admin->getDirectPermissions()->pluck('name'),
        ];
    }
}
