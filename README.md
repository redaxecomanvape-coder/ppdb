# PPDB Online - Penerimaan Peserta Didik Baru

Aplikasi berbasis web untuk penerimaan peserta didik baru menggunakan PHP dan MySQL.

## Fitur Utama

### 1. Autentikasi Pengguna
- **Login Siswa/Orang Tua**: Dengan Email/NISN + Password
- **Login Admin**: Dengan Username + Password (hak akses lebih)
- **Register**: Untuk siswa baru membuat akun

### 2. Dashboard
- **Dashboard Siswa**:
  - Status pendaftaran (Menunggu, Diterima, Ditolak)
  - Data diri yang telah diisi
  - Tautan ke formulir pendaftaran
  - Progress pengisian formulir
- **Dashboard Admin**:
  - Jumlah pendaftar
  - Statistik penerimaan (diterima, ditolak, menunggu)
  - Notifikasi pendaftar baru
  - Akses cepat ke fungsi admin

### 3. Formulir Pendaftaran Siswa Baru
Formulir online yang diisi oleh siswa/orang tua:

#### Data Pribadi Siswa
- Nama lengkap
- Jenis kelamin
- Tempat & tanggal lahir
- Agama
- Alamat
- No. HP
- Email
- NISN
- Asal sekolah

#### Data Orang Tua/Wali
- Nama ayah/ibu/wali
- Pekerjaan
- Penghasilan
- No. HP orang tua
- Alamat orang tua

#### Data Sekolah Tujuan
- Pilihan jurusan/kelas (IPA, IPS, Bahasa)
- Tahun ajaran

#### Upload Dokumen
- Ijazah/rapor terakhir (PDF/JPG)
- Akta kelahiran
- Foto siswa
- Kartu Keluarga

### 4. Manajemen Data oleh Admin
- **Verifikasi Pendaftar**:
  - Melihat daftar pendaftar
  - Memverifikasi kelengkapan berkas
  - Mengubah status: Diterima / Ditolak / Menunggu
- **Edit Data Siswa**: Koreksi data jika diperlukan
- **Hapus Pendaftar**: Jika data duplikat atau tidak valid

### 5. Pencarian & Filter Data
- Cari siswa berdasarkan:
  - Nama
  - NISN
  - Asal sekolah
  - Status pendaftaran
- Filter berdasarkan:
  - Jurusan
  - Tanggal daftar
  - Status pendaftaran

### 6. Cetak Bukti Pendaftaran
- Siswa bisa mencetak bukti pendaftaran (PDF)
- Berisi data pribadi, status, dan nomor pendaftaran
- Dapat diunduh setelah form selesai

### 7. Notifikasi & Email (Placeholder)
- Notifikasi status melalui email
- Saat pendaftaran berhasil
- Saat status berubah (diterima/ditolak)
- Kirim email otomatis menggunakan PHPMailer (placeholder untuk implementasi nyata)

### 8. Manajemen Jadwal PPDB
- Admin bisa mengatur:
  - Tanggal pembukaan dan penutupan pendaftaran
  - Jadwal pengumuman
- Siswa hanya bisa daftar saat masa pendaftaran aktif

### 9. Backup & Export Data
- Admin bisa:
  - Export data siswa ke CSV
  - Backup database (opsional via PHPMyAdmin atau fitur bawaan)

### 10. Keamanan & Validasi
- Validasi input form (server & client side)
- Proteksi SQL Injection (menggunakan prepared statement)
- Upload file dengan validasi ekstensi dan ukuran
- Session management yang aman

## Struktur Database

### Tabel `users`
Menyimpan data pengguna (siswa dan admin):
- id (int, primary key)
- email (varchar)
- password (varchar)
- nama_lengkap (varchar)
- nisn (varchar)
- jenis_kelamin (enum)
- tempat_lahir (varchar)
- tanggal_lahir (date)
- agama (varchar)
- alamat (text)
- no_hp (varchar)
- asal_sekolah (varchar)
- Data orang tua (nama, pekerjaan, penghasilan, no_hp)
- alamat_orang_tua (text)
- pilihan_jurusan (varchar)
- tahun_ajaran (varchar)
- status_pendaftaran (enum: Menunggu, Diterima, Ditolak)
- nomor_pendaftaran (varchar)
- role (enum: siswa, admin)
- created_at (timestamp)

### Tabel `documents`
Menyimpan path dokumen yang diupload:
- id (int, primary key)
- user_id (int, foreign key ke users)
- document_type (varchar: ijazah, akta_kelahiran, foto_siswa, kartu_keluarga)
- file_path (varchar)
- uploaded_at (timestamp)

### Tabel `settings`
Menyimpan pengaturan sistem:
- id (int, primary key)
- setting_key (varchar)
- setting_value (text)

## Instalasi

1. Clone atau download repository ini
2. Buat database MySQL dengan nama `ppdb`
3. Import file `database.sql` ke database tersebut
4. Sesuaikan konfigurasi database di `config/database.php`
5. Pastikan server web (Apache/Nginx) dan PHP sudah terinstall
6. Akses aplikasi melalui browser

## Konfigurasi Awal

Setelah instalasi, Anda dapat login sebagai admin dengan:
- Username: admin
- Password: admin123

Disarankan untuk segera mengganti password admin setelah login pertama.

## Fitur Keamanan

- Password dienkripsi dengan bcrypt
- Prepared statement untuk mencegah SQL Injection
- Validasi input di sisi server
- Validasi file upload (ekstensi dan ukuran)
- Session management yang aman

## Teknologi yang Digunakan

- **Backend**: PHP 8+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML, CSS, JavaScript
- **Library**: 
  - FPDF untuk pembuatan PDF
  - (Placeholder) PHPMailer untuk email

## Pengembangan Lebih Lanjut

Beberapa fitur dapat dikembangkan lebih lanjut:
1. Integrasi PHPMailer untuk pengiriman email nyata
2. Penambahan captcha untuk keamanan
3. Fitur reset password
4. Dashboard analitik untuk admin
5. Notifikasi real-time
6. REST API untuk integrasi dengan sistem lain

## Lisensi

Aplikasi ini dikembangkan untuk keperluan pendidikan dan dapat digunakan secara bebas dengan tetap mencantumkan sumber asal.