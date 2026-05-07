# TODO - myeLeMeS Implementation Tasks

## Phase 0 - Foundation & Setup (Week 1)

### Backend Setup
- [x] Setup Laravel project
- [x] Configure .env and database
- [x] Setup Inertia + Vue3
- [ ] Install & configure Breeze authentication
- [ ] Create User model with soft deletes
- [ ] Create Role & Permission models and seeder
- [ ] Create API response wrapper/formatter  
- [ ] Setup middleware for role/permission checking
- [ ] Create base ApiController with validation handling

### Frontend Setup
- [ ] Setup Inertia layouts (AuthLayout, AppLayout)
- [ ] Create shared composables for auth & permissions
- [ ] Setup global error/success notifications
- [ ] Create reusable form components
- [ ] Create reusable table/list components
- [ ] Setup route guards for protected pages

---

## Phase 1 - Core LMS Models & API (Week 2-3)

### User Management
- [ ] Migration: Create users table with all fields
- [ ] Migration: Create roles table
- [ ] Migration: Create permissions table
- [ ] Migration: Create role_user pivot table
- [ ] Migration: Create role_permission pivot table
- [ ] Model: User with relationships
- [ ] Model: Role with relationships
- [ ] Model: Permission with relationships
- [ ] Seeder: Create admin, teacher, student roles
- [ ] Seeder: Create base permissions (create_course, grade_assignment, etc.)
- [ ] API: GET /api/users (admin only, with filters)
- [ ] API: POST /api/users (admin only)
- [ ] API: PUT /api/users/{id} (admin or self)
- [ ] API: DELETE /api/users/{id} (admin only)
- [ ] API: GET /api/roles
- [ ] Test: User CRUD permissions

### Course Management
- [ ] Migration: Create courses table
- [ ] Migration: Create course_user pivot table (membership)
- [ ] Model: Course with relationships
- [ ] Model: CourseMember with relationships
- [ ] API: GET /api/courses (filterable by role status)
- [ ] API: POST /api/courses (teacher/admin only)
- [ ] API: GET /api/courses/{id}
- [ ] API: PUT /api/courses/{id} (owner/admin only)
- [ ] API: DELETE /api/courses/{id} (owner/admin only, soft delete)
- [ ] API: POST /api/courses/{id}/enroll (student)
- [ ] API: DELETE /api/courses/{id}/enroll (student self-removal)
- [ ] API: POST /api/courses/{id}/members (add teacher/student by admin)
- [ ] API: DELETE /api/courses/{id}/members/{userId}
- [ ] Test: Course access control per role

### Module & Lesson Management
- [ ] Migration: Create modules table
- [ ] Migration: Create lessons table  
- [ ] Model: Module with relationships & ordering
- [ ] Model: Lesson with relationships & ordering
- [ ] API: POST /api/modules (course owner only)
- [ ] API: PUT /api/modules/{id} (course owner only)
- [ ] API: DELETE /api/modules/{id} (soft delete)
- [ ] API: POST /api/lessons (course owner only)
- [ ] API: PUT /api/lessons/{id} (course owner only)
- [ ] API: DELETE /api/lessons/{id} (soft delete)
- [ ] API: GET /api/courses/{id}/modules (with lessons)
- [ ] Test: Module & lesson access control

### Assignment & Submission
- [ ] Migration: Create assignments table
- [ ] Migration: Create assignment_submissions table
- [ ] Model: Assignment with relationships
- [ ] Model: AssignmentSubmission with relationships
- [ ] API: POST /api/assignments (course owner only)
- [ ] API: PUT /api/assignments/{id} (course owner only)
- [ ] API: DELETE /api/assignments/{id} (soft delete)
- [ ] API: POST /api/assignments/{id}/submissions (student)
- [ ] API: GET /api/assignments/{id}/submissions (teacher/admin, paginated)
- [ ] API: PUT /api/submissions/{id}/grade (teacher only)
- [ ] API: GET /api/submissions/{id} (owner/grader/admin)
- [ ] Test: Submission & grading access control

