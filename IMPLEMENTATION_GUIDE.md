# Implementation Guide - myeLeMeS

## ✅ What's Been Setup

### 1. **Database Schema** (13 Migrations)
- ✅ All tables created with proper relationships
- ✅ Soft deletes for audit trail
- ✅ Foreign key constraints
- ✅ Unique constraints and indexes
- ✅ ENUM types for status management

**Tables:**
- `users` - User profiles with roles
- `roles` - System roles (admin, teacher, student)
- `permissions` - Granular access permissions
- `user_role` - User-role assignments
- `role_permission` - Role-permission assignments
- `courses` - Course instances
- `course_user` - Course enrollment & membership
- `modules` - Course structure/chapters
- `lessons` - Learning content items
- `assignments` - Tasks for students
- `assignment_submissions` - Student work submissions
- `announcements` - Course announcements
- `notifications` - In-app notifications
- `activity_logs` - Audit trail

### 2. **Eloquent Models** (10 Models)
All models created with:
- ✅ Proper relationships defined
- ✅ Mass-assignment fillable properties
- ✅ Type casting for dates and JSON
- ✅ Soft deletes where appropriate

**Models:**
- `User` - Enhanced with roles and relationships
- `Role` - With permissions association
- `Permission` - Permission definition
- `Course` - Course management
- `Module` - Module organization
- `Lesson` - Learning content
- `Assignment` - Task management
- `AssignmentSubmission` - Submission handling
- `Announcement` - Course announcements
- `Notification` - In-app notifications
- `ActivityLog` - Action logging

### 3. **Database Seeders**
- ✅ `RoleSeeder` - Creates admin, teacher, student roles
- ✅ `PermissionSeeder` - Creates 23 permissions and assigns them to roles
- ✅ `DatabaseSeeder` - Creates test users with different roles

**Permissions Seeded:**
- Admin: All permissions (full system access)
- Teacher: 18 permissions (content, assignments, grading)
- Student: 2 permissions (view courses, submit assignments)

---

## 🚀 Getting Started

### Step 1: Run Migrations
```bash
php artisan migrate
```

This creates all 13 tables in your database with proper relationships and constraints.

### Step 2: Run Seeders
```bash
php artisan db:seed
```

This populates:
- 3 roles (admin, teacher, student)
- 23 permissions
- 3 test users (admin@myelemes.local, teacher@myelemes.local, student@myelemes.local)
- All passwords are set by default factory

### Step 3: Build Frontend Assets
```bash
npm run build
# or for development
npm run dev
```

### Step 4: Start Application
```bash
php artisan serve
# In another terminal:
npm run dev
```

Access at: `http://localhost:8000`

---

## 📋 Next Phase Tasks (In Priority Order)

### Phase 1 - Backend Scaffolding (Week 1)
1. **Install Breeze Auth** (if not using existing auth)
   ```bash
   php artisan breeze:install blade --teams
   ```
   
2. **Create Base API Controller** - Standardize response format
   - `app/Http/Controllers/Api/ApiController.php`
   - Include response helpers for success/error

3. **Create Authorization Middleware**
   - Role checking middleware
   - Permission checking middleware
   - Policy classes for models

4. **Create API Routes** - Fallback routes
   - `routes/api.php` structure
   - Namespace organization

### Phase 2 - User Management (Week 1-2)
1. ✅ Models and migrations ready
2. **Create UserController** - CRUD API endpoints
3. **Create UserTransformer** - Response formatting
4. **Create UserValidator** - Input validation
5. **Add tests** - API endpoint tests

### Phase 3 - Course Management (Week 2-3)
1. ✅ Models and migrations ready
2. **Create CourseController**
3. **Implement enrollment logic**
4. **Add course validation**

### Phase 4 - Content Management (Week 3)
1. ✅ Lesson and Module models ready
2. **Create ModuleController**
3. **Create LessonController**
4. **File upload handling**

### Phase 5 - Assignment & Grading (Week 4)
1. ✅ Models ready
2. **Create AssignmentController**
3. **Create SubmissionController**
4. **Implement grading logic**

---

## 🔤 Database Structure Quick Reference

### User Hierarchy
```
User
├── roles → Role (via user_role)
│   └── permissions → Permission (via role_permission)
├── enrolledCourses → Course (via course_user)
├── createdCourses → Course (as creator)
├── submissions → AssignmentSubmission
└── activityLogs → ActivityLog
```

### Course Content Hierarchy
```
Course
├── creator → User
├── members → User (via course_user)
├── modules → Module
│   └── lessons → Lesson
├── assignments → Assignment
│   └── submissions → AssignmentSubmission
│       ├── student → User
│       └── grader → User
└── announcements → Announcement
```

---

## 🔐 Role-Based Permissions

