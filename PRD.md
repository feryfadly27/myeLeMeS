# PRD - myeLeMeS

## 1. Ringkasan Produk

`myeLeMeS` adalah aplikasi Learning Management System (LMS) yang terinspirasi dari Moodle, tetapi dirancang lebih ringkas, sederhana, dan fokus pada inti proses pembelajaran digital. Produk ini ditujukan untuk sekolah, lembaga pelatihan, komunitas belajar, dan tim internal perusahaan yang membutuhkan sistem pembelajaran terstruktur tanpa kompleksitas berlebihan.

Backend dibangun dengan Laravel sebagai fondasi logika bisnis, API, autentikasi, dan administrasi sistem. Frontend untuk pengguna dibangun dengan Vue.js agar pengalaman penggunaan tetap cepat, interaktif, dan mudah dipelihara.

## 2. Masalah yang Ingin Diselesaikan

Banyak LMS di pasar terlalu berat, terlalu banyak fitur, atau terlalu rumit untuk tim kecil dan institusi yang hanya membutuhkan fungsi inti. Akibatnya:

- Admin kesulitan melakukan setup awal.
- Pengajar terbebani oleh banyak menu dan alur yang tidak perlu.
- Siswa bingung saat mengakses materi, tugas, dan penilaian.
- Pengembangan fitur baru menjadi mahal karena sistem terlalu kompleks.

Produk ini bertujuan memberi pengalaman LMS yang lebih fokus, cepat dipahami, dan mudah diadopsi.

## 3. Tujuan Produk

### Tujuan Utama

- Menyediakan LMS yang cukup lengkap untuk aktivitas belajar inti.
- Menyederhanakan alur penggunaan untuk admin, pengajar, dan siswa.
- Menyediakan fondasi teknis yang rapi agar mudah dikembangkan.

### Tujuan Bisnis

- Mempercepat implementasi LMS untuk organisasi kecil hingga menengah.
- Menurunkan biaya pemeliharaan dan pengembangan.
- Menyediakan produk yang bisa dikustomisasi sesuai kebutuhan institusi.

## 4. Prinsip Produk

- Simpel, bukan minimalis berlebihan.
- Fokus pada workflow inti belajar mengajar.
- Mudah dipahami dalam 1-2 kali penggunaan.
- Modular agar fitur dapat ditambah tanpa merusak struktur utama.
- Mobile-friendly sejak awal.

## 5. Target Pengguna

### 5.1 Admin Sistem

Mengelola pengguna, kelas, konfigurasi, dan laporan umum.

### 5.2 Pengajar

Membuat kelas, mengunggah materi, memberi tugas, menilai pekerjaan, dan memantau progres.

### 5.3 Siswa / Peserta

Mengakses kelas, materi, tugas, kuis, pengumuman, dan nilai.

### 5.4 Pimpinan / Koordinator

Melihat ringkasan aktivitas, progres kelas, dan performa pembelajaran.

## 6. Ruang Lingkup Produk

## 6.1 In Scope untuk MVP

- Autentikasi dan manajemen akun.
- Manajemen peran: admin, pengajar, siswa.
- Manajemen kelas / course.
- Pendaftaran peserta ke kelas.
- Modul materi belajar.
- Modul tugas.
- Modul kuis sederhana.
- Pengumuman kelas.
- Penilaian dan rekap nilai.
- Dashboard ringkas untuk tiap peran.
- Notifikasi dasar dalam aplikasi.
- Pencarian dan filter sederhana.
- Laporan aktivitas dasar.

## 6.2 Out of Scope untuk MVP

- Video conference bawaan.
- Gamifikasi kompleks.
- Marketplace course.
- Multi-tenant enterprise yang sangat kompleks.
- Mobile app native.
- Integrasi SCORM penuh pada tahap awal.
- AI tutor atau rekomendasi cerdas.

## 7. Persona dan Kebutuhan Utama

### Admin

- Ingin mengelola sistem dengan cepat.
- Butuh visibilitas jumlah pengguna, kelas, dan aktivitas.
- Perlu kontrol akses dan konfigurasi dasar.

