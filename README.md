# SIMPP PLN UP Pelaihari

Aplikasi internal untuk melihat ringkasan pelanggan, mengelola informasi pelanggan dan tagihan, serta mengimpor data pelanggan PLN UP Pelaihari.

> **Catatan status:** bagian ini membedakan fitur yang sudah aktif dari rancangan fitur. Menu atau proses yang disebut sebagai rencana belum tersedia untuk digunakan.

## Fitur yang sudah tersedia

### Autentikasi

- Masuk menggunakan nama pengguna dan kata sandi.
- Pengguna harus masuk dan memverifikasi email sebelum membuka dashboard dan halaman operasional.
- Lupa kata sandi dan tautan verifikasi email menggunakan email aplikasi.
- Percobaan masuk, permintaan reset kata sandi, dan pengiriman ulang verifikasi dibatasi lajunya.
- Pendaftaran pengguna publik belum tersedia; akun perlu dibuat melalui mekanisme administrasi aplikasi.

### Dashboard

- Menampilkan jumlah pelanggan, pelanggan dengan nomor telepon, pelanggan dengan koordinat, serta jumlah dan total nominal tagihan yang tersimpan.
- Menampilkan distribusi pelanggan berdasarkan tarif.
- Tab laporan dashboard berisi hingga 10 data pelanggan terbaru.
- Ringkasan pelanggan diambil dari database. Angka ini hanya mencerminkan data yang sudah diimpor atau disimpan.

### Data pelanggan dan tagihan

- Halaman pelanggan menyediakan tab data pelanggan dan tagihan.
- Pencarian dan filter tarif/status pembayaran tersedia pada daftar yang ditampilkan.
- Detail pelanggan menampilkan informasi identitas, alamat, meter, tarif/daya, tagihan, status pembayaran, dan lokasi jika koordinat tersedia.
- Peta detail menggunakan OpenStreetMap; tautan eksternal dapat membuka koordinat di peta.
- Status pembayaran dapat diperbarui dari panel detail. Pilihan status yang tersedia adalah **Belum Bayar**, **Belum Lunas**, **Janji Bayar**, dan **Sudah Lunas**.

### Import pelanggan

- Menerima workbook Excel `.xlsx` dan file `.csv` dengan batas ukuran 10 MB dan maksimal 5.000 pelanggan per file.
- Workbook memilih sheet bernama `Sheet2` jika ada; jika tidak, sheet pertama digunakan.
- Untuk Excel, header wajib mencakup `IDPEL`, salah satu kolom nomor telepon (`NO_HP`, `NO_TLP`, atau `NOMOR HP`), dan koordinat (`KOORDINAT_X`/`KOORDINAT_Y` atau `X`/`Y`).
- Untuk Excel, `NO_HP` diprioritaskan daripada `NO_TLP` dan `NOMOR HP`. Kolom yang dikenali mencakup nama, petugas, alamat, nomor kWh, KDDK, tarif, daya, total tagihan, dan koordinat. `X` dipetakan menjadi latitude dan `Y` menjadi longitude.
- Untuk CSV, header minimum adalah `id_pelanggan` dan `nama`. Kolom yang dapat diimpor meliputi `petugas`, `unit`, `nomor_telepon`, `alamat`, `nomor_kwh`, `kddk`, `tarif`, `daya`, `total_tagihan`, `latitude`, `longitude`, dan `status`.
- Baris dengan ID pelanggan kosong, ID duplikat dalam file, ID yang sudah terdaftar, atau data yang tidak valid akan ditolak. Import disimpan dalam transaksi sehingga kegagalan tidak meninggalkan import setengah jalan.
- Pelanggan baru berstatus aktif secara default jika status tidak diberikan.

### Laporan

- Halaman laporan menyediakan tampilan rekap, tombol cetak, dan ekspor CSV.
- **Batasan saat ini:** rekap wilayah, pembayaran, dan kampanye pada halaman ini masih berupa data contoh di file tampilan. Form periode, unit, dan kecamatan belum memfilter data database. Jangan gunakan angka laporan tersebut sebagai angka operasional.

## Alur penggunaan

### Alur masuk

1. Buka halaman masuk dan masukkan nama pengguna serta kata sandi.
2. Jika email akun belum diverifikasi, ikuti proses verifikasi melalui email.
3. Setelah berhasil masuk dan diverifikasi, aplikasi mengarahkan pengguna ke dashboard.
4. Gunakan menu **Logout** untuk mengakhiri sesi.

### Alur melihat dan memperbarui data

1. Buka menu **Pelanggan**.
2. Cari pelanggan atau gunakan filter tarif dan status pembayaran.
3. Buka detail untuk melihat informasi pelanggan dan lokasi.
4. Pilih status pembayaran baru lalu simpan. Aplikasi menampilkan hasil proses dan memperbarui status pada daftar.

### Alur import data

