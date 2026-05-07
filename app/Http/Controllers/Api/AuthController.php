<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends ApiController
{
    /**
     * Register a new user (untuk siswa only).
     */
    public function register(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8|confirmed',
            ], [
                'email.unique' => 'Email sudah terdaftar',
                'password.min' => 'Password minimal 8 karakter',
                'password.confirmed' => 'Konfirmasi password tidak sesuai',
            ]);

            // Create user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            // Assign student role by default
            $studentRole = Role::where('slug', 'student')->first();
            if ($studentRole) {
                $user->roles()->attach($studentRole->id);
            }

            // Generate API token for Sanctum
            $token = $user->createToken('api-token')->plainTextToken;

            return $this->success([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'roles' => $user->roles->map(fn ($role) => $role->slug),
                ],
                'token' => $token,
            ], 'Registration successful', 201);
        } catch (ValidationException $e) {
            return $this->validationError($e->errors(), 'Registration validation failed');
        }
    }

    /**
     * Login user and return token.
     */
    public function login(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            // Find user
            $user = User::where('email', $validated['email'])->first();

            // Check if user exists and password is correct
            if (!$user || !Hash::check($validated['password'], $user->password)) {
                return $this->unauthorized('Email atau password tidak sesuai');
            }

            // Check if user is active
            if ($user->status !== 'active') {
                return $this->forbidden('Akun Anda tidak aktif');
            }

            // Update last login timestamp
            $user->update(['last_login_at' => now()]);

            // Generate token
            $token = $user->createToken('api-token')->plainTextToken;

            return $this->success([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar,
                    'roles' => $user->roles->map(fn ($role) => $role->slug),
                ],
                'token' => $token,
            ], 'Login successful');
        } catch (ValidationException $e) {
            return $this->validationError($e->errors(), 'Login validation failed');
        }
    }

    /**
     * Logout user and revoke token.
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            // Revoke the token
            $request->user()->currentAccessToken()->delete();

            return $this->success(null, 'Logout successful');
        } catch (\Exception $e) {
            return $this->serverError('Error during logout: ' . $e->getMessage());
        }
    }

    /**
     * Send password reset link.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email|exists:users,email',
            ], [
                'email.exists' => 'Email tidak ditemukan di sistem',
            ]);

            // Send password reset link
            $status = Password::sendResetLink(
                $request->only('email')
            );

            if ($status !== Password::RESET_LINK_SENT) {
                return $this->error('Gagal mengirim link reset password', null, 400);
            }

            return $this->success(null, 'Link reset password telah dikirim ke email Anda');
        } catch (ValidationException $e) {
            return $this->validationError($e->errors(), 'Validation failed');
        }
    }

    /**
     * Reset password with token.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'token' => 'required|string',
                'email' => 'required|email|exists:users,email',
                'password' => 'required|string|min:8|confirmed',
            ], [
                'password.min' => 'Password minimal 8 karakter',
                'password.confirmed' => 'Konfirmasi password tidak sesuai',
            ]);

            // Reset password
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function (User $user, string $password) {
                    $user->forceFill([
                        'password' => Hash::make($password),
                    ])->save();

                    event(new PasswordReset($user));
                }
            );

            if ($status !== Password::PASSWORD_RESET) {
                return $this->error('Token reset password tidak valid atau sudah expired', null, 400);
            }

            return $this->success(null, 'Password berhasil direset');
        } catch (ValidationException $e) {
            return $this->validationError($e->errors(), 'Validation failed');
        }
    }
}