### Announcement
- [ ] Migration: Create announcements table
- [ ] Model: Announcement with relationships
- [ ] API: POST /api/announcements (course owner only)
- [ ] API: GET /api/courses/{id}/announcements
- [ ] API: PUT /api/announcements/{id} (owner only)
- [ ] API: DELETE /api/announcements/{id} (soft delete)
- [ ] Test: Announcement access & retrieval

---

## Phase 2 - Dashboard & UI (Week 4)

### Admin Dashboard
- [ ] Page: Admin layout with sidebar
- [ ] Page: Dashboard - stats (users, courses, activity)
- [ ] Page: User list with CRUD
- [ ] Page: Course list with CRUD
- [ ] Page: Role management
- [ ] Page: Logs/Activity view
- [ ] Component: DataTable with sort/filter/pagination
- [ ] Component: User form modal
- [ ] Component: Course form modal

### Teacher Dashboard
- [ ] Page: Teacher layout with sidebar
- [ ] Page: Dashboard - my courses, pending submissions
- [ ] Page: Courses list with create
- [ ] Page: Course detail - modules, lessons, assignments
- [ ] Page: Module editor (add/edit/reorder)
- [ ] Page: Lesson editor with file upload
- [ ] Page: Assignment editor
- [ ] Page: Submission grading page
- [ ] Page: Announcements page
- [ ] Component: File upload with drag-drop
- [ ] Component: Lesson type selector (text/file/video/link)
- [ ] Component: Rich text editor (or markdown)

### Student Dashboard
- [ ] Page: Student layout with sidebar
- [ ] Page: Dashboard - enrolled courses, pending assignments
- [ ] Page: My courses list
- [ ] Page: Course detail - modules, lessons, assignments, announcements
- [ ] Page: Lesson viewer with navigation
- [ ] Page: Assignment submission form
- [ ] Page: My grades/score view
- [ ] Page: Announcement feed
- [ ] Component: Upload file for assignment
- [ ] Component: Progress indicator (course completion %)

### Profile & Settings
- [ ] Page: User profile view/edit
- [ ] Page: Change password
- [ ] API: GET /api/me
- [ ] API: PUT /api/me (profile edit)
- [ ] API: PUT /api/me/password (change password)
- [ ] Component: Avatar upload

---

## Phase 3 - File Handling & Storage (Week 5)

### File Upload
- [ ] Migration: Setup file storage directory
- [ ] API: POST /api/files/upload (for lessons)
- [ ] API: POST /api/submissions/upload (for assignment submissions)
- [ ] Middleware: Validate file type and size
- [ ] Component: File upload UI (lessons, assignments)
- [ ] Test: File upload security & validation
- [ ] Setup: Configure storage.public for downloads

### File Management
- [ ] API: DELETE /api/files/{id} (soft delete)
- [ ] API: GET /api/files/{id}/download (with access control)
- [ ] Feature: Attachment preview/inline view (if applicable)
- [ ] Feature: Generate file download links with expiry

---

## Phase 4 - Notifications & Activity (Week 6)

