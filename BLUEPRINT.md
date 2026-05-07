# Blueprint myeLeMeS

## 1. Gambaran Umum

`myeLeMeS` adalah LMS ringkas dengan fokus pada alur inti belajar mengajar. Arsitektur dibangun di atas Laravel sebagai pusat logika bisnis, autentikasi, dan routing, lalu memakai Breeze Inertia untuk menghadirkan halaman Vue yang ringan dan terintegrasi langsung dengan backend.

## 2. Sasaran Produk

- Menyediakan pengalaman LMS yang sederhana namun tetap lengkap untuk kebutuhan inti.
- Memastikan admin, pengajar, dan siswa masing-masing memiliki dashboard yang relevan.
- Menjaga struktur sistem modular agar mudah dikembangkan setelah MVP.

## 3. Ruang Lingkup MVP

### 3.1 Fitur Inti

- Autentikasi dan otorisasi berbasis role.
- Manajemen user.
- Manajemen course.
- Enrollment peserta.
- Materi pembelajaran.
- Tugas dan submission.
- Penilaian dasar.
- Pengumuman kelas.
- Dashboard per role.
- Notifikasi dasar dalam aplikasi.

### 3.2 Fitur Ditunda

- Quiz lengkap.
- Forum diskusi.
- Sertifikat.
- Integrasi kalender.
- Integrasi pihak ketiga.
- Mobile app native.

## 4. Arsitektur Sistem

### 4.1 Backend Laravel

Backend bertugas untuk:

- Authentication dan authorization.
- REST API.
- Business rules.
- Validasi input.
- Proses background dengan queue.
- Manajemen file dan storage.
- Logging dan audit event.

### 4.2 Frontend Breeze Inertia

Frontend bertugas untuk:

- Menampilkan dashboard berbasis role.
- Menyediakan form CRUD yang cepat.
- Menyajikan alur pembelajaran yang sederhana.
- Mengurangi reload halaman penuh.
- Memakai page-based Vue component lewat Inertia agar struktur tetap simpel.

### 4.3 Komponen Pendukung

- Database relasional: MySQL atau PostgreSQL.
- Redis untuk queue/cache bila diperlukan.
- Storage file lokal atau object storage.
- Email service untuk notifikasi.

## 5. Domain Fungsional

### 5.1 Identity and Access

Fokus pada login, logout, reset password, manajemen role, dan permission.

### 5.2 Course Management

Mencakup pembuatan course, pengelolaan pengajar, struktur modul, dan status publik/privat.

### 5.3 Learning Content

Mencakup lesson, file materi, tautan, dan urutan konten.

### 5.4 Assessment

Mencakup assignment, submission, grading, dan rekap nilai dasar.

### 5.5 Communication

Mencakup announcement dan notifikasi.

### 5.6 Reporting

Mencakup aktivitas login, progres kelas, dan ringkasan aktivitas belajar.

## 6. Alur Utama Sistem

### 6.1 Alur Admin

1. Login ke sistem.
2. Buat user dan atur role.
3. Buat course dan tetapkan pengajar.
4. Pantau aktivitas dan laporan.

### 6.2 Alur Pengajar

1. Login ke dashboard pengajar.
2. Buat course atau masuk ke course yang ditugaskan.
3. Susun modul dan materi.
4. Buat assignment dan pengumuman.
5. Nilai submission dan lihat progres siswa.

### 6.3 Alur Siswa

1. Login ke dashboard siswa.
2. Masuk ke course yang di-enroll.
3. Baca materi dan ikuti instruksi.
4. Kumpulkan tugas.
5. Lihat nilai dan pengumuman.

## 7. Struktur Halaman Frontend

### 7.1 Public Pages

- Login
- Forgot password
- Reset password

### 7.2 Admin Pages

- Dashboard
- User management
- Course management
- Laporan

### 7.3 Teacher Pages

- Dashboard
- My courses
- Module and lesson editor
- Assignment editor
- Submission grading
- Announcements

### 7.4 Student Pages

- Dashboard
- My courses
- Course detail
- Lesson viewer
- Assignment submission
- Grades
- Announcements

## 8. API Blueprint

### 8.1 Auth

- `POST /api/auth/login`
- `POST /api/auth/logout`
- `POST /api/auth/forgot-password`
- `POST /api/auth/reset-password`

### 8.2 User and Role

- `GET /api/me`
- `GET /api/users`
- `POST /api/users`
- `PUT /api/users/{id}`
- `GET /api/roles`

### 8.3 Course

- `GET /api/courses`
- `POST /api/courses`
- `GET /api/courses/{id}`
- `PUT /api/courses/{id}`
- `DELETE /api/courses/{id}`

### 8.4 Enrollment

- `POST /api/courses/{id}/enroll`
- `DELETE /api/courses/{id}/enroll/{userId}`

### 8.5 Learning Content

- `POST /api/courses/{id}/modules`
- `POST /api/modules/{id}/lessons`
- `PUT /api/lessons/{id}`
- `DELETE /api/lessons/{id}`

### 8.6 Assignment

- `POST /api/courses/{id}/assignments`
- `PUT /api/assignments/{id}`
- `POST /api/assignments/{id}/submissions`
- `GET /api/assignments/{id}/submissions`
- `PUT /api/submissions/{id}/grade`

### 8.7 Announcement

- `POST /api/courses/{id}/announcements`
- `GET /api/courses/{id}/announcements`

## 9. Data and Storage Strategy

- Simpan domain utama di database relasional.
- Simpan file upload di storage terpisah dari aplikasi jika ukuran mulai besar.
- Gunakan JSON hanya untuk data yang benar-benar fleksibel, seperti opsi kuis atau metadata notifikasi.
- Terapkan soft delete pada entitas yang berisiko butuh audit atau pemulihan.

## 10. Prinsip Implementasi

- Pisahkan domain per modul agar backend mudah diuji.
- Jaga komponen Vue tetap kecil dan reusable.
- Jangan campur logika bisnis di komponen UI.
- Gunakan Inertia sebagai jembatan agar routing dan state tetap sederhana.
- Buat kontrak request dan response yang konsisten.
- Prioritaskan UX mobile-first.

## 11. Rekomendasi Struktur Pengembangan

- Phase 1: auth, user, role, course, enrollment, lesson, assignment, grading, announcement.
- Phase 2: quiz, notification, reporting, search/filter, import user.
- Phase 3: forum, sertifikat, kalender, integrasi eksternal.

## 12. Definition of Done Level Produk

Sebuah modul dianggap selesai jika:

- API sudah tersedia dan tervalidasi.
- UI tersedia di Vue dan mengikuti role pengguna.
- Hak akses sesuai aturan bisnis.
- Data utama tersimpan dengan relasi yang benar.
- Ada minimal satu skenario uji untuk alur utamanya.
