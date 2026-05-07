<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Models\Permission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PermissionController extends ApiController
{
    /**
     * Get all permissions.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $search = $request->query('search', '');

            $query = Permission::query();

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('slug', 'like', "%$search%")
                        ->orWhere('description', 'like', "%$search%");
                });
            }

            $permissions = $query->paginate(50);

            return $this->successWithPagination(
                $permissions->transform(function ($perm) {
                    return [
                        'id' => $perm->id,
                        'name' => $perm->name,
                        'slug' => $perm->slug,
                        'description' => $perm->description,
                        'roles_count' => $perm->roles()->count(),
                    ];
                }),
                'Permissions retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->serverError('Error fetching permissions: ' . $e->getMessage());
        }
    }

    /**
     * Get single permission.
     */
    public function show(Permission $permission): JsonResponse
    {
        try {
            $permission->load('roles');

            return $this->success([
                'id' => $permission->id,
                'name' => $permission->name,
                'slug' => $permission->slug,
                'description' => $permission->description,
                'roles' => $permission->roles->map(fn ($role) => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'slug' => $role->slug,
                ]),
            ], 'Permission retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError('Error fetching permission: ' . $e->getMessage());
        }
    }
}
