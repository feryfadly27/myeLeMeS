<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProfileController extends ApiController
{
    /**
     * Get authenticated user's profile.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user()->load(['roles' => function ($query) {
            $query->select('roles.id', 'roles.name', 'roles.slug');
        }]);

        return $this->success([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar,
            'phone' => $user->phone,
            'status' => $user->status,
            'created_at' => $user->created_at,
            'roles' => $user->roles->map(fn ($role) => [
                'id' => $role->id,
                'name' => $role->name,
                'slug' => $role->slug,
            ]),
        ], 'Profile retrieved successfully');
    }

    /**
     * Update authenticated user's profile.
     */
    public function update(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'phone' => 'sometimes|required|string|max:20|nullable',
                'avatar' => 'sometimes|required|string|max:255|nullable',
            ]);

            $user = $request->user();
            $user->update($validated);

            return $this->success([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'phone' => $user->phone,
                'status' => $user->status,
                'updated_at' => $user->updated_at,
            ], 'Profile updated successfully');
        } catch (ValidationException $e) {
            return $this->validationError($e->errors(), 'Validation failed');
        }
    }

    /**
     * Change authenticated user's password.
     */
    public function updatePassword(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'current_password' => 'required|string|current_password',
                'password' => 'required|string|min:8|confirmed',
            ], [
                'current_password.current_password' => 'Password saat ini tidak sesuai',
                'password.min' => 'Password minimal 8 karakter',
                'password.confirmed' => 'Konfirmasi password tidak sesuai',
            ]);

            $user = $request->user();
            $user->update([
                'password' => bcrypt($validated['password']),
            ]);

            return $this->success(null, 'Password changed successfully');
        } catch (ValidationException $e) {
            return $this->validationError($e->errors(), 'Validation failed');
        }
    }
}
