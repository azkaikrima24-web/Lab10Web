# LAB10_PHP_OOP — Praktikum 10 dan Praktikum 11

## 1. Deskripsi Project

Project ini merupakan aplikasi web berbasis PHP dan MySQL yang dikembangkan melalui Praktikum 10 dan Praktikum 11.

Pada Praktikum 10, aplikasi dibangun menggunakan konsep Object-Oriented Programming (OOP), modularisasi, class library, koneksi database, operasi CRUD, serta sistem routing menggunakan front controller.

Pada Praktikum 11, aplikasi dikembangkan lebih lanjut dengan menambahkan fitur autentikasi dan manajemen session, meliputi registrasi, login, logout, dashboard, profil pengguna, serta pembatasan hak akses berdasarkan role.

Aplikasi memiliki beberapa modul pengelolaan data, yaitu Artikel, Produk, Kategori, dan Barang.

## 2. Tujuan Praktikum

### Praktikum 10 — PHP OOP dan Framework Modular

1. Memahami konsep class, object, property, method, dan constructor.
2. Menerapkan konsep OOP dalam pemrograman PHP.
3. Membuat class library Form dan Database.
4. Menghubungkan aplikasi PHP dengan database MySQL.
5. Menerapkan operasi CRUD menggunakan database.
6. Memahami prepared statement untuk mengurangi risiko SQL Injection.
7. Membuat struktur aplikasi secara modular.
8. Menerapkan front controller, routing whitelist, dan URL rewrite.

### Praktikum 11 — Autentikasi dan Manajemen Session

1. Memahami konsep autentikasi dan otorisasi.
2. Membuat fitur registrasi dan login pengguna.
3. Mengamankan password menggunakan `password_hash()`.
4. Memverifikasi password menggunakan `password_verify()`.
5. Mengelola session pengguna.
6. Membuat dashboard dan profil pengguna.
7. Membatasi akses halaman berdasarkan status login.
8. Menerapkan pembatasan akses berdasarkan role pengguna.

## 3. Teknologi dan Perangkat Lunak

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman server-side |
| MySQL | Sistem manajemen database |
| XAMPP | Menyediakan Apache dan MySQL |
| Apache | Web server |
| Visual Studio Code | Editor kode program |
| HTML | Struktur halaman web |
| CSS | Pengaturan tampilan |
| phpMyAdmin | Pengelolaan database |

## 4. Struktur Folder Project

Struktur utama project setelah pengembangan Praktikum 10 dan 11:

```text
Lab10_php_oop/
│
├── class/
│   ├── Database.php
│   ├── Form.php
│   ├── Produk.php
│   └── Auth.php
│
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   │
│   ├── produk/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   │
│   ├── kategori/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   │
│   ├── barang/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   │
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   │
│   ├── dashboard/
│   │   └── index.php
│   │
│   ├── profile/
│   │   └── index.php
│   │
│   └── admin/
│       └── index.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── assets/
├── config.php
├── index.php
├── .htaccess
└── README.md
```

Keterangan:

- `class/`: Menyimpan class yang digunakan dalam aplikasi.
- `module/`: Menyimpan halaman berdasarkan fungsi masing-masing modul.
- `template/`: Menyimpan bagian tampilan yang digunakan bersama.
- `assets/`: Menyimpan file pendukung aplikasi.
- `config.php`: Menyimpan konfigurasi koneksi database.
- `index.php`: Berfungsi sebagai front controller dan pengatur routing.
- `.htaccess`: Mengatur URL agar dapat diarahkan melalui front controller.

## 5. Konfigurasi Database

Aplikasi menggunakan database MySQL dengan nama `latihan1`.

Konfigurasi koneksi database terdapat pada file `config.php`.

```php
<?php
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan1"
];
?>
```

Database dikelola menggunakan phpMyAdmin melalui XAMPP.

Tabel yang digunakan dalam aplikasi meliputi:

- `artikel`
- `kategori`
- `data_barang`
- Tabel pendukung modul produk sesuai implementasi project.
- `users`