### Pengajar

- Ingin membuat kelas dan konten dengan alur singkat.
- Butuh cara mudah memberi tugas dan menilai.
- Ingin melihat siswa yang aktif dan yang tertinggal.

### Siswa

- Ingin masuk ke kelas dan langsung tahu apa yang harus dikerjakan.
- Butuh akses cepat ke materi, deadline, dan nilai.
- Ingin antarmuka yang tidak membingungkan.

## 8. User Journey Inti

### 8.1 Admin Menyiapkan Sistem

1. Login ke dashboard admin.
2. Membuat akun pengajar dan siswa atau mengimpor data.
3. Membuat struktur kelas atau kategori kursus.
4. Menetapkan pengajar ke kelas.
5. Memantau aktivitas awal.

### 8.2 Pengajar Membuat Kelas

1. Login ke dashboard pengajar.
2. Membuat course baru.
3. Menambahkan deskripsi, jadwal, dan cover.
4. Mengunggah materi.
5. Membuat tugas atau kuis.
6. Mengumumkan kelas.

### 8.3 Siswa Mengikuti Pembelajaran

1. Login ke dashboard siswa.
2. Melihat kelas yang diikuti.
3. Membuka materi dan membaca instruksi.
4. Mengumpulkan tugas atau mengerjakan kuis.
5. Melihat nilai dan umpan balik.

## 9. Fitur Fungsional

## 9.1 Autentikasi dan Akun

- Login dan logout.
- Registrasi jika diizinkan.
- Reset password.
- Profil pengguna.
- Manajemen role dan permission.

## 9.2 Dashboard

- Ringkasan aktivitas harian.
- Kelas aktif.
- Tugas menunggu.
- Pengumuman terbaru.
- Statistik sederhana sesuai role.

## 9.3 Manajemen Kursus / Kelas

- Buat, ubah, hapus course.
- Kategori dan tag sederhana.
- Deskripsi course.
- Pengajar utama dan asisten.
- Jadwal / periode belajar.
- Status publik / privat.

## 9.4 Enrolment / Peserta Kelas

- Pendaftaran manual oleh admin/pengajar.
- Join dengan kode kelas atau undangan.
- Daftar peserta.
- Keluarkan peserta dari kelas.

## 9.5 Materi Pembelajaran

- Teks, file, dan tautan.
- Susunan materi per modul atau minggu.
- Tandai materi telah dibaca.
- Unduh file lampiran.

## 9.6 Tugas

- Buat tugas dengan deskripsi dan deadline.
- Upload jawaban file atau teks.
- Status tugas: draft, published, submitted, graded.
- Rubrik sederhana atau skor manual.
- Umpan balik dari pengajar.

## 9.7 Kuis Sederhana

- Pilihan ganda, benar/salah, isian singkat.
- Batas waktu pengerjaan.
- Skor otomatis untuk tipe tertentu.
- Review hasil untuk pengajar dan siswa.

## 9.8 Penilaian

- Rekap nilai per tugas dan kuis.
- Nilai akhir per course.
- Bobot penilaian sederhana.
- Riwayat perubahan nilai.

## 9.9 Pengumuman dan Komunikasi

- Pengumuman tingkat course.
- Pengumuman tingkat sistem.
- Komentar atau diskusi sederhana jika diperlukan.
- Notifikasi in-app untuk aktivitas penting.

## 9.10 Laporan

- Jumlah pengguna aktif.
- Jumlah course aktif.
- Penyelesaian tugas.
- Partisipasi kelas.
- Aktivitas login dan belajar.

## 10. Kebutuhan Non-Fungsional

## 10.1 Kinerja

- Dashboard utama harus responsif dan cepat dimuat.
- Query penting harus dioptimalkan dengan pagination dan indexing.
- File besar sebaiknya disimpan di storage terpisah.

## 10.2 Keamanan