1. Buka halaman import pelanggan.
2. Siapkan file Excel atau CSV sesuai header yang didukung.
3. Pilih file dan mulai import.
4. Aplikasi memeriksa format, ukuran, jumlah baris, kolom, nilai, dan ID duplikat.
5. Jika valid, semua data disimpan dan aplikasi menampilkan jumlah pelanggan yang berhasil diimpor. Jika ada kesalahan, pesan validasi ditampilkan dan tidak ada data yang tersimpan sebagian.

### Alur laporan

1. Buka menu **Laporan**.
2. Gunakan tombol cetak atau ekspor CSV pada tabel yang tersedia.
3. Perlu diingat, data laporan wilayah dan kampanye saat ini masih contoh dan belum mengikuti filter.

## Pengaturan dan fitur yang direncanakan

Menu **Pengaturan** saat ini belum memiliki route, halaman, atau penyimpanan konfigurasi. Rancangan berikut adalah usulan pengembangan, bukan fitur aktif.

### Bagian pengaturan yang disarankan

1. **Profil akun** — ubah nama dan email akun yang sedang masuk. Perubahan email sebaiknya memerlukan verifikasi ulang.
2. **Keamanan** — ubah kata sandi dan kelola sesi akun.
3. **Identitas unit** — atur nama unit, kode unit, alamat, dan kontak yang digunakan pada dashboard atau laporan.
4. **Pengaturan import** — atur unit default dan dokumentasikan/pilih pemetaan header yang didukung. Validasi server tetap menjadi acuan.
5. **Template WhatsApp** — atur teks pengingat dengan placeholder seperti nama pelanggan, IDPEL, dan periode. Pratinjau pesan sebelum digunakan.
6. **Akun dan hak akses** — untuk penggunaan multi-admin, kelola akun serta izin melihat, mengubah, mengimpor, atau menghapus data.
7. **Backup dan ekspor data** — sediakan proses pencadangan serta informasi waktu backup terakhir.

### Alur pengaturan yang diusulkan

1. Pengguna masuk lalu membuka menu **Pengaturan**.
2. Pengguna memilih bagian yang ingin diubah dan mengisi formulir.
3. Aplikasi memvalidasi data dan hak akses.
4. Jika valid, perubahan disimpan ke konfigurasi/database dan aplikasi menampilkan konfirmasi. Jika tidak valid, aplikasi menampilkan kesalahan tanpa mengganti nilai tersimpan.
5. Untuk perubahan email, aplikasi mengirim tautan verifikasi ke alamat baru sebelum perubahan dianggap selesai.

## Fitur yang belum terhubung atau perlu dikembangkan

- Menu **Notifikasi** dan **Pengaturan** di sidebar belum terhubung ke halaman operasional.
- View dan beberapa method untuk CRUD pelanggan, lokasi, dan notifikasi tersedia di kode, tetapi belum dihubungkan melalui route aplikasi.
- Halaman notifikasi WhatsApp yang direncanakan baru sebatas menyiapkan tautan pesan; pengiriman otomatis dan pencatatan hasil kirim memerlukan integrasi tambahan.
- Laporan operasional perlu mengambil data dari database dan menerapkan filter yang dipilih.
- Fitur pengaturan yang dijelaskan di atas belum diimplementasikan.

## Menjalankan aplikasi secara lokal

### Prasyarat

- PHP 8.3 atau lebih baru.
- Composer.
- Node.js dan npm.
- MySQL atau database lain yang dikonfigurasi untuk aplikasi.

### Instalasi

1. Instal dependensi PHP:

   ```sh
   composer install
   ```

2. Buat file `.env` dari `.env.example` (di PowerShell):

   ```powershell
   Copy-Item .env.example .env
   ```

3. Buat application key:

   ```sh
   php artisan key:generate
   ```

4. Atur koneksi database (`DB_*`) dan email (`MAIL_*`) di `.env`, lalu jalankan migrasi:

   ```sh
   php artisan migrate
   ```

   Untuk membuat akun awal pengembangan lokal, jalankan seeder:

   ```sh
   php artisan db:seed
   ```

5. Instal dependensi frontend dan bangun aset:

   ```sh
   npm install
   npm run build
   ```

6. Jalankan server pengembangan, worker antrean, dan Vite:

   ```sh
   composer run dev
   ```

7. Buka alamat yang ditampilkan oleh Laravel (umumnya `http://localhost:8000`). Pastikan akun sudah dibuat dan emailnya diverifikasi.

> Seeder proyek menyediakan akun untuk pengembangan lokal. Periksa dan ubah kredensial seeder sebelum digunakan di lingkungan bersama; jangan gunakan akun seeder sebagai akun produksi.

## Pengujian

Jalankan pengujian backend dengan:

```sh
composer test
```

Bangun aset frontend untuk memeriksa proses kompilasi:

```sh
npm run build
```