### Struktur Tabel Users

Tabel `users` digunakan untuk menyimpan data akun pengguna.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT | Primary key dan auto increment |
| nama | VARCHAR(100) | Nama pengguna |
| email | VARCHAR(100) | Email pengguna dan bersifat unique |
| password_hash | VARCHAR(255) | Password yang telah di-hash |
| role | VARCHAR(20) | Hak akses pengguna, default user |

Pembuatan tabel:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);
```

## 6. Implementasi Praktikum 10 — OOP dan Modularisasi

### A. Konsep Object-Oriented Programming

OOP merupakan paradigma pemrograman yang menggunakan class dan object untuk menyusun program agar lebih terstruktur dan dapat digunakan kembali.

Konsep OOP yang diterapkan:

1. **Class:** Cetak biru untuk membuat object.
2. **Object:** Hasil instansiasi dari class.
3. **Property:** Variabel yang berada di dalam class.
4. **Method:** Fungsi yang berada di dalam class.
5. **Constructor:** Method khusus yang dijalankan ketika object dibuat.
6. **Encapsulation:** Membatasi akses langsung terhadap data di dalam class.

### B. Class Form

File `class/Form.php` digunakan untuk membuat form secara dinamis.

Class ini mendukung pembuatan elemen input seperti text, textarea, select, radio, checkbox, password, dan date sesuai implementasi class.

Beberapa fungsi yang digunakan antara lain:

- `__construct()` untuk mengatur action dan tombol submit.
- `addField()` untuk menambahkan field.
- `displayForm()` untuk menampilkan form.

Contoh penggunaan:

```php
require_once __DIR__ . '/class/Form.php';