- Autentikasi berbasis token atau session yang aman.
- Authorization berbasis role dan permission.
- Validasi input di backend.
- Proteksi upload file.
- Audit log untuk aksi penting.

## 10.3 Skalabilitas

- Arsitektur API siap dipakai frontend lain.
- Modul fitur dipisahkan secara jelas.
- Mudah menambah notifikasi, integrasi, dan reporting di kemudian hari.

## 10.4 Kegunaan

- Navigasi ringkas.
- Bahasa antarmuka jelas dan konsisten.
- Mobile-first untuk akses siswa.
- Minim klik untuk tugas umum.

## 10.5 Keandalan

- Error handling jelas.
- Backup data terjadwal.
- Logging untuk error backend dan aktivitas penting.

## 11. Arsitektur Sistem

## 11.1 Backend Laravel

Laravel akan menangani:

- Autentikasi dan otorisasi.
- REST API.
- Business logic.
- Pengelolaan database.
- Queue untuk proses asinkron seperti notifikasi dan email.
- File storage dan manajemen upload.

## 11.2 Frontend Vue.js

Vue.js akan digunakan untuk:

- Dashboard berbasis peran.
- Form CRUD yang interaktif.
- Halaman kelas, materi, tugas, kuis, dan nilai.
- UX yang lebih cepat tanpa reload penuh.

## 11.3 Komponen Pendukung

- Database relasional: MySQL atau PostgreSQL.
- Cache: Redis jika diperlukan.
- Storage file: lokal atau object storage seperti S3-compatible.
- Queue worker untuk job background.
- Email service untuk notifikasi.

## 12. Modul Sistem

### 12.1 Modul Identitas dan Akses

- User.
- Role.
- Permission.
- Session / token.

### 12.2 Modul Akademik

- Course.
- Enrollment.
- Lesson / material.
- Assignment.
- Quiz.
- Grade.

### 12.3 Modul Komunikasi

- Announcement.
- Notification.
- Comment / discussion jika diaktifkan.

### 12.4 Modul Pelaporan

- Activity log.
- Attendance / participation basic.
- Learning progress.

## 13. Model Data Tingkat Tinggi

## 13.1 Entitas Utama

- users
- roles
- permissions
- courses
- course_members
- modules
- lessons
- assignments
- assignment_submissions
- quizzes
- quiz_questions
- quiz_attempts
- grades
- announcements
- notifications
- activity_logs

## 13.2 Relasi Utama

- Satu user dapat memiliki satu atau lebih role.
- Satu course memiliki satu atau beberapa pengajar.
- Satu course memiliki banyak peserta.
- Satu course memiliki banyak modul dan materi.
- Satu assignment memiliki banyak submission.
- Satu quiz memiliki banyak question dan attempt.
- Satu course memiliki banyak announcement.

## 14. API yang Dibutuhkan

### Auth

- `POST /api/auth/login`
- `POST /api/auth/logout`
- `POST /api/auth/register` bila dibuka
- `POST /api/auth/forgot-password`
- `POST /api/auth/reset-password`

### User dan Role

- `GET /api/me`
- `GET /api/users`
- `POST /api/users`
- `PUT /api/users/{id}`
- `GET /api/roles`

### Course

- `GET /api/courses`
- `POST /api/courses`
- `GET /api/courses/{id}`
- `PUT /api/courses/{id}`
- `DELETE /api/courses/{id}`

### Enrollment

- `POST /api/courses/{id}/enroll`
- `DELETE /api/courses/{id}/enroll/{userId}`

### Material

- `POST /api/courses/{id}/lessons`
- `PUT /api/lessons/{id}`
- `DELETE /api/lessons/{id}`

### Assignment

- `POST /api/courses/{id}/assignments`
- `POST /api/assignments/{id}/submissions`
- `GET /api/assignments/{id}/submissions`
- `PUT /api/submissions/{id}/grade`

### Quiz

- `POST /api/courses/{id}/quizzes`
- `POST /api/quizzes/{id}/attempts`
- `GET /api/quizzes/{id}/results`

### Announcement

