<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();

        return $this->successResponse(
            $roles,
            'Roles retrieved successfully'
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        $role = Role::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        if (! empty($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }

        return $this->successResponse(
            $role->load('permissions'),
            'Role created successfully',
            201
        );
    }

    public function show(string $id)
    {
        $role = Role::with('permissions')->find($id);

        if (! $role) {
            return $this->errorResponse(
                null,
                'Role not found',
                404
            );
        }

        return $this->successResponse(
            $role,
            'Role retrieved successfully'
        );
    }

    public function update(Request $request, string $id)
    {
        $role = Role::find($id);

        if (! $role) {
            return $this->errorResponse(
                null,
                'Role not found',
                404
            );
        }

        if ($role->name === 'super_admin') {
            return $this->errorResponse(
                null,
                'Super Admin cannot be modified',
                403
            );
        }

        $data = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')
                    ->where('guard_name', $role->guard_name)
                    ->ignore($role->id),
            ],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        if (isset($data['name'])) {
            $role->name = $data['name'];
            $role->save();
        }

        if (array_key_exists('permissions', $data)) {
            $role->syncPermissions($data['permissions']);
        }

        return $this->successResponse(
            $role->load('permissions'),
            'Role updated successfully'
        );
    }

    public function destroy(string $id)
    {
        $role = Role::find($id);

        if (! $role) {
            return $this->errorResponse(
                null,
                'Role not found',
                404
            );
        }

        if (in_array($role->name, ['super_admin', 'admin', 'customer'])) {
            return $this->errorResponse(
                null,
                'This role cannot be deleted',
                403
            );
        }

        if ($role->users()->exists()) {
            return $this->errorResponse(
                null,
                'Cannot delete a role assigned to users',
                422
            );
        }

        $role->delete();

        return $this->successResponse(
            null,
            'Role deleted successfully'
        );
    }
}