$form = new Form('simpan.php', 'Simpan Data');
```

### C. Class Database

File `class/Database.php` digunakan untuk mengelola koneksi dan operasi database.

Class Database menangani proses pengambilan, penambahan, perubahan, dan penghapusan data.

Penggunaan prepared statement diterapkan pada query yang menggunakan input pengguna untuk membantu mengurangi risiko SQL Injection.

### D. Modularisasi

Modularisasi dilakukan dengan memisahkan kode berdasarkan fungsi dan tanggung jawabnya.

Contohnya, halaman artikel ditempatkan di `module/artikel/`, sedangkan halaman barang ditempatkan di `module/barang/`.

Dengan struktur tersebut, kode lebih mudah dikelola dan dikembangkan.

### E. CRUD

CRUD merupakan singkatan dari:

- **Create:** Menambahkan data.
- **Read:** Menampilkan data.
- **Update:** Mengubah data.
- **Delete:** Menghapus data.

Operasi CRUD diterapkan pada modul pengelolaan data seperti Artikel, Produk, Kategori, dan Barang.

### F. Front Controller dan Routing

File `index.php` berfungsi sebagai gerbang utama aplikasi. Setiap permintaan halaman diarahkan melalui front controller berdasarkan daftar route yang telah ditentukan.

Routing whitelist digunakan untuk membatasi halaman yang dapat diakses sehingga alamat URL yang tidak terdaftar akan menampilkan halaman 404.

File `.htaccess` membantu meneruskan URL ke `index.php` agar alamat halaman lebih sederhana.

## 7. Implementasi Praktikum 11 — Autentikasi dan Manajemen Session

### A. Class Auth

File `class/Auth.php` digunakan untuk mengatur autentikasi dan hak akses pengguna.

Method yang diterapkan:

- `check()` untuk memeriksa apakah pengguna sudah login.
- `user()` untuk mengambil data pengguna dari session.
- `requireLogin()` untuk membatasi halaman bagi pengguna yang belum login.
- `requireRole($role)` untuk membatasi halaman berdasarkan role.

### B. Registrasi

Halaman registrasi berada pada:

`module/auth/register.php`

Fitur registrasi meliputi:

1. Mengisi nama, email, password, dan konfirmasi password.
2. Memeriksa kolom wajib.
3. Memvalidasi format email.
4. Memeriksa panjang password minimal 8 karakter.
5. Memeriksa kesesuaian konfirmasi password.
6. Memeriksa apakah email sudah terdaftar.
7. Menyimpan password dalam bentuk hash.

Password diamankan menggunakan:

```php
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
```

Role pengguna saat registrasi publik secara otomatis ditetapkan sebagai `user`, sehingga pengguna tidak dapat memilih role admin melalui form registrasi.

### C. Login

Halaman login berada pada:

`module/auth/login.php`

Proses login dilakukan dengan mencari akun berdasarkan email, kemudian memeriksa password menggunakan:

```php
password_verify($password, $user["password_hash"]);
```

Jika email dan password benar, sistem membuat session pengguna dan memperbarui session ID menggunakan:

```php
session_regenerate_id(true);
```

Data pengguna yang disimpan dalam session meliputi ID, nama, email, dan role.

### D. Dashboard

Halaman dashboard berada pada:

`module/dashboard/index.php`

Dashboard hanya dapat diakses oleh pengguna yang sudah login. Halaman ini menampilkan informasi akun pengguna, seperti ID, nama, email, dan role.

### E. Profil Pengguna

Halaman profil berada pada:

`module/profile/index.php`

Halaman ini menampilkan informasi nama, email, dan role pengguna yang sedang login.

### F. Logout

Halaman logout berada pada:

`module/auth/logout.php`

Proses logout dilakukan dengan menghapus data session, menghapus cookie session, menghancurkan session, kemudian mengarahkan pengguna kembali ke halaman login.

### G. Hak Akses Admin

Halaman admin berada pada:

`module/admin/index.php`

Halaman tersebut hanya dapat diakses oleh pengguna dengan role `admin`.

Pemeriksaan hak akses dilakukan melalui:

```php
Auth::requireRole('admin');
```

Jika pengguna dengan role `user` mencoba membuka halaman admin, sistem akan menampilkan pesan 403 — pengguna tidak memiliki hak akses.

## 8. Daftar Route Aplikasi

| Route | Fungsi | Hak Akses |
|---|---|---|
| `/artikel/index` | Daftar artikel | Login sesuai pengaturan route |
| `/artikel/tambah` | Tambah artikel | Login |
| `/artikel/ubah` | Ubah artikel | Login |
| `/artikel/hapus` | Hapus artikel | Login |
| `/produk/index` | Daftar produk | Login sesuai pengaturan route |
| `/produk/tambah` | Tambah produk | Login |
| `/produk/ubah` | Ubah produk | Login |
| `/produk/hapus` | Hapus produk | Login |
| `/kategori/index` | Daftar kategori | Login sesuai pengaturan route |
| `/kategori/tambah` | Tambah kategori | Login |
| `/kategori/ubah` | Ubah kategori | Login |
| `/kategori/hapus` | Hapus kategori | Login |
| `/barang/index` | Daftar barang | Login sesuai pengaturan route |
| `/barang/tambah` | Tambah barang | Login |
| `/barang/ubah` | Ubah barang | Login |
| `/barang/hapus` | Hapus barang | Login |
| `/auth/register` | Registrasi akun | Publik |
| `/auth/login` | Login akun | Publik |
| `/auth/logout` | Logout akun | Login |
| `/dashboard/index` | Dashboard | Login |
| `/profile/index` | Profil pengguna | Login |
| `/admin/index` | Halaman admin | Admin |

Catatan: Halaman daftar CRUD mengikuti pengaturan route pada project, sedangkan halaman tambah, ubah, dan hapus dilindungi dengan pemeriksaan login.

## 9. Akun Pengujian

Akun berikut digunakan untuk menguji pembatasan hak akses aplikasi.

| Jenis Akun | Role | Keterangan |
|---|---|---|
| Akun pertama | admin | Menguji akses dashboard dan halaman admin |
| Akun kedua | user | Menguji akses pengguna biasa dan pembatasan halaman admin |

Password asli tidak dicantumkan dalam dokumentasi.

## 10. Pengujian Aplikasi

Pengujian dilakukan untuk memastikan fitur Praktikum 10 dan Praktikum 11 berjalan sesuai fungsinya.

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Menampilkan halaman CRUD | Berhasil |
| 2 | Menambahkan data | Diuji melalui modul CRUD |
| 3 | Mengubah dan menghapus data | Diuji melalui modul CRUD |
| 4 | Mengakses route tidak dikenal | Menampilkan 404 |
| 5 | Registrasi akun baru | Berhasil |
| 6 | Registrasi menggunakan email yang sama | Ditolak |
| 7 | Memeriksa password di database | Tersimpan dalam bentuk hash |
| 8 | Login dengan password salah | Ditolak |
| 9 | Login dengan data benar | Berhasil |
| 10 | Membuka dashboard tanpa login | Dialihkan ke halaman login |
| 11 | Refresh halaman dashboard | Session tetap aktif |
| 12 | Logout | Kembali ke halaman login |
| 13 | Mengakses halaman admin dengan akun user | Ditolak dengan 403 |
| 14 | Mengakses halaman admin dengan akun admin | Berhasil |

## 11. Kendala dan Solusi

### 1. Tabel Users Belum Tersedia

**Kendala:** Saat menjalankan fitur autentikasi, sistem tidak dapat menemukan tabel `users`.

**Solusi:** Membuat tabel `users` melalui phpMyAdmin dengan kolom id, nama, email, password_hash, dan role.

### 2. Role Pengguna Masih User

**Kendala:** Akun yang digunakan belum memiliki hak akses admin sehingga halaman admin tidak dapat dibuka.

**Solusi:** Mengubah role akun pengujian melalui phpMyAdmin menjadi `admin` untuk melakukan pengujian hak akses.

### 3. Peringatan Saat Sidebar Dibuka Tanpa Login

**Kendala:** Sidebar mencoba membaca informasi role ketika belum ada pengguna yang login.

**Solusi:** Memeriksa status login terlebih dahulu menggunakan `Auth::check()` sebelum mengambil data pengguna dan menampilkan menu berdasarkan role.

### 4. Akses Halaman Tanpa Login

**Kendala:** Halaman tertentu harus dibatasi agar tidak dapat dibuka langsung melalui URL oleh pengguna yang belum login.

**Solusi:** Menambahkan pemeriksaan `Auth::requireLogin()` pada route yang dilindungi.

## 12. Kesimpulan

Melalui Praktikum 10, aplikasi berhasil dikembangkan menggunakan konsep OOP, class library, modularisasi, koneksi database, CRUD, dan sistem routing.

Selanjutnya, melalui Praktikum 11, aplikasi dikembangkan dengan fitur autentikasi dan manajemen session. Pengguna dapat melakukan registrasi, login, logout, melihat dashboard dan profil, serta memperoleh hak akses sesuai role masing-masing.

Penggabungan kedua praktikum menghasilkan aplikasi PHP yang lebih terstruktur, memiliki pengelolaan data, serta menerapkan pembatasan akses dan keamanan akun pengguna.

## 13. Cara Menjalankan Project

1. Pastikan XAMPP sudah terpasang.
2. Aktifkan Apache dan MySQL.
3. Letakkan folder `Lab10_php_oop` di dalam direktori `htdocs`.
4. Buka phpMyAdmin.
5. Buat atau gunakan database `latihan1`.
6. Pastikan tabel-tabel yang dibutuhkan sudah tersedia, termasuk tabel `users`.
7. Sesuaikan konfigurasi database pada `config.php`.
8. Buka browser dan akses:

`http://localhost/lab10_php_oop/`