- `POST /api/courses/{id}/announcements`
- `GET /api/courses/{id}/announcements`

## 15. Struktur Frontend

### Halaman Umum

- Login
- Forgot password
- Reset password
- Profile

### Dashboard Admin

- Ringkasan sistem
- Manajemen user
- Manajemen course
- Laporan

### Dashboard Pengajar

- Course yang diajar
- Materi
- Tugas
- Kuis
- Nilai
- Pengumuman

### Dashboard Siswa

- Course saya
- Tugas saya
- Kuis saya
- Nilai saya
- Pengumuman

## 16. Aturan Bisnis

- Siswa hanya bisa mengakses course yang sudah di-enroll.
- Pengajar hanya bisa mengelola course yang menjadi tanggung jawabnya.
- Deadline tugas harus divalidasi oleh sistem.
- Submission setelah deadline mengikuti kebijakan yang ditetapkan course.
- Nilai akhir dihitung dari komponen yang telah ditentukan course.
- Aktivitas penting harus tercatat di log.

## 17. Prioritas Pengembangan

## Fase 1 - MVP

- Autentikasi dan role.
- Course management.
- Enrollment.
- Material.
- Assignment.
- Basic grading.
- Announcement.
- Dashboard sederhana.

## Fase 2

- Quiz.
- Notifikasi lebih lengkap.
- Laporan progres.
- Pencarian dan filter lebih baik.
- Import data pengguna.

## Fase 3

- Diskusi atau forum ringan.
- Sertifikat.
- Integrasi kalender.
- Integrasi pihak ketiga.
- Template course.

## 18. Definisi Sukses

Produk dianggap berhasil jika:

- Admin dapat menyiapkan sistem dalam waktu singkat.
- Pengajar dapat membuat dan menjalankan kelas tanpa bantuan teknis besar.
- Siswa dapat menyelesaikan tugas utama tanpa kebingungan.
- Sistem stabil saat dipakai beberapa kelas aktif secara bersamaan.
- Struktur kode tetap mudah dikembangkan untuk fase berikutnya.

## 19. Risiko dan Mitigasi

- Risiko: Scope creep terlalu cepat.
  - Mitigasi: Jaga MVP tetap fokus pada fungsi inti.
- Risiko: UX masih terlalu rumit.
  - Mitigasi: Validasi desain awal dengan skenario pengguna nyata.
- Risiko: Struktur data tidak fleksibel.
  - Mitigasi: Desain model course dan grading modular sejak awal.
- Risiko: Upload file dan storage membebani server.
  - Mitigasi: Gunakan storage eksternal dan pembatasan file.

## 20. Asumsi

- Pengguna utama memahami konsep kelas, tugas, dan nilai.
- Organisasi penerap memiliki admin yang mengelola setup awal.
- Kebutuhan awal lebih penting dari fitur lanjutan yang kompleks.
- Produk akan dikembangkan sebagai web app terlebih dahulu.

## 21. Pertanyaan Terbuka

- Apakah sistem akan mendukung registrasi mandiri atau hanya undangan admin?
- Apakah grading memakai bobot fleksibel per course sejak MVP?
- Apakah forum diskusi masuk fase awal atau fase lanjutan?
- Apakah akan ada multi-instansi untuk beberapa sekolah/organisasi?
- Apakah perlu integrasi SSO sejak awal?

## 22. Catatan Implementasi Teknis

- Gunakan Laravel untuk API, validasi, policy, job, dan storage abstraction.
- Gunakan Vue.js untuk UI interaktif dan komponen reusable.
- Pisahkan domain akademik agar mudah diuji.
- Siapkan struktur API yang konsisten sejak awal.
- Prioritaskan pengalaman mobile agar siswa nyaman mengakses dari ponsel.

## 23. Output yang Diharapkan dari PRD Ini

Dokumen ini menjadi acuan awal untuk:

- Perancangan database.
- Perancangan API.
- Desain UI/UX.
- Breakdown task frontend dan backend.
- Penyusunan sprint pengembangan MVP.
