# Praktikum PHP Object Oriented Programming (OOP)

## 1. Deskripsi Praktikum

Praktikum ini membahas penerapan konsep Object Oriented Programming (OOP) menggunakan bahasa pemrograman PHP. OOP merupakan paradigma pemrograman yang menggunakan class dan object untuk menyusun kode agar lebih terstruktur, mudah dikelola, dan dapat digunakan kembali.

Pada praktikum ini dikembangkan aplikasi web berbasis PHP dan MySQL dengan beberapa modul pengelolaan data, yaitu Artikel, Produk, Kategori, dan Barang.

Aplikasi menerapkan konsep OOP melalui penggunaan class, object, property, method, constructor, serta modularisasi program. Selain itu, aplikasi juga menggunakan operasi CRUD (Create, Read, Update, Delete) untuk mengelola data pada database.

## 2. Tujuan Praktikum

1. Memahami konsep dasar Object Oriented Programming pada PHP.
2. Memahami penggunaan class, object, property, dan method.
3. Memahami penggunaan constructor dalam PHP.
4. Menerapkan modularisasi pada aplikasi PHP.
5. Menghubungkan aplikasi PHP dengan database MySQL.
6. Mengimplementasikan operasi CRUD menggunakan konsep OOP.
7. Memahami penggunaan prepared statements untuk mencegah SQL Injection.
8. Mengembangkan aplikasi web yang lebih terstruktur dan mudah dipelihara.

## 3. Teknologi dan Perangkat Lunak

| No. | Teknologi / Software | Keterangan |
|---|---|---|
| 1 | PHP | Bahasa pemrograman server-side |
| 2 | MySQL | Sistem manajemen database |
| 3 | XAMPP | Menyediakan Apache dan MySQL |
| 4 | Apache | Web server untuk menjalankan PHP |
| 5 | Visual Studio Code | Editor kode program |
| 6 | HTML | Membuat struktur halaman web |
| 7 | CSS | Mengatur tampilan halaman web |
| 8 | phpMyAdmin | Mengelola database MySQL |

## 4. Struktur Folder dan File

Berikut struktur utama folder aplikasi:

```text
lab10_php_oop/
│
├── class/
│   ├── Form.php
│   └── Database.php
│   └── Produk.php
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
│   └── barang/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       ├── hapus.php
│       └── gambar/
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── assets/
│
├── config.php
├── index.php
├── .htaccess
└── README.md
```

Keterangan:

- **class/**: Menyimpan class yang digunakan dalam aplikasi, yaitu Form dan Database.
- **module/**: Menyimpan file untuk setiap modul aplikasi.
- **template/**: Menyimpan bagian tampilan yang digunakan bersama, seperti header, sidebar, dan footer.
- **assets/**: Menyimpan file pendukung tampilan aplikasi.
- **config.php**: Menyimpan konfigurasi koneksi database.
- **index.php**: Berfungsi sebagai halaman utama sekaligus router aplikasi.
- **.htaccess**: Mengatur URL agar dapat menggunakan sistem routing.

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

Keterangan:
- `host`: Alamat server database.
- `username`: Username database MySQL.
- `password`: Password database.
- `db_name`: Nama database yang digunakan.

Database dikelola menggunakan phpMyAdmin melalui XAMPP.

Tabel yang digunakan dalam pengembangan aplikasi meliputi tabel `data_barang`, `artikel`, dan `kategori`, serta tabel pendukung sesuai kebutuhan modul Produk.

## 6. Penerapan Konsep Object Oriented Programming

### A. Class

Class merupakan cetak biru atau rancangan untuk membuat object. Pada aplikasi ini terdapat class `Form` dan `Database`.

Contoh:

```php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
}
```

Class Form digunakan untuk mengelola pembuatan form secara dinamis.

### B. Object

Object merupakan hasil instansiasi dari sebuah class.

Contoh:

```php
$form = new Form("simpan.php", "Simpan Data");
```

Kode tersebut membuat object `$form` dari class `Form`.

### C. Property

Property merupakan variabel yang berada di dalam class dan digunakan untuk menyimpan data atau nilai.

Contoh:

```php
private $fields = [];
private $action;
private $submit;
```

### D. Method

Method merupakan fungsi yang berada di dalam class dan digunakan untuk menjalankan suatu proses.

Contoh:

```php
public function addField($name, $label, $type = "text", $options = [])
{
    // Menambahkan field pada form
}
```

### E. Constructor

Constructor merupakan method khusus yang otomatis dijalankan ketika object dibuat.

Contoh:

```php
public function __construct($action = "", $submit = "Submit Form")
{
    $this->action = $action;
    $this->submit = $submit;
}
```

Constructor digunakan untuk memberikan nilai awal pada object.

### F. Encapsulation

Encapsulation merupakan konsep untuk membatasi akses langsung terhadap property atau data di dalam class.

Contohnya penggunaan `private` pada property class Form dan penggunaan method `public` untuk mengakses fungsinya.

### G. Modularisasi

Modularisasi dilakukan dengan memisahkan kode program ke dalam beberapa file berdasarkan fungsi masing-masing.

Contohnya:

```php
require_once __DIR__ . '/../../class/Database.php';
```

Kode tersebut digunakan untuk memanggil class Database agar dapat digunakan pada file modul.

## 7. Implementasi Class Form.php

File `Form.php` digunakan untuk membuat form secara dinamis sehingga pembuatan elemen input tidak perlu ditulis berulang kali.

Class Form memiliki beberapa fungsi, antara lain:

- `__construct()` untuk mengatur action dan tombol submit.
- `addField()` untuk menambahkan elemen form.
- `displayForm()` untuk menampilkan form.
- Mendukung beberapa jenis input seperti text, hidden, dan file.
- Mendukung pengaturan enctype untuk proses upload file.

Dengan adanya class Form, pembuatan form pada aplikasi menjadi lebih terstruktur dan dapat digunakan kembali.

## 8. Implementasi Class Database.php

File `Database.php` digunakan untuk mengelola koneksi dan operasi database.

Class Database memiliki beberapa fungsi, antara lain:

- Menghubungkan aplikasi dengan database MySQL.
- Menjalankan query database.
- Menambahkan data.
- Menampilkan data.
- Mengubah data.
- Menghapus data.
- Mengambil data berdasarkan ID.

Contoh method:

```php
public function getAllKategori()
{
    $result = $this->conn->query(
        "SELECT * FROM kategori ORDER BY id DESC"
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}
```

Method tersebut digunakan untuk mengambil seluruh data kategori dari database.

## 9. Implementasi CRUD

CRUD merupakan singkatan dari Create, Read, Update, dan Delete. CRUD digunakan untuk melakukan pengelolaan data pada aplikasi.

### A. Create (Tambah Data)

Create digunakan untuk menambahkan data baru ke dalam database.

Contoh:

```php
public function insertKategori($nama, $deskripsi)
{
    $stmt = $this->conn->prepare(
        "INSERT INTO kategori (nama, deskripsi) VALUES (?, ?)"
    );

    $stmt->bind_param("ss", $nama, $deskripsi);

    return $stmt->execute();
}
```

### B. Read (Menampilkan Data)

Read digunakan untuk mengambil dan menampilkan data dari database.

Contoh:

```php
public function getAllKategori()
{
    $result = $this->conn->query(
        "SELECT * FROM kategori ORDER BY id DESC"
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}
```

### C. Update (Mengubah Data)

Update digunakan untuk memperbarui data yang sudah tersimpan.

Contoh:

```php
public function updateKategori($id, $nama, $deskripsi)
{
    $stmt = $this->conn->prepare(
        "UPDATE kategori SET nama = ?, deskripsi = ? WHERE id = ?"
    );

    $stmt->bind_param("ssi", $nama, $deskripsi, $id);

    return $stmt->execute();
}
```

### D. Delete (Menghapus Data)

Delete digunakan untuk menghapus data berdasarkan ID.

Contoh:

```php
public function deleteKategori($id)
{
    $stmt = $this->conn->prepare(
        "DELETE FROM kategori WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    return $stmt->execute();
}
```

## 10. Implementasi SQL Injection dan Pencegahannya

### A. Pengertian SQL Injection

SQL Injection merupakan salah satu jenis serangan keamanan pada aplikasi yang memanfaatkan input pengguna untuk memanipulasi perintah SQL.

Serangan ini dapat terjadi apabila input pengguna langsung digabungkan ke dalam query SQL tanpa pengamanan yang tepat.

### B. Risiko SQL Injection

Beberapa risiko SQL Injection antara lain:

1. Data pada database dapat diakses tanpa izin.
2. Data dapat diubah atau dihapus oleh pihak yang tidak berwenang.
3. Informasi penting dapat dicuri.
4. Keamanan dan integritas database dapat terganggu.

### C. Pencegahan SQL Injection

Salah satu cara untuk mencegah SQL Injection adalah menggunakan Prepared Statements.

Prepared Statements memisahkan perintah SQL dengan nilai input pengguna. Pada PHP MySQLi, prepared statements dapat menggunakan method:

- `prepare()` untuk menyiapkan perintah SQL.
- `bind_param()` untuk mengikat nilai input ke parameter query.
- `execute()` untuk menjalankan query.

### D. Contoh Penerapan

Contoh penggunaan prepared statements pada proses penambahan data:

```php
$stmt = $this->conn->prepare(
    "INSERT INTO kategori (nama, deskripsi) VALUES (?, ?)"
);

$stmt->bind_param("ss", $nama, $deskripsi);

return $stmt->execute();
```

Contoh penggunaan prepared statements pada proses penghapusan data:

```php
$stmt = $this->conn->prepare(
    "DELETE FROM kategori WHERE id = ?"
);

$stmt->bind_param("i", $id);

return $stmt->execute();
```

Keterangan:
- Tanda `?` digunakan sebagai placeholder.
- `s` menunjukkan tipe data string.
- `i` menunjukkan tipe data integer.
- `bind_param()` menghubungkan variabel dengan placeholder.

Dengan menerapkan prepared statements, input pengguna tidak langsung diperlakukan sebagai bagian dari perintah SQL sehingga risiko SQL Injection dapat dikurangi.

## 11. Implementasi Routing

Routing digunakan untuk mengatur halaman yang akan ditampilkan berdasarkan URL yang diakses pengguna.

Pada aplikasi ini, proses routing dilakukan melalui file `index.php`.

Contoh:

```php
$routes = [
    'artikel' => ['index', 'tambah', 'ubah', 'hapus'],
    'produk' => ['index', 'tambah', 'ubah', 'hapus'],
    'kategori' => ['index', 'tambah', 'ubah', 'hapus'],
    'barang' => ['index', 'tambah', 'ubah', 'hapus']
];
```

Daftar route tersebut digunakan untuk membatasi halaman yang dapat diakses melalui aplikasi.

File `.htaccess` membantu mengarahkan URL ke file utama aplikasi.

## 12. Fitur Aplikasi

Aplikasi memiliki beberapa modul utama:

### A. Modul Artikel

Digunakan untuk mengelola data artikel, seperti:
- Menampilkan daftar artikel.
- Menambahkan artikel.
- Mengubah artikel.
- Menghapus artikel.

### B. Modul Produk

Digunakan untuk mengelola data produk melalui operasi CRUD.

### C. Modul Kategori

Digunakan untuk mengelola kategori, meliputi:
- Menampilkan daftar kategori.
- Menambahkan nama kategori dan deskripsi.
- Mengubah data kategori.
- Menghapus kategori.

### D. Modul Barang

Digunakan untuk mengelola data barang, meliputi:
- Menampilkan data barang.
- Menambahkan barang.
- Mengubah data barang.
- Menghapus barang.
- Mengunggah dan menampilkan gambar barang.

## 13. Cara Menjalankan Aplikasi

Berikut langkah-langkah menjalankan aplikasi:

1. Pastikan XAMPP sudah terinstal pada komputer.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Letakkan folder `lab10_php_oop` di dalam direktori `htdocs`.
4. Buka phpMyAdmin melalui browser.
5. Buat atau siapkan database dengan nama `latihan1`.
6. Pastikan tabel-tabel yang dibutuhkan aplikasi sudah tersedia.
7. Sesuaikan konfigurasi database pada file `config.php`.
8. Buka browser.
9. Akses alamat berikut:

```text
http://localhost/lab10_php_oop/
```

10. Aplikasi siap digunakan.

## 14. Pengujian Aplikasi

Pengujian dilakukan untuk memastikan setiap fitur aplikasi dapat berjalan dengan baik.

| No. | Pengujian | Hasil yang Diharapkan |
|---|---|---|
| 1 | Membuka halaman utama | ![alt text](image.png) |
| 2 | Membuka modul Artikel | ![alt text](image-1.png) |
| 3 | Menambahkan artikel | ![alt text](image-2.png) |
| 4 | Mengubah artikel | ![alt text](image-3.png) |
| 5 | Menghapus artikel | ![alt text](image-4.png) |
| 6 | Membuka modul Produk | ![alt text](image-5.png) |
| 7 | Membuka modul Kategori | ![alt text](image-6.png) |
| 8 | Menambahkan kategori | ![alt text](image-7.png) |
| 9 | Mengubah kategori | ![alt text](image-8.png) |
| 10 | Menghapus kategori | ![alt text](image-9.png) |
| 11 | Membuka modul Barang | ![alt text](image-10.png) |
| 12 | Menambahkan barang | ![alt text](image-11.png) |
| 13 | Mengubah barang | ![alt text](image-12.png) |
| 14 | Menghapus barang | ![alt text](image-13.png) |
| 15 | Halaman Error | ![alt text](image-14.png) |

## 15. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, dapat disimpulkan bahwa konsep Object Oriented Programming dapat diterapkan dalam pengembangan aplikasi web menggunakan PHP.

Penggunaan class dan object membantu membuat kode program menjadi lebih terstruktur dan dapat digunakan kembali. Class Form mempermudah pembuatan form secara dinamis, sedangkan class Database membantu mengelola koneksi serta operasi terhadap database MySQL.

Penerapan CRUD memungkinkan pengguna melakukan pengelolaan data secara lengkap. Selain itu, penggunaan prepared statements menjadi salah satu langkah penting untuk meningkatkan keamanan aplikasi dari risiko SQL Injection.

Melalui praktikum ini, pemahaman mengenai konsep OOP, modularisasi, pengelolaan database, routing, dan keamanan aplikasi web menjadi lebih baik.

---

**Nama:** Siti Azka Ikrima
**Program Studi:** Teknik Informatika  
**Mata Kuliah:** Pemrograman Web  
**Praktikum:** Lab10Web PHP Object Oriented Programming (OOP)