9. Lakukan registrasi jika belum memiliki akun.
10. Login untuk menggunakan fitur aplikasi.

## 14. dokumentasi

![strukturfolder1](image.png)

![databaselatihan01](image-1.png)

![paswordhash](image-2.png)

![register](image-3.png)

![login](image-4.png)

![dashboard](image-5.png)

![profil](image-6.png)

![halamanadmin](image-7.png)

![roleadmin](image-8.png)

![masihdilogin](image-9.png)

praktikum 11

![alt text](assets/ss11/image.png)

![alt text](assets/ss11/image-1.png)

![alt text](assets/ss11/image-2.png)

![alt text](assets/ss11/image-3.png)

![alt text](assets/ss11/image-4.png)

![alt text](assets/ss11/image-5.png)

![alt text](assets/ss11/image-6.png)

![alt text](assets/ss11/image-7.png)

![alt text](assets/ss11/image-8.png)

![alt text](assets/ss11/image-9.png)

## 15. Implementasi Praktikum 12 — Integrasi API REST, JSON, Fetch, dan AJAX

### A. Tujuan Praktikum

Praktikum 12 mengembangkan project Praktikum 10 dan 11 dengan menambahkan API berbasis PHP yang mengirim dan menerima data dalam format JSON. API diintegrasikan ke halaman aplikasi menggunakan JavaScript Fetch API sehingga data artikel dapat ditampilkan dan ditambahkan tanpa memuat ulang halaman.

