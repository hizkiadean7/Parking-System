# Sistem Parkir Hizkia Dean Andreas - Intern Test 2025

Aplikasi manajemen parkir berbasis web yang dibangun menggunakan **Laravel**. Sistem ini mencakup fitur operasional parkir (masuk/keluar) dan fitur pelaporan admin dengan perhitungan tarif flat.

## 📋 Spesifikasi Fitur
Sesuai dengan instruksi soal, aplikasi ini memiliki fitur:
1.  **Framework:** Laravel.
2.  **Database:** MySQL.
3.  **Kode Unik Otomatis:** Setiap kendaraan masuk mendapatkan kode karcis unik.
4.  **Tarif Flat:** Perhitungan biaya Rp 3.000 per jam (pembulatan ke atas).
5.  **Role Pengguna:**
    * **User (Operasional):** Input kendaraan masuk & proses kendaraan keluar.
    * **Admin:** Melihat laporan & filter tanggal.
6.  **Export Laporan:** Admin dapat mengunduh laporan dalam format CSV.

---

## ⚙️ Persyaratan Sistem (Requirements)
* PHP >= 8.0
* Composer
* MySQL Database

---

## 🚀 Panduan Instalasi (Step-by-Step)

Ikuti langkah ini untuk menjalankan proyek di komputer lokal:

1. Ekstrak & Masuk ke Folder
    Ekstrak file ZIP, lalu buka terminal di dalam folder proyek:
    cd parking-system

2. Install Dependencies
    Karena folder vendor tidak disertakan (untuk menghemat ukuran), jalankan perintah ini untuk mengunduh library Laravel:
    composer install

3. Konfigurasi Environment (.env)
    Salin file contoh konfigurasi:
    cp .env.example .env
    (Atau copy manual file .env.example lalu rename menjadi .env)

    Buka file .env dan atur koneksi database:
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=parking_db
    DB_USERNAME=root
    DB_PASSWORD=

4. Setup Database
Anda memiliki dua opsi untuk menyiapkan database:
    Opsi A (Menggunakan Migration - Lebih Bersih):
        Buat database kosong bernama parking_db di phpMyAdmin.
        Jalankan perintah migrasi di terminal:
        php artisan migrate

    Opsi B (Menggunakan File Dump SQL):
        Buat database kosong bernama parking_db di phpMyAdmin.
        Import file parking_db.sql yang disertakan dalam paket ZIP ini.

5. Generate Key Aplikasi
    php artisan key:generate

6. Jalankan Server
    php artisan serve

📖 Cara Penggunaan
1. Operasional Parkir (Halaman Utama)
    Akses: http://127.0.0.1:8000/
    Masuk: Ketik Nomor Polisi di kolom kiri, klik "Cetak Karcis". Sistem akan memberikan Kode Unik.
    Keluar: Ketik Kode Unik di kolom kanan, klik "Hitung Biaya". Sistem akan menampilkan total biaya dan mengubah status menjadi "Keluar".

2. Laporan Admin
    Akses: Klik tombol "Ke Halaman Admin" atau buka http://127.0.0.1:8000/admin
    Filter: Masukkan tanggal awal dan akhir, lalu klik "Terapkan Filter".
    Export: Klik tombol "Export ke CSV" untuk mengunduh data sesuai rentang tanggal yang dipilih.

📝 Catatan Teknis
    Validasi: Sistem menolak input plat nomor yang sama jika status kendaraan tersebut masih "Parked" (belum keluar).
    Perhitungan Jam: Durasi dihitung menggunakan selisih waktu masuk dan keluar. Kelebihan menit > 0 akan dibulatkan menjadi 1 jam penuh.

Terima Kasih.