### In-App Notifications
- [ ] Migration: Create notifications table
- [ ] Model: Notification with relationships
- [ ] API: POST /api/notifications (internal trigger on key events)
- [ ] API: GET /api/notifications (user's notifications)
- [ ] API: PUT /api/notifications/{id}/read (mark as read)
- [ ] Component: Notification bell icon with dropdown
- [ ] Test: Notification trigger on assignment submission, grading

### Activity Logging
- [ ] Migration: Create activity_logs table
- [ ] Model: ActivityLog
- [ ] Service: Log create/update/delete on key models
- [ ] API: GET /api/activity-logs (admin) 
- [ ] Observer: Auto-log changes with changelog
- [ ] Test: Activity logging on core operations

### Dashboard Enhancements
- [ ] Widget: Student activity heatmap (login frequency)
- [ ] Widget: Course completion rate
- [ ] Widget: Assignment submission stats
- [ ] Widget: Grading backlog (for teacher)

---

## Phase 5 - Advanced Features (Week 7)

### Reporting & Analytics
- [ ] API: GET /api/reports/course/{id} (enrollment, progress, submissions)
- [ ] API: GET /api/reports/user/{id} (course grades, activities)
- [ ] Page: Admin reports (course summary, user summary)
- [ ] Page: Teacher reports (student progress per course)
- [ ] Export: CSV export for reports
- [ ] Chart: Simple charts using Chart.js or Vue-Chart

### Search & Filter
- [ ] API: GET /api/courses (with search, filters by status/teacher)
- [ ] API: GET /api/users (with search, filters by role)
- [ ] Component: Search input with debounce
- [ ] Component: Filter sidebar/modal
- [ ] Test: Search and filter accuracy

### Bulk Operations
- [ ] API: POST /api/users/bulk-create (import CSV)
- [ ] API: POST /api/users/bulk-update (update roles)
- [ ] Component: Bulk upload UI for user import
- [ ] Validation: Email duplicate check on import
- [ ] Test: Bulk import error handling

---

## Phase 6 - Quality & Polish (Week 8)

### Testing
- [ ] Unit tests: User, Course, Role models
- [ ] Feature tests: Authentication flow
- [ ] API tests: All CRUD endpoints with permission checks
- [ ] Integration tests: Course enrollment & assignment submission flow
- [ ] Test coverage: Aim for 70%+ on critical paths

### Performance
- [ ] Review: Eager load relationships (prevent N+1)
- [ ] Review: Pagination on all list endpoints (default 15-25 per page)
- [ ] Review: Database query optimization
- [ ] Test: Load test with 100+ concurrent users
- [ ] Cache: Redis for role/permission caching

### Security
- [ ] Review: File upload security (virus scan, extension whitelist)
- [ ] Review: XSS prevention in lesson content & announcements
- [ ] Review: CSRF token on all forms
- [ ] Review: Rate limiting on API endpoints
- [ ] Review: Password hashing & reset token expiry
- [ ] Test: Permission bypass attempts

### UX Refinement
- [ ] Dark mode toggle (optional)
- [ ] Responsive design review (mobile, tablet, desktop)
- [ ] Loading states on all async operations
- [ ] Error messages - human-readable
- [ ] Empty states on all list pages
- [ ] Skeleton loaders for initial page load
- [ ] Accessibility - ARIA labels, keyboard navigation

### Documentation
- [ ] README: Installation & setup guide
- [ ] README: Project structure overview
- [ ] API Docs: All endpoints documented (OpenAPI/Swagger or Postman)
- [ ] Developer Guide: Common patterns & conventions
- [ ] Deployment Guide: Production deployment steps

---

## Quick Reference - Feature Checklist

### MVP (Minimum Viable Product)
- ✅ Users, Roles, Permissions
- ⏳ Courses & Enrollment
- ⏳ Modules & Lessons
- ⏳ Assignments & Submissions  
- ⏳ Basic Grading
- ⏳ Announcements
- ⏳ Dashboards (Admin, Teacher, Student)
- ⏳ File Upload

### Nice-to-Have (Phase 2)
- Notifications
- Activity Logs
- Reports
- Search/Filter
- Bulk Import

### Future (Out of MVP scope)
- Quiz & Auto-Grading
- Forum Discussion
- Certificates
- Calendar Integration
- Third-party SSO
- Mobile App

---

## Starting Point - Recommended Order

Execute in this sequence for smooth, non-blocking development:

1. **Setup Breeze Auth** (half day) - Gives working auth scaffold
2. **Create Role/Permission Models** (1 day) - Foundation for access control
3. **Build User CRUD** (1.5 days) - Users API & UI first
4. **Build Course CRUD** (2 days) - Then course management
5. **Build Modules & Lessons** (2 days) - Course content structure
6. **Build Assignments** (2 days) - Tasks & submissions
7. **Build Grading UI** (1.5 days) - Teacher grading interface
8. **Build Dashboards** (2 days) - Role-based overview pages
9. **Add File Upload** (1 day) - Lesson materials & attachments
10. **Polish & Test** (2 days) - FE/BE testing, error handling, UX

