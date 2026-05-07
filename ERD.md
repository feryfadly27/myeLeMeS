# ERD myeLeMeS

## 1. Gambaran Model Data

Diagram ini memetakan entitas inti LMS yang dipakai untuk autentikasi, course, materi, tugas, penilaian, pengumuman, notifikasi, dan log aktivitas.

## 2. Diagram ERD - MVP Phase

```mermaid
erDiagram
    USERS ||--o{ USER_ROLES : "has"
    USERS ||--o{ COURSES : "creates"
    USERS ||--o{ COURSE_MEMBERS : "enrolled"
    USERS ||--o{ LESSONS : "creates"
    USERS ||--o{ ASSIGNMENTS : "creates"
    USERS ||--o{ ASSIGNMENT_SUBMISSIONS : "submits"
    USERS ||--o{ ASSIGNMENTS : "grades"
    USERS ||--o{ ANNOUNCEMENTS : "posts"
    USERS ||--o{ NOTIFICATIONS : "receives"
    USERS ||--o{ ACTIVITY_LOGS : "performs"
    
    ROLES ||--o{ USER_ROLES : "assigned"
    ROLES ||--o{ ROLE_PERMISSIONS : "grants"
    
    PERMISSIONS ||--o{ ROLE_PERMISSIONS : "included"
    
    COURSES ||--o{ COURSE_MEMBERS : "has"
    COURSES ||--o{ MODULES : "contains"
    COURSES ||--o{ ASSIGNMENTS : "has"
    COURSES ||--o{ ANNOUNCEMENTS : "publishes"
    
    MODULES ||--o{ LESSONS : "includes"
    MODULES ||--o{ ASSIGNMENTS : "references"
    
    LESSONS ||--o{ LESSONS : "orders"
    
    ASSIGNMENTS ||--o{ ASSIGNMENT_SUBMISSIONS : "receives"
    
    ASSIGNMENT_SUBMISSIONS ||--o{ NOTIFICATIONS : "triggers"
    
    ANNOUNCEMENTS ||--o{ NOTIFICATIONS : "triggers"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string avatar "nullable"
        string phone "nullable"
        enum status "active, inactive, deleted"
        datetime last_login_at "nullable"
        datetime created_at
        datetime updated_at
        datetime deleted_at "nullable"
    }

    ROLES {
        bigint id PK
        string name UK
        string slug UK
        string description "nullable"
        datetime created_at
        datetime updated_at
    }

    PERMISSIONS {
        bigint id PK
        string name UK
        string slug UK
        string description "nullable"
        datetime created_at
        datetime updated_at
    }

    USER_ROLES {
        bigint id PK
        bigint user_id FK
        bigint role_id FK
        unique "user_id, role_id"
    }

    ROLE_PERMISSIONS {
        bigint id PK
        bigint role_id FK
        bigint permission_id FK
        unique "role_id, permission_id"
    }

    COURSES {
        bigint id PK
        bigint created_by FK "teacher"
        string title
        string slug UK
        text description "nullable"
        string cover_image "nullable"
        enum status "draft, published, archived"
        date start_date
        date end_date "nullable"
        datetime created_at
        datetime updated_at
        datetime deleted_at "nullable"
    }

    COURSE_MEMBERS {
        bigint id PK
        bigint course_id FK
        bigint user_id FK
        enum member_role "teacher, student"
        enum status "active, suspended, completed"
        datetime enrolled_at
        datetime completed_at "nullable"
        datetime deleted_at "nullable"
        unique "course_id, user_id"
    }

    MODULES {
        bigint id PK
        bigint course_id FK
        string title
        text description "nullable"
        int position
        enum status "draft, published, archived"
        datetime created_at
        datetime updated_at
        datetime deleted_at "nullable"
    }

    LESSONS {
        bigint id PK
        bigint module_id FK
        bigint course_id FK
        bigint created_by FK
        string title
        enum lesson_type "text, file, video, link"
        longtext content "nullable"
        string file_path "nullable"
        string external_url "nullable"
        int position
        enum status "draft, published, archived"
        datetime created_at
        datetime updated_at
        datetime deleted_at "nullable"
    }

    ASSIGNMENTS {
        bigint id PK
        bigint course_id FK
        bigint module_id FK "nullable"
        bigint created_by FK
        string title
        text description
        datetime due_at
        boolean allow_late_submission
        int max_score
        enum status "draft, published, closed, archived"
        datetime created_at
        datetime updated_at
        datetime deleted_at "nullable"
    }

    ASSIGNMENT_SUBMISSIONS {
        bigint id PK
        bigint assignment_id FK
        bigint user_id FK
        bigint graded_by FK "nullable"
        text submission_text "nullable"
        string file_path "nullable"
        datetime submitted_at
        decimal score "nullable"
        text feedback "nullable"
        enum status "draft, submitted, graded, late"
        datetime created_at
        datetime updated_at
        datetime deleted_at "nullable"
        unique "assignment_id, user_id"
    }

    ANNOUNCEMENTS {
        bigint id PK
        bigint course_id FK
        bigint created_by FK
        string title
        text content
        datetime published_at
        enum status "draft, published, archived"
        datetime created_at
        datetime updated_at
        datetime deleted_at "nullable"
    }

    NOTIFICATIONS {
        bigint id PK
        bigint user_id FK
        string type
        json data "nullable"
        datetime read_at "nullable"
        datetime created_at
    }

    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK "nullable"
        string action
        string subject_type
        bigint subject_id "nullable"
        json changes "nullable"
        string ip_address "nullable"
        datetime created_at
    }
```

