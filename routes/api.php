<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Authentication Routes (Public)
Route::prefix('auth')->group(function () {
    Route::post('login', [\App\Http\Controllers\Api\AuthController::class, 'login'])->middleware('guest');
    Route::post('register', [\App\Http\Controllers\Api\AuthController::class, 'register'])->middleware('guest');
    Route::post('logout', [\App\Http\Controllers\Api\AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::post('forgot-password', [\App\Http\Controllers\Api\AuthController::class, 'forgotPassword'])->middleware('guest');
    Route::post('reset-password', [\App\Http\Controllers\Api\AuthController::class, 'resetPassword'])->middleware('guest');
});

// Protected API Routes (Authenticated Users)
Route::middleware(['auth:sanctum'])->group(function () {
    // Profile Routes
    Route::prefix('profile')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\ProfileController::class, 'index']);
        Route::put('/', [\App\Http\Controllers\Api\ProfileController::class, 'update']);
        Route::put('password', [\App\Http\Controllers\Api\ProfileController::class, 'updatePassword']);
    });

    // Admin Routes (Role-based)
    Route::middleware('role:admin')->group(function () {
        // User management
        Route::apiResource('users', \App\Http\Controllers\Api\UserController::class);
        Route::get('users', [\App\Http\Controllers\Api\UserController::class, 'index']);
        
        // Role management
        Route::apiResource('roles', \App\Http\Controllers\Api\RoleController::class)->only(['index', 'show', 'update']);
        Route::post('roles/{role}/permissions', [\App\Http\Controllers\Api\RoleController::class, 'assignPermissions']);
        Route::delete('roles/{role}/permissions/{permission}', [\App\Http\Controllers\Api\RoleController::class, 'removePermission']);
        
        // Permission management
        Route::apiResource('permissions', \App\Http\Controllers\Api\PermissionController::class)->only(['index', 'show']);
    });

    // Course Routes (commented - controllers coming in Phase 3)
    // Route::apiResource('courses', \App\Http\Controllers\Api\CourseController::class);
    // Route::post('courses/{course}/enroll', [\App\Http\Controllers\Api\CourseController::class, 'enroll']);
    // Route::delete('courses/{course}/enroll', [\App\Http\Controllers\Api\CourseController::class, 'unenroll']);
    // Route::post('courses/{course}/members', [\App\Http\Controllers\Api\CourseController::class, 'addMember'])->middleware('role:admin,teacher');
    // Route::delete('courses/{course}/members/{user}', [\App\Http\Controllers\Api\CourseController::class, 'removeMember'])->middleware('role:admin,teacher');

    // Module Routes (commented - controllers coming in Phase 3)
    // Route::apiResource('modules', \App\Http\Controllers\Api\ModuleController::class);

    // Lesson Routes (commented - controllers coming in Phase 3)
    // Route::apiResource('lessons', \App\Http\Controllers\Api\LessonController::class);

    // Assignment Routes (commented - controllers coming in Phase 3)
    // Route::apiResource('assignments', \App\Http\Controllers\Api\AssignmentController::class);
    // Route::post('assignments/{assignment}/submissions', [\App\Http\Controllers\Api\SubmissionController::class, 'store']);
    // Route::get('assignments/{assignment}/submissions', [\App\Http\Controllers\Api\SubmissionController::class, 'index'])->middleware('role:admin,teacher');
    // Route::get('submissions/{submission}', [\App\Http\Controllers\Api\SubmissionController::class, 'show']);
    // Route::put('submissions/{submission}/grade', [\App\Http\Controllers\Api\SubmissionController::class, 'grade'])->middleware('role:admin,teacher');

    // Announcement Routes (commented - controllers coming in Phase 3)
    // Route::apiResource('announcements', \App\Http\Controllers\Api\AnnouncementController::class);

    // Notification Routes (commented - controllers coming in Phase 4)
    // Route::get('notifications', [\App\Http\Controllers\Api\NotificationController::class, 'index']);
    // Route::put('notifications/{notification}/read', [\App\Http\Controllers\Api\NotificationController::class, 'markAsRead']);
    // Route::put('notifications/read-all', [\App\Http\Controllers\Api\NotificationController::class, 'markAllAsRead']);
});
