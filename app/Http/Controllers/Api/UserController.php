<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends ApiController
{
    /**
     * Get list of users (paginated).
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->query('per_page', 15);
            $search = $request->query('search', '');
            $role = $request->query('role', '');

            $query = User::query();

            // Search by name or email
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%");
                });
            }

            // Filter by role
            if ($role) {
                $query->whereHas('roles', function ($q) use ($role) {
                    $q->where('slug', $role);
                });
            }

            $users = $query->paginate($perPage);

            return $this->successWithPagination(
                $users->transform(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone,
                        'status' => $user->status,
                        'roles' => $user->roles->map(fn ($role) => [
                            'id' => $role->id,
                            'name' => $role->name,
                            'slug' => $role->slug,
                        ]),
                        'created_at' => $user->created_at,
                        'last_login_at' => $user->last_login_at,
                    ];
                }),
                'Users retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->serverError('Error fetching users: ' . $e->getMessage());
        }
    }

    /**
     * Get single user.
     */
    public function show(Request $request, User $user): JsonResponse
    {
        try {
            $user->load('roles');

            return $this->success([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'phone' => $user->phone,
                'status' => $user->status,
                'roles' => $user->roles->map(fn ($role) => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'slug' => $role->slug,
                ]),
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
                'last_login_at' => $user->last_login_at,
            ], 'User retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverError('Error fetching user: ' . $e->getMessage());
        }
    }

    /**
     * Create new user.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
                'phone' => 'nullable|string|max:20',
                'roles' => 'required|array|min:1',
                'roles.*' => 'integer|exists:roles,id',
                'status' => 'required|in:active,inactive,deleted',
            ], [
                'email.unique' => 'Email sudah terdaftar',
                'password.min' => 'Password minimal 8 karakter',
                'roles.required' => 'Minimal pilih satu role',
                'roles.*.exists' => 'Role tidak ditemukan',
            ]);

            // Create user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'] ?? null,
                'status' => $validated['status'],
                'email_verified_at' => now(),
            ]);

            // Attach roles
            $user->roles()->attach($validated['roles']);
            $user->load('roles');

            return $this->success([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'status' => $user->status,
                'roles' => $user->roles->map(fn ($role) => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'slug' => $role->slug,
                ]),
            ], 'User created successfully', 201);
        } catch (ValidationException $e) {
            return $this->validationError($e->errors(), 'Validation failed');
        } catch (\Exception $e) {
            return $this->serverError('Error creating user: ' . $e->getMessage());
        }
    }

    /**
     * Update user.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        try {
            // Prevent admin from deleting themselves
            if ($request->user()->id === $user->id && isset($request->status) && $request->status === 'deleted') {
                return $this->forbidden('Tidak dapat menghapus diri sendiri');
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'phone' => 'sometimes|nullable|string|max:20',
                'status' => 'sometimes|required|in:active,inactive,deleted',
                'roles' => 'sometimes|required|array|min:1',
                'roles.*' => 'integer|exists:roles,id',
            ], [
                'roles.required' => 'Minimal pilih satu role',
                'roles.*.exists' => 'Role tidak ditemukan',
            ]);

            // Update user fields
            $user->update($validated);

            // Update roles if provided
            if (isset($validated['roles'])) {
                $user->roles()->sync($validated['roles']);
            }

            $user->load('roles');

            return $this->success([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'status' => $user->status,
                'roles' => $user->roles->map(fn ($role) => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'slug' => $role->slug,
                ]),
                'updated_at' => $user->updated_at,
            ], 'User updated successfully');
        } catch (ValidationException $e) {
            return $this->validationError($e->errors(), 'Validation failed');
        } catch (\Exception $e) {
            return $this->serverError('Error updating user: ' . $e->getMessage());
        }
    }

    /**
     * Delete user (soft delete).
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        try {
            // Prevent admin from deleting themselves
            if ($request->user()->id === $user->id) {
                return $this->forbidden('Tidak dapat menghapus diri sendiri');
            }

            $user->delete(); // Soft delete

            return $this->success(null, 'User deleted successfully');
        } catch (\Exception $e) {
            return $this->serverError('Error deleting user: ' . $e->getMessage());
        }
    }

    /**
     * Get all roles (helper endpoint).
     */
    public function roles(): JsonResponse
    {
        try {
            $roles = Role::all();

            return $this->success(
                $roles->map(fn ($role) => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'slug' => $role->slug,
                    'description' => $role->description,
                ]),
                'Roles retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->serverError('Error fetching roles: ' . $e->getMessage());
        }
    }
}
