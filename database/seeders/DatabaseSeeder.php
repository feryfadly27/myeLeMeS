<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles and permissions first
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
        ]);

        // Create test users with different roles
        $adminUser = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@myelemes.local',
        ]);
        $adminUser->roles()->attach(\App\Models\Role::where('slug', 'admin')->first());

        $teacherUser = User::factory()->create([
            'name' => 'Teacher User',
            'email' => 'teacher@myelemes.local',
        ]);
        $teacherUser->roles()->attach(\App\Models\Role::where('slug', 'teacher')->first());

        $studentUser = User::factory()->create([
            'name' => 'Student User',
            'email' => 'student@myelemes.local',
        ]);
        $studentUser->roles()->attach(\App\Models\Role::where('slug', 'student')->first());
    }
}
