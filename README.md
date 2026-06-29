Berikut **README.md lengkap** untuk project SIAKAD Laravel kamu (CRUD + Auth + Dashboard statistik + KRS + tema maroon putih).

---

# 📚 SIAKAD (Sistem Informasi Akademik) - Laravel 12

Sistem Informasi Akademik sederhana berbasis **Laravel 12** dengan fitur CRUD lengkap untuk Dosen, Mahasiswa, Mata Kuliah, Jadwal, dan KRS serta Dashboard Statistik Admin.

---

## 🚀 Teknologi yang digunakan

* Laravel 12
* PHP 8.2+
* MySQL / MariaDB
* Tailwind CSS
* Laravel Breeze (Authentication)

---

## 🎯 Fitur Aplikasi

### 🔐 Authentication

* Login
* Register
* Logout
* Middleware Auth

---

### 👨‍🏫 Data Dosen (CRUD)

* Tambah Dosen
* Edit Dosen
* Hapus Dosen
* Lihat Data Dosen

Field:

* NIDN
* Nama Dosen
* Email
* No HP

---

### 🎓 Data Mahasiswa (CRUD)

* Tambah Mahasiswa
* Edit Mahasiswa
* Hapus Mahasiswa
* Lihat Data Mahasiswa

Field:

* NIM
* Nama Mahasiswa
* Jurusan
* Angkatan

---

### 📘 Mata Kuliah (CRUD)

* Tambah Mata Kuliah
* Edit Mata Kuliah
* Hapus Mata Kuliah

Field:

* Kode MK
* Nama MK
* SKS
* Semester

---

### 📅 Jadwal Kuliah (CRUD)

* Tambah Jadwal
* Edit Jadwal
* Hapus Jadwal

Relasi:

* Dosen
* Mata Kuliah

Field:

* Hari
* Jam
* Kelas

---

### 🧾 KRS (Kartu Rencana Studi)

* Mahasiswa dapat melihat jadwal
* Mengambil mata kuliah
* Menghapus KRS
* Melihat daftar KRS

Relasi:

* Mahasiswa → Jadwal

---

### 📊 Dashboard Admin (Statistik)

Menampilkan jumlah data:

* Jumlah Mahasiswa (`Mahasiswa::count()`)
* Jumlah Dosen (`Dosen::count()`)
* Jumlah Mata Kuliah (`Matakuliah::count()`)
* Jumlah Jadwal (`Jadwal::count()`)
* Jumlah KRS (`Krs::count()`)

---

## 🎨 Tampilan UI

* Tema **Maroon & Putih**
* Menggunakan Tailwind CSS
* Card dashboard modern
* Responsive design

---

## ⚙️ Instalasi Project

### 1. Clone / Copy Project

```bash
git clone <repo-kamu>
cd siakad
```

---

### 2. Install Dependency

```bash
composer install
npm install
```

---

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

---

### 4. Setup Database

Edit `.env`:

```env
DB_DATABASE=siakad
DB_USERNAME=root
DB_PASSWORD=
```

---

### 5. Jalankan Migration

```bash
php artisan migrate
```

---

### 6. Jalankan Server

```bash
php artisan serve
```

---

## 📁 Struktur Folder Penting

```
app/
 ├── Models/
 │    ├── Dosen.php
 │    ├── Mahasiswa.php
 │    ├── Matakuliah.php
 │    ├── Jadwal.php
 │    └── Krs.php

app/Http/Controllers/
 ├── DosenController.php
 ├── MahasiswaController.php
 ├── MatakuliahController.php
 ├── JadwalController.php
 └── KrsController.php

resources/views/
 ├── dashboard/
 ├── dosen/
 ├── mahasiswa/
 ├── matakuliah/
 ├── jadwal/
 └── krs/
```

---

## 🔗 Route Utama

```php
Route::resource('dosen', DosenController::class);
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('matakuliah', MatakuliahController::class);
Route::resource('jadwal', JadwalController::class);
Route::resource('krs', KrsController::class);
```

Dashboard:

```php
Route::get('/dashboard', function () {
    return view('dashboard.dashboard', [
        'mahasiswa' => Mahasiswa::count(),
        'dosen' => Dosen::count(),
        'matakuliah' => Matakuliah::count(),
        'jadwal' => Jadwal::count(),
        'krs' => Krs::count(),
    ]);
})->middleware('auth');
```

---

## 🧠 Catatan Penting

* Pastikan relasi Eloquent sudah benar
* Pastikan `fillable` di model sudah diisi
* Gunakan `php artisan optimize:clear` jika ada error route/view
* Pastikan migration tidak error

---

## 📌 Status Project

✔ CRUD Lengkap
✔ Relasi Database
✔ Auth System
✔ Dashboard Statistik
✔ KRS System
✔ UI Maroon White Theme

---

## 🔥 Pengembangan Lanjutan (Opsional)

* Role Admin & Mahasiswa
* Validasi lebih ketat
* Export KRS PDF
* Filter jadwal per semester
* API Laravel


🔥 versi **professional SIAKAD kampus (pakai role + dashboard real UI + export PDF + grafik chart)**