## 3. Deskripsi Entitas

### USERS
Tabel utama untuk menyimpan data pengguna (admin, teacher, student).
- **email**: Unique, digunakan untuk login.
- **status**: active (aktif), inactive (tidak aktif), deleted (soft delete).
- **last_login_at**: Tracking terakhir login untuk reporting.

### ROLES
Master data role sistem: admin, teacher, student.
- **slug**: Identifier unik untuk programming (e.g., 'admin', 'teacher', 'student').

### PERMISSIONS
Master data permission individual (e.g., 'create_course', 'grade_assignment').
- Digunakan dalam kombinasi dengan ROLE_PERMISSIONS.

### COURSES
Data course/kelas yang dibuat oleh teacher.
- **created_by**: User (teacher) yang membuat course.
- **status**: draft (belum dipublikasi), published (aktif), archived (selesai).
- **start_date, end_date**: Durasi course.

### COURSE_MEMBERS
Tabel junction untuk enrollment peserta ke course.
- **member_role**: teacher (pengajar tambahan), student (peserta).
- **status**: active, suspended, completed.
- **enrolled_at, completed_at**: Tracking tanggal enrollment dan penyelesaian.

### MODULES
Struktur bab/modul dalam course.
- **position**: Urutan modul dalam course (untuk sorting).

### LESSONS
Konten pembelajaran per modul.
- **lesson_type**: text, file, video, link (untuk fleksibilitas konten).
- **file_path**: Path ke file yang di-upload (jika ada).
- **external_url**: URL eksternal (jika lesson adalah link).

### ASSIGNMENTS
Tugas yang diberikan dalam course.
- **max_score**: Total nilai maksimal.
- **allow_late_submission**: Boolean untuk kebijakan pengumpulan terlambat.
- **due_at**: Deadline pengumpulan.

### ASSIGNMENT_SUBMISSIONS
Pengumpulan/submission tugas siswa.
- **status**: draft, submitted, graded, late (pengumpulan terlambat).
- **score, feedback**: Hasil penilaian oleh teacher.
- **graded_by**: User (teacher) yang menilai.

### ANNOUNCEMENTS
Pengumuman course untuk semua peserta.
- **published_at**: Waktu publikasi.

### NOTIFICATIONS
Event-based notification dalam aplikasi.
- **type**: Tipe notifikasi (e.g., 'assignment_due', 'submission_graded').
- **data**: JSON yang berisi detail notifikasi.
- **read_at**: Timestamp ketika user membaca notifikasi.

### ACTIVITY_LOGS
Audit trail untuk tracking aktivitas user.
- **action**: Nama aksi (e.g., 'create', 'update', 'delete').
- **subject_type**: Model yang diakses (e.g., 'Course', 'Assignment').
- **subject_id**: ID dari model yang diakses.
- **changes**: JSON delta perubahan data (untuk create/update/delete).
- **ip_address**: IP user untuk audit keamanan.

## 4. Catatan Teknis