### B. Struktur File Tambahan

File dan folder yang ditambahkan untuk Praktikum 12:

```text
Lab10_php_oop/
│
├── api/
│   └── artikel.php
│
├── assets/
│   └── js/
│       └── artikel-api.js
│
└── module/
    └── artikel/
        └── api-demo.php
```

Keterangan:
- `api/artikel.php`: endpoint API untuk mengambil, menambahkan, memperbarui, dan menghapus artikel.
- `assets/js/artikel-api.js`: JavaScript yang menggunakan Fetch API untuk berkomunikasi dengan endpoint.
- `module/artikel/api-demo.php`: halaman untuk menampilkan daftar artikel dari API dan menyediakan form penambahan artikel.

### C. Endpoint API

Endpoint utama yang digunakan:

`http://localhost/lab10_php_oop/api/artikel.php`

Endpoint tersebut mendukung beberapa HTTP method:

| Method | Fungsi | Format Data |
|---|---|---|
| GET | Mengambil daftar artikel | Response JSON |
| POST | Menambahkan artikel | Request body JSON |
| PUT | Memperbarui artikel berdasarkan ID | Request body JSON dan parameter `id` |
| DELETE | Menghapus artikel berdasarkan ID | Parameter `id` |
| PATCH | Tidak didukung dalam implementasi ini | Menghasilkan status 405 |

Untuk operasi PUT dan DELETE, ID artikel dikirim melalui query string, misalnya:

`/lab10_php_oop/api/artikel.php?id=1`

### D. Integrasi Fetch API

File `assets/js/artikel-api.js` menggunakan `fetch()` untuk mengirim request ke endpoint API dan membaca response JSON.

Pada proses GET, JavaScript:
1. Menampilkan pesan loading.
2. Mengirim request GET ke endpoint.
3. Memeriksa status response.
4. Membaca data menggunakan `response.json()`.
5. Menampilkan daftar artikel ke halaman.
6. Menampilkan pesan jika data kosong atau terjadi kesalahan.

Pada proses POST, JavaScript:
1. Mengambil nilai dari form artikel.
2. Menghentikan submit form biasa menggunakan `event.preventDefault()`.
3. Mengirim data sebagai JSON menggunakan `JSON.stringify()`.
4. Membaca response dari API.
5. Menampilkan pesan hasil proses.
6. Mengosongkan form dan memuat ulang daftar artikel melalui Fetch tanpa me-refresh halaman.

### E. Validasi dan Keamanan API

Endpoint API menerapkan beberapa pemeriksaan, yaitu:
- Memeriksa session login untuk operasi penulisan data.
- Memvalidasi field yang wajib diisi.
- Memeriksa nilai kategori dan status artikel.
- Memeriksa ID serta keberadaan artikel sebelum proses pembaruan atau penghapusan.
- Menggunakan method database yang tersedia pada class `Database`.
- Mengembalikan response dalam format JSON dengan HTTP status yang sesuai.
- Tidak mengizinkan method yang tidak didukung.

