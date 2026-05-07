<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Admin permissions
            'manage_users' => 'Can manage all users',
            'manage_roles' => 'Can manage roles and permissions',
            'view_reports' => 'Can view system reports',
            'view_activity_logs' => 'Can view activity logs',

            // Course permissions
            'create_course' => 'Can create courses',
            'edit_course' => 'Can edit courses',
            'delete_course' => 'Can delete courses',
            'view_course' => 'Can view course details',
            'manage_course_members' => 'Can add/remove course members',

            // Content permissions
            'create_lesson' => 'Can create lessons',
            'edit_lesson' => 'Can edit lessons',
            'delete_lesson' => 'Can delete lessons',
            'upload_files' => 'Can upload files to lessons',

            // Assignment permissions
            'create_assignment' => 'Can create assignments',
            'edit_assignment' => 'Can edit assignments',
            'delete_assignment' => 'Can delete assignments',
            'submit_assignment' => 'Can submit assignments',
            'view_submissions' => 'Can view all submissions',
            'grade_assignment' => 'Can grade submissions',

            // Announcement permissions
            'create_announcement' => 'Can create announcements',
            'edit_announcement' => 'Can edit announcements',
            'delete_announcement' => 'Can delete announcements',

            // Module permissions
            'create_module' => 'Can create modules',
            'edit_module' => 'Can edit modules',
            'delete_module' => 'Can delete modules',
        ];

        foreach ($permissions as $slug => $description) {
            Permission::firstOrCreate([
                'slug' => $slug,
            ], [
                'name' => str_replace('_', ' ', ucfirst($slug)),
                'description' => $description,
            ]);
        }

        // Assign permissions to roles
        $this->assignPermissionsToRoles();
    }

    private function assignPermissionsToRoles(): void
    {
        // Admin permissions - all
        $adminRole = Role::where('slug', 'admin')->first();
        if ($adminRole) {
            $adminRole->permissions()->sync(Permission::pluck('id'));
        }

        // Teacher permissions
        $teacherRole = Role::where('slug', 'teacher')->first();
        if ($teacherRole) {
            $teacherPermissions = Permission::whereIn('slug', [
                'create_course',
                'edit_course',
                'delete_course',
                'view_course',
                'manage_course_members',
                'create_lesson',
                'edit_lesson',
                'delete_lesson',
                'upload_files',
                'create_assignment',
                'edit_assignment',
                'delete_assignment',
                'view_submissions',
                'grade_assignment',
                'create_announcement',
                'edit_announcement',
                'delete_announcement',
                'create_module',
                'edit_module',
                'delete_module',
            ])->pluck('id');
            $teacherRole->permissions()->sync($teacherPermissions);
        }

        // Student permissions
        $studentRole = Role::where('slug', 'student')->first();
        if ($studentRole) {
            $studentPermissions = Permission::whereIn('slug', [
                'view_course',
                'submit_assignment',
            ])->pluck('id');
            $studentRole->permissions()->sync($studentPermissions);
        }
    }
}