- **Soft Deletes**: Semua entitas penting menggunakan `deleted_at` untuk soft delete agar data audit tetap tersimpan.
- **Timestamps**: `created_at` dan `updated_at` digunakan untuk tracking audit.
- **Unique Constraints**: Email (users), slug (courses, roles, permissions), dan composite unique (user_id + role_id, course_id + user_id, assignment_id + user_id) untuk data integritas.
- **Foreign Keys**: Semua FK menggunakan cascading delete yang sesuai dengan bisnis logic (course delete → lessons, assignments delete, tetapi tidak user delete).
- **Status Enum**: Digunakan untuk state machine yang jelas dan validasi di aplikasi.
        bigint subject_id
        json metadata_json
        datetime created_at
    }

    USERS ||--o{ USER_ROLES : has
    ROLES ||--o{ USER_ROLES : assigned
    ROLES ||--o{ ROLE_PERMISSIONS : grants
    PERMISSIONS ||--o{ ROLE_PERMISSIONS : included_in
    USERS ||--o{ COURSES : creates
    USERS ||--o{ COURSE_MEMBERS : joins
    COURSES ||--o{ COURSE_MEMBERS : contains
    COURSES ||--o{ MODULES : has
    MODULES ||--o{ LESSONS : contains
    COURSES ||--o{ LESSONS : includes
    USERS ||--o{ LESSONS : creates
    COURSES ||--o{ ASSIGNMENTS : has
    MODULES ||--o{ ASSIGNMENTS : groups
    USERS ||--o{ ASSIGNMENTS : creates
    ASSIGNMENTS ||--o{ ASSIGNMENT_SUBMISSIONS : receives
    USERS ||--o{ ASSIGNMENT_SUBMISSIONS : submits
    USERS ||--o{ ASSIGNMENT_SUBMISSIONS : grades
    COURSES ||--o{ QUIZZES : has
    MODULES ||--o{ QUIZZES : groups
    USERS ||--o{ QUIZZES : creates
    QUIZZES ||--o{ QUIZ_QUESTIONS : contains
    QUIZZES ||--o{ QUIZ_ATTEMPTS : receives
    USERS ||--o{ QUIZ_ATTEMPTS : takes
    QUIZ_ATTEMPTS ||--o{ QUIZ_ANSWERS : stores
    QUIZ_QUESTIONS ||--o{ QUIZ_ANSWERS : answered_by
    COURSES ||--o{ GRADES : has
    USERS ||--o{ GRADES : receives
    USERS ||--o{ GRADES : gives
    ASSIGNMENTS ||--o{ GRADES : contributes
    QUIZ_ATTEMPTS ||--o{ GRADES : contributes
    COURSES ||--o{ ANNOUNCEMENTS : publishes
    USERS ||--o{ ANNOUNCEMENTS : creates
    USERS ||--o{ NOTIFICATIONS : gets
    USERS ||--o{ ACTIVITY_LOGS : performs
```

## 3. Penjelasan Entitas

### 3.1 USERS

Menyimpan akun pengguna untuk admin, pengajar, siswa, dan peran lain yang akan ditambahkan.

### 3.2 ROLES dan PERMISSIONS

Mengatur akses aplikasi. Relasi many-to-many dipisahkan lewat `user_roles` dan `role_permissions`.

### 3.3 COURSES

Menyimpan data kelas atau course utama. Semua konten akademik mengacu ke course.

### 3.4 COURSE_MEMBERS

Menjadi tabel relasi peserta course. Menyimpan status keanggotaan dan peran di dalam course.

### 3.5 MODULES dan LESSONS

`modules` dipakai untuk pengelompokan materi, sedangkan `lessons` menyimpan konten belajar yang dibaca siswa.

### 3.6 ASSIGNMENTS dan ASSIGNMENT_SUBMISSIONS

Tugas berada di `assignments`, sedangkan jawaban peserta tersimpan di `assignment_submissions`.

### 3.7 QUIZZES, QUIZ_QUESTIONS, QUIZ_ATTEMPTS, QUIZ_ANSWERS

Struktur ini dipakai untuk quiz yang lebih rapi dan tetap sederhana. Setiap percobaan quiz menyimpan jawaban per pertanyaan.

### 3.8 GRADES

Menjadi rekap nilai lintas komponen, baik dari assignment maupun quiz.

### 3.9 ANNOUNCEMENTS

Menyimpan pengumuman yang terkait course.

### 3.10 NOTIFICATIONS dan ACTIVITY_LOGS

Menyimpan notifikasi in-app dan jejak aktivitas penting.

## 4. Catatan Desain

- Beberapa tabel memakai `status` agar lifecycle data bisa dikelola dengan jelas.
- `module_id` pada lesson, assignment, dan quiz bersifat opsional jika course ingin memakai struktur flat.
- `quiz_answers` ditambahkan agar hasil quiz lebih mudah dianalisis, walau PRD awal hanya menyebut quiz, question, dan attempt.
- `grades` bisa dipakai sebagai rekap akhir atau nilai per komponen, tergantung kebutuhan course.