Catatan: Praktikum ini menggunakan autentikasi berbasis session. Perlindungan CSRF untuk endpoint yang menggunakan cookie session tetap perlu dipertimbangkan apabila aplikasi dikembangkan lebih lanjut atau digunakan pada lingkungan publik.

### F. Daftar Pengujian API

| No. | Pengujian | Hasil yang Diharapkan | Hasil Pengujian |
|---|---|---|---|
| 1 | GET daftar artikel | HTTP 200 dan data JSON | Berhasil |
| 2 | POST artikel valid | HTTP 201 dan artikel tersimpan | Berhasil |
| 3 | POST dengan field wajib kosong | HTTP 400 dan pesan validasi | Berhasil |
| 4 | POST tanpa login | HTTP 401 | Berhasil |
| 5 | PUT artikel dengan ID yang valid | HTTP 200 dan data diperbarui | Berhasil |
| 6 | DELETE artikel dengan ID yang valid | HTTP 200 dan data dihapus | Berhasil |
| 7 | PATCH sebagai method yang tidak didukung | HTTP 405 | Berhasil |
| 8 | Menampilkan teks yang berisi tag HTML/script | Ditampilkan sebagai teks, tidak dieksekusi | Berhasil |

Pengujian HTML dilakukan dengan memasukkan teks `<script>alert('Test')</script>` sebagai judul artikel. Hasilnya, tag tersebut tampil sebagai teks biasa pada halaman dan tidak menjalankan pop-up JavaScript.

### G. Cara Mengakses Halaman Demo API

Setelah Apache dan MySQL aktif serta project dapat dijalankan, buka:

`http://localhost/lab10_php_oop/artikel/api-demo`

Halaman tersebut menampilkan daftar artikel yang diambil melalui request GET dan form untuk menambahkan artikel melalui request POST.

Endpoint API dapat diuji secara terpisah melalui browser atau alat pengujian HTTP. Untuk memeriksa request, response, dan status HTTP dari Fetch, gunakan Developer Tools browser pada tab Network.

### H. Kesimpulan Praktikum 12

Pada Praktikum 12, project Praktikum 10 dan 11 berhasil dikembangkan dengan menambahkan endpoint API untuk pengelolaan artikel menggunakan format JSON. Fetch API digunakan untuk mengambil dan menambahkan data dari halaman demo tanpa perlu melakukan pemuatan ulang halaman secara manual.

Pengujian menunjukkan bahwa proses GET, POST, PUT, dan DELETE berjalan sesuai fungsinya. Validasi input, pemeriksaan session, dan penggunaan HTTP status code juga diterapkan untuk membantu menjaga keandalan API. Pengujian teks HTML menunjukkan bahwa karakter script ditampilkan sebagai teks dan tidak dieksekusi.

### I. Dokumentasi Praktikum 12

Tambahkan screenshot hasil pengerjaan Praktikum 12 pada bagian ini, misalnya:
1. ![tampilan](image.png)
2. Response JSON dari endpoint GET.
![json](image-1.png)
3. Tab Network saat request GET dan POST.
![getpost](image-2.png)
4. Bukti artikel berhasil ditambahkan dan tersimpan di database.
![berhasil](image-3.png)
![payload](image-4.png)
![phpadmin](image-5.png)
5. Pengujian input kosong dengan status 400.
![400](image-6.png)
6. Pengujian tanpa login dengan status 401.
![401](image-7.png)
7. Pengujian PUT, POST dan DELETE.
![put](image-9.png)
![delete](image-10.png)
![post](image-12.png)
8. Pengujian method PATCH dengan status 405.
![405](image-8.png)
9. Pengujian teks HTML/script yang tidak dieksekusi.
![script](image-13.png)
10. Pengujian tanpa login
![tanpalogin](image-11.png)