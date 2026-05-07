<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Full access to the system',
            ],
            [
                'name' => 'Teacher',
                'slug' => 'teacher',
                'description' => 'Can create courses, manage content, and grade assignments',
            ],
            [
                'name' => 'Student',
                'slug' => 'student',
                'description' => 'Can enroll in courses and submit assignments',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