| Action | Admin | Teacher | Student |
|--------|-------|---------|---------|
| Create Course | ✅ | ✅ | ❌ |
| Edit Course | ✅ | ✅* | ❌ |
| Manage Members | ✅ | ✅* | ❌ |
| Create Lesson | ✅ | ✅* | ❌ |
| Upload Files | ✅ | ✅* | ❌ |
| Create Assignment | ✅ | ✅* | ❌ |
| Grade Assignment | ✅ | ✅* | ❌ |
| Submit Assignment | ✅ | ❌ | ✅ |
| View Course | ✅ | ✅ | ✅* |
| Manage Users | ✅ | ❌ | ❌ |
| View Reports | ✅ | ❌ | ❌ |

*\* Only for owned/enrolled resources*

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── ApiController.php (base)
│   │   │   ├── UserController.php (TODO)
│   │   │   ├── CourseController.php (TODO)
│   │   │   ├── ModuleController.php (TODO)
│   │   │   ├── LessonController.php (TODO)
│   │   │   ├── AssignmentController.php (TODO)
│   │   │   └── SubmissionController.php (TODO)
│   │   └── InertiaController.php (for frontend pages)
│   ├── Middleware/
│   │   ├── CheckRole.php (TODO)
│   │   └── CheckPermission.php (TODO)
│   └── Requests/
│       └── FormRequest classes (TODO)
├── Models/
│   ├── User.php ✅
│   ├── Role.php ✅
│   ├── Permission.php ✅
│   ├── Course.php ✅
│   ├── Module.php ✅
│   ├── Lesson.php ✅
│   ├── Assignment.php ✅
│   ├── AssignmentSubmission.php ✅
│   ├── Announcement.php ✅
│   ├── Notification.php ✅
│   └── ActivityLog.php ✅
└── Policies/
    └── CoursePolicy.php (TODO)

database/
├── migrations/
│   └── [All 13 tables] ✅
└── seeders/
    ├── RoleSeeder.php ✅
    ├── PermissionSeeder.php ✅
    └── DatabaseSeeder.php ✅

resources/
├── js/
│   └── Pages/
│       ├── Auth/
│       ├── Admin/
│       ├── Teacher/
│       └── Student/
└── views/
    └── layouts/
        ├── AuthLayout.vue (TODO)
        └── AppLayout.vue (TODO)
```

---

## ⚙️ Configuration Files

All ready to use:
- ✅ `.env` - Environment setup
- ✅ `composer.json` - Laravel dependencies
- ✅ `package.json` - Node dependencies with Inertia Vue3
- ✅ `tailwind.config.js` - Tailwind CSS
- ✅ `vite.config.js` - Vite bundler

---

## 🧪 Testing the Setup

### 1. Test Database Connection
```bash
php artisan db
# Should connect to your database without errors
```

### 2. Test Migrations
```bash
php artisan migrate:status
# Shows all 13 migrations as migrated
```

### 3. Test Seeders
```bash
php artisan db:seed
# Creates test data
```

### 4. Test Models
```bash
php artisan tinker
> \App\Models\Role::all()
> \App\Models\Permission::count()
> \App\Models\User::with('roles')->first()
```

---

## 📝 Development Guidelines

### When Creating Controllers
1. Extend `ApiController` for API responses
2. Use constructor injection for dependencies
3. Use Form Requests for validation
4. Return consistent JSON format

### When Creating Models
1. Define all relationships
2. Set fillable/guarded
3. Add proper casts
4. Use soft deletes where applicable

### When Creating Routes
1. Group by version: `/api/v1/`
2. Use resource routes where applicable
3. Apply middleware for auth checks
4. Document with comments

---

## 🔄 Data Flow Example (Course Creation)

```
1. User submits form (Frontend)
   ↓
2. CourseController@store receives request
   ↓
3. StoreCoursRequest validates input
   ↓
4. CourseController creates Course
   ↓
5. ActivityLog records action
   ↓
6. Notification sent to admins
   ↓
7. Response returned with course data (Frontend)
```

---

## ✅ Completion Checklist

- [x] Models created with relationships
- [x] Migrations created with proper schema
- [x] Seeders created for initial data
- [x] User model enhanced with roles
- [x] Role-permission system setup
- [x] Database structure normalized
- [ ] Laravel Breeze auth scaffolded
- [ ] API response wrapper created
- [ ] Authorization middleware created
- [ ] Form validators created
- [ ] Controllers implemented
- [ ] Routes defined
- [ ] Frontend components created
- [ ] Tests written
- [ ] Documentation finalized

---

## 🆘 Common Issues

### "Class not found" errors
- Run: `composer dump-autoload`
- Check namespace matches file location

### Migration rollback needed
```bash
php artisan migrate:rollback
# Or specific migration:
php artisan migrate:rollback --step=1
```

### Permissions not showing in roles
```bash
php artisan tinker
> \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'PermissionSeeder'])
```

---

## 📚 Resources

- [Laravel Eloquent](https://laravel.com/docs/eloquent)
- [Inertia.js Documentation](https://inertiajs.com)
- [Vue 3 Composition API](https://vuejs.org/guide/extras/composition-api-faq.html)
- [Tailwind CSS](https://tailwindcss.com)

---

Generated: 2026-05-06 | Version: 1.0
