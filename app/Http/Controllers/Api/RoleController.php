<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RoleController extends ApiController
{
    /**
     * Get all roles.
     */
    public function index(): JsonResponse
    {
        try {
            $roles = Role::with('permissions')->get();

            return $this->success(
                $roles->map(fn ($role) => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'slug' => $role->slug,
                    'description' => $role->description,
                    'permissions_count' => $role->permissions->count(),
                    'permissions' => $role->permissions->map(fn ($perm) => [
                        'id' => $perm->id,
                        'name' => $perm->name,
                        'slug' => $perm->slug,
                    ]),
                ]),
                'Roles retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->serverError('Error fetching roles: ' . $e->getMessage());
        }
    }

    /**
     * Get single role with permissions.
     */
    public function show(Role $role): JsonResponse
    {
        try {
            $role->load('permissions');

            return $this->success([
                'id' => $role->id,
                'name' => $role->name,
                'slug' => $role->slug,
                'description' => $role->description,
                'permissions' => $role->permissions->map(fn ($perm) => [
                    'id' => $perm->id,
                    'name' => $perm->name,
                    'slug' => $perm->slug,
                    'description' => $perm->description,
                ]),
            ], 'Role retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError('Error fetching role: ' . $e->getMessage());
        }
    }

    /**
     * Update role (admin only).
     */
    public function update(Request $request, Role $role): JsonResponse
    {
        try {
            // Cannot update system roles
            if (in_array($role->slug, ['admin', 'teacher', 'student'])) {
                return $this->forbidden('Tidak dapat mengubah role sistem');
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255|unique:roles,name,' . $role->id,
                'description' => 'sometimes|nullable|string|max:255',
                'permissions' => 'sometimes|required|array',
                'permissions.*' => 'integer|exists:permissions,id',
            ], [
                'name.unique' => 'Nama role sudah digunakan',
                'permissions.*.exists' => 'Permission tidak ditemukan',
            ]);

            if (isset($validated['name'])) {
                $role->update(['name' => $validated['name']]);
            }

            if (isset($validated['description'])) {
                $role->update(['description' => $validated['description']]);
            }

            if (isset($validated['permissions'])) {
                $role->permissions()->sync($validated['permissions']);
            }

            $role->load('permissions');

            return $this->success([
                'id' => $role->id,
                'name' => $role->name,
                'slug' => $role->slug,
                'description' => $role->description,
                'permissions' => $role->permissions->map(fn ($perm) => [
                    'id' => $perm->id,
                    'name' => $perm->name,
                    'slug' => $perm->slug,
                ]),
            ], 'Role updated successfully');
        } catch (ValidationException $e) {
            return $this->validationError($e->errors(), 'Validation failed');
        } catch (\Exception $e) {
            return $this->serverError('Error updating role: ' . $e->getMessage());
        }
    }

    /**
     * Assign permissions to role.
     */
    public function assignPermissions(Request $request, Role $role): JsonResponse
    {
        try {
            $validated = $request->validate([
                'permissions' => 'required|array|min:1',
                'permissions.*' => 'integer|exists:permissions,id',
            ], [
                'permissions.*.exists' => 'Permission tidak ditemukan',
            ]);

            $role->permissions()->sync($validated['permissions']);

            return $this->success(
                $role->permissions->map(fn ($perm) => [
                    'id' => $perm->id,
                    'name' => $perm->name,
                    'slug' => $perm->slug,
                ]),
                'Permissions assigned successfully'
            );
        } catch (ValidationException $e) {
            return $this->validationError($e->errors(), 'Validation failed');
        } catch (\Exception $e) {
            return $this->serverError('Error assigning permissions: ' . $e->getMessage());
        }
    }

    /**
     * Remove permission from role.
     */
    public function removePermission(Role $role, Permission $permission): JsonResponse
    {
        try {
            $role->permissions()->detach($permission->id);

            return $this->success(null, 'Permission removed from role successfully');
        } catch (\Exception $e) {
            return $this->serverError('Error removing permission: ' . $e->getMessage());
        }
    }
}
