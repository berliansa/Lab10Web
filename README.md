# Laporan Praktikum 10: PHP OOP dan Framework Modular
Repositori ini dibuat untuk memenuhi tugas mata kuliah Pemrograman Web - Praktikum 10 (*Lab10Web*) yang berfokus pada implementasi konsep *Object-Oriented Programming (OOP)* pada PHP, pembuatan class library (Form dan Database), penerapan keamanan prepared statement, serta pembangunan kerangka aplikasi web modular dengan front controller, routing whitelist, dan URL rewrite menggunakan .htaccess.

## Identitas Mahasiswa
* *Nama*: Berliansa
* *NIM*: 312510324
* *Mata Kuliah*: Pemrograman Web

---

## Teknologi dan Perangkat yang Digunakan
* *Perangkat Keras & Lunak*: Laptop/PC, Web Browser, Visual Studio Code, PHP, MySQL/MariaDB (phpMyAdmin), dan Server Lokal (XAMPP/Apache dengan mod_rewrite aktif).

---

## Instalasi dan Cara Menjalankan Project
1. *Menyalakan Layanan Server Lokal: Buka aplikasi XAMPP Control Panel, lalu nyalakan layanan **Apache* dan *MySQL*.
2. *Menyimpan File Proyek: Salin seluruh folder proyek lab10_php_oop ke dalam direktori *docroot web server (C:/xampp/htdocs/lab10_php_oop).
3. *Konfigurasi Database*:
   * Buka browser dan akses phpMyAdmin melalui http://localhost/phpmyadmin/.
   * Buat database yang diperlukan (latihan_oop dan latihan1) beserta tabel-tabelnya (users, data_barang, artikel, dan kategori).
   * Sesuaikan pengaturan koneksi host, username, password, dan nama database pada file config.php.
4. *Menjalankan Aplikasi*: Buka browser dan akses halaman utama aplikasi melalui http://localhost/lab10_php_oop/.

---

## Konfigurasi Database
Pengaturan koneksi database dipisahkan dari class Database dan disimpan terpusat di dalam file config.php:
php
<?php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan1" // Disesuaikan dengan database latihan_oop / latihan1
];
?>

* *Database & Tabel Utama*:
  * latihan_oop: Tabel users (id, nama, email) untuk pengujian dasar class Database dan integrasi form.
  * latihan1: Tabel data_barang, artikel, dan kategori untuk implementasi aplikasi CRUD modular dan latihan pengayaan.

---

## Daftar Route Aplikasi
Aplikasi menggunakan index.php sebagai front controller dengan sistem whitelist route yang dipetakan dari URL bersih (berkat .htaccess):

| Route URL | File Tujuan | Keterangan |
| :--- | :--- | :--- |
| /lab10_php_oop/artikel/index | module/artikel/index.php | Menampilkan daftar artikel |
| /lab10_php_oop/artikel/tambah | module/artikel/tambah.php | Form tambah data artikel |
| /lab10_php_oop/artikel/ubah | module/artikel/ubah.php | Form ubah data artikel |
| /lab10_php_oop/kategori/index | module/kategori/index.php | Menampilkan daftar kategori |
| /lab10_php_oop/kategori/tambah | module/kategori/tambah.php | Form tambah data kategori |
| /lab10_php_oop/kategori/ubah | module/kategori/ubah.php | Form ubah data kategori |
| /lab10_php_oop/user/list | module/user/list.php | Menampilkan daftar data barang / user |
| /lab10_php_oop/user/add | module/user/add.php | Form tambah data baru |
| /lab10_php_oop/user/edit | module/user/edit.php | Form ubah data |
| /lab10_php_oop/user/delete | module/user/delete.php | Proses hapus data |
| Route tidak terdaftar | Response HTTP 404 | Menampilkan pesan halaman tidak ditemukan (404) |

---

## Langkah-Langkah Praktikum dan Pengujian

### Tahap 1: Konsep Dasar OOP (Class dan Object)
Pada tahap ini dilakukan pengenalan pembuatan class, property, method, constructor (__construct()), serta penerapan visibility (private dan public).

#### 1. Praktik Class Mobil (mobil.php)
Membuat class Mobil dengan property private ($warna, $merk, $harga) serta method gantiWarna() dan tampilkanInfo(), kemudian menginstansiasi dua object ($mobilA dan $mobilB) yang bersifat independen.

![Class Mobil](screenshots/01_Class_Mobil.png)

#### 2. Latihan 1 — Class Mahasiswa (mahasiswa.php)
Membuat class Mahasiswa dengan property nim, nama, dan programStudi, dilengkapi constructor, method tampilkanData(), dan ubahProgramStudi(), lalu mengujinya dengan tiga object mahasiswa berbeda.

![Class Mahasiswa](screenshots/02_Class_Mahasiswa.png)

---

### Tahap 2: Class Library Form Dinamis dan Database
Membangun class library di dalam folder class/ agar kode dapat digunakan kembali (reusable) di berbagai halaman aplikasi.

#### 3. Membuat Class Library Form (class/Form.php)
Membuat class Form untuk menghasilkan elemen form secara dinamis (text, textarea, select, radio, checkbox, password, dan date) lengkap dengan HTML escaping (htmlspecialchars).

![Kode Class Form](screenshots/03_Class_Form.png)

#### 4. Menggunakan Class Form (form_input.php)
Menginstansiasi object dari Form.php untuk membangun formulir input data mahasiswa yang mencakup berbagai tipe input.

![Penggunaan Class Form](screenshots/04_Penggunaan_Form.png)

#### 5. Latihan 2 — Pengembangan Form dan Pengujian POST (proses_form.php)
Menambahkan tipe input date untuk tanggal lahir, atribut required, nilai default, serta membuat halaman pemroses data POST yang menampilkan kembali hasil kiriman input (termasuk nilai array dari checkbox).

* Tampilan Form Pengembangan dengan Tanggal Lahir & Validasi Required:
  ![Latihan 2 Form](screenshots/05_Latihan_2_Form.png)

* Hasil Data Kiriman POST di Browser:
  ![Hasil POST](screenshots/06_Hasil_POST.png)

#### 6. Membuat Class Database & Uji Koneksi (config.php, class/Database.php, test_database.php)
Membuat class Database berbasis MySQLi yang membaca konfigurasi dari config.php serta menggunakan prepared statement (prepare dan bind_param) untuk mencegah SQL Injection.

* Pengujian Koneksi Database Berhasil:
  ![Koneksi Database](screenshots/07_Koneksi_Database.png)

* Latihan 3 — Pengujian Operasi CRUD Class Database (test_crud_database.php):
  ![Latihan 3 Database](screenshots/08_Latihan_3_Database.png)

#### 7. Integrasi Class Form dan Database (tambah_user.php)
Menggabungkan class Form sebagai pembuat antarmuka input dan class Database untuk menyimpan data pengguna baru ke dalam tabel database.

![Integrasi Form dan Database](screenshots/09_Integrasi_Form_Database.png)

---

### Tahap 3: Kerangka Aplikasi Modular dan Routing
Menyusun arsitektur aplikasi menjadi terstruktur dengan memisahkan komponen tampilan (template/), fitur (module/), pustaka (class/), dan pengatur rute (index.php serta .htaccess).

#### 8. Struktur Direktori, Template, dan Pengujian Routing 404
Membuat layout bersama (header.php, sidebar.php, footer.php) serta mengatur URL rewrite pada .htaccess dan whitelist route pada index.php.

* Susunan Direktori Proyek di VS Code:
  ![Struktur Direktori](screenshots/10_Struktur_Direktori.png)

* Tampilan Layout Template (Header, Sidebar, Konten, Footer):
  ![Tampilan Template](screenshots/11_Template.png)

* Pengujian Route Tidak Valid (Halaman 404):
  ![Routing 404](screenshots/12_Routing_404.png)

---

### Tahap 4: Integrasi Aplikasi CRUD Modular
Mengintegrasikan aplikasi pengelolaan data barang dari praktikum sebelumnya ke dalam kerangka OOP modular menggunakan class Form dan Database.

#### 9. Pengujian Operasi CRUD (Read, Create, Update, Delete)
* *Read — Menampilkan Data Barang*:
  ![Tampilan Data Barang](screenshots/13_Tampilan_Data_Barang.png)

* *Create — Menambah Data Barang*:
  ![Tambah Data Barang](screenshots/14_Tambah_Data_Barang.png)

* *Update — Mengubah Data Barang*:
  ![Ubah Data Barang](screenshots/15_Ubah_Data_Barang.png)

* *Delete — Menghapus Data Barang*:
  ![Hapus Data Barang](screenshots/16_Hapus_Data_Barang.png)

---

### Tahap 5: Latihan Pengayaan (A, B, C, dan D)
Memperluas fungsionalitas aplikasi melalui empat studi kasus pengayaan pada modul.

#### 10. Pengayaan A — Pengembangan Class Produk (class/Produk.php & test_produk.php)
Membuat class Produk dengan property kode, nama, harga, dan stok beserta method ubahHarga(), tambahStok(), dan tampilkanInfo().

![Pengayaan A Class Produk](screenshots/17_Pengayaan_A_Class_Produk.png)

#### 11. Pengayaan B — Form Dinamis Artikel (module/artikel/form_dinamis.php)
Membangun form artikel dinamis (judul, kategori, status, tag, isi) dengan validasi server-side dan mempertahankan nilai input saat terjadi kesalahan.

![Pengayaan B Form Artikel](screenshots/18_Pengayaan_B_Form_Artikel.png)

#### 12. Pengayaan C — Operasi Database Artikel (test_artikel_database.php)
Menguji operasi pembacaan, penambahan, pembaruan, dan penghapusan data artikel menggunakan prepared statement termasuk pengujian karakter khusus dan tanda kutip.

![Pengayaan C Database Artikel](screenshots/19_Pengayaan_C_Database_Artikel.png)

#### 13. Pengayaan D — Penambahan Modul Kategori & Routing (module/kategori/)
Menambahkan modul kategori (index.php, tambah.php, ubah.php), mendaftarkannya ke menu sidebar serta whitelist route di index.php, dan menguji penanganan rute tidak valid (404).

* Halaman Modul Kategori dan Hasil Tambah/Ubah Data:
  ![Pengayaan D Modul Kategori](screenshots/20_Pengayaan_D_Modul_Kategori.png)

* Pengujian Routing 404 Setelah Penambahan Modul Kategori:
  ![Pengujian Routing 404](screenshots/21_Pengujian_Routing_404.png)

---

## Struktur Direktori Proyek

* lab10_php_oop/
  * class/
    * Database.php
    * Form.php
    * Produk.php
  * module/
    * artikel/
      * form_dinamis.php
      * index.php
      * tambah.php
      * ubah.php
    * kategori/
      * index.php
      * tambah.php
      * ubah.php
    * user/
      * add.php
      * delete.php
      * edit.php
      * list.php
  * screenshots/
    * 01_Class_Mobil.png
    * 02_Class_Mahasiswa.png
    * 03_Class_Form.png
    * 04_Penggunaan_Form.png
    * 05_Latihan_2_Form.png
    * 06_Hasil_POST.png
    * 07_Koneksi_Database.png
    * 08_Latihan_3_Database.png
    * 09_Integrasi_Form_Database.png
    * 10_Struktur_Direktori.png
    * 11_Template.png
    * 12_Routing_404.png
    * 13_Tampilan_Data_Barang.png
    * 14_Tambah_Data_Barang.png
    * 15_Ubah_Data_Barang.png
    * 16_Hapus_Data_Barang.png
    * 17_Pengayaan_A_Class_Produk.png
    * 18_Pengayaan_B_Form_Artikel.png
    * 19_Pengayaan_C_Database_Artikel.png
    * 20_Pengayaan_D_Modul_Kategori.png
    * 21_Pengujian_Routing_404.png
  * template/
    * footer.php
    * header.php
    * sidebar.php
  * .htaccess
  * config.php
  * form_input.php
  * index.php
  * mahasiswa.php
  * mobil.php
  * proses_form.php
  * README.md
  * tambah_user.php
  * test_artikel_database.php
  * test_crud_database.php
  * test_database.php
  * test_produk.php

---

## Kendala dan Solusi

| Kendala | Solusi |
| :--- | :--- |
| Koneksi database sempat mengalami kendala saat pengujian awal. | Memeriksa ulang konfigurasi kredensial dan nama database pada config.php serta memastikan layanan MySQL aktif di XAMPP. |
| Data barang tidak berubah setelah proses edit dilakukan. | Memeriksa kembali method pembaruan data pada class Database dan memastikan parameter POST serta id terkirim dengan benar. |
| Proses hapus data mengalami error. | Memperbaiki alur penghapusan agar memanggil method dari object Database yang sudah diinstansiasi secara konsisten. |
| Beberapa route tidak dapat diakses dengan benar saat pengujian URL. | Memeriksa konfigurasi .htaccess, menyesuaikan RewriteBase /lab10_php_oop/, dan memastikan seluruh route terdaftar pada whitelist di index.php. |

---

## Jawaban Pertanyaan Pemahaman

1. *Apa perbedaan class dan object?*
   Class adalah cetakan atau cetak biru (blueprint) yang mendefinisikan property dan method, sedangkan object adalah hasil instansiasi (wujud nyata) dari class tersebut. Contohnya, class Mobil dapat digunakan untuk membuat object $mobilA dan $mobilB dengan data berbeda.
2. *Apa fungsi constructor dan kapan __construct() dijalankan?*
   Constructor berfungsi untuk menginisialisasi nilai awal property atau menyiapkan kebutuhan awal object (seperti koneksi database). Method __construct() dijalankan secara otomatis pada saat object dibuat menggunakan kata kunci new.
3. *Apa perbedaan public, private, dan protected?*
   * public: Property atau method dapat diakses dari luar maupun dari dalam class.
   * private: Hanya dapat diakses dari dalam class yang mendeklarasikannya.
   * protected: Dapat diakses dari dalam class itu sendiri dan class turunannya (inheritance).
4. *Apa fungsi $this di dalam method class?*
   $this berfungsi sebagai referensi yang menunjuk ke object saat ini yang sedang memanggil method tersebut, digunakan untuk mengakses property atau method milik object yang bersangkutan.
5. *Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?*
   Karena file class library hanya berisi deklarasi atau definisi class dan method tanpa perintah instansiasi maupun output HTML. Untuk menggunakannya, file tersebut harus dimuat terlebih dahulu dengan require atau include, lalu dibuat object-nya.
6. *Jelaskan alur penggunaan class Form.*
   Memuat file class/Form.php menggunakan require_once, membuat object baru (new Form()), menambahkan kolom input menggunakan method addField(), lalu menampilkan keseluruhan form HTML ke browser menggunakan displayForm().
7. *Apa tanggung jawab class Database?*
   Mengelola koneksi ke server database MySQL dan menyediakan method terpusat untuk menjalankan operasi manipulasi data seperti membaca (SELECT), menambah (INSERT), mengubah (UPDATE), dan menghapus (DELETE) data.
8. *Mengapa konfigurasi koneksi dipisahkan dari class Database?*
   Agar pengaturan server (host, username, password, dan nama database) lebih terorganisasi dan mudah diubah sewaktu-waktu (misalnya saat berpindah dari komputer lokal ke server produksi) tanpa harus memodifikasi kode inti di dalam class Database.
9. *Apa perbedaan module dan template?*
   Module berisi logika dan tampilan konten spesifik untuk tiap fitur halaman aplikasi (seperti artikel, kategori, atau barang), sedangkan template berisi komponen kerangka antarmuka bersama yang digunakan berulang di seluruh halaman (seperti header, sidebar, dan footer).
10. *Apa fungsi index.php sebagai front controller?*
    Sebagai pintu gerbang utama yang menerima setiap permintaan (request) masuk, memuat class library, memvalidasi route tujuan, serta menggabungkan template dan module yang sesuai.
11. *Bagaimana .htaccess meneruskan URL ke index.php?*
    Dengan memanfaatkan modul mod_rewrite Apache (RewriteEngine On), aturan RewriteRule menangkap alamat URL yang tidak merujuk pada file atau direktori fisik yang ada, lalu meneruskannya secara internal ke index.php/$1 untuk diproses sebagai PATH_INFO.
12. *Mengapa router perlu whitelist route?*
    Untuk membatasi akses hanya pada daftar halaman/modul yang telah didaftarkan secara resmi dan mencegah celah keamanan seperti Local File Inclusion (pemanggilan file sistem sembarangan melalui manipulasi URL).
13. *Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?*
    SQL Injection adalah serangan dengan menyisipkan kode SQL berbahaya melalui input pengguna yang dapat memanipulasi atau merusak database. Prepared statement memisahkan struktur perintah SQL dari nilai input pengguna menggunakan placeholder (?), sehingga input selalu diperlakukan sebagai data murni dan bukan sebagai perintah SQL yang dieksekusi.
14. *Jelaskan alur request browser hingga konten modul ditampilkan.*
    Browser mengirimkan request URL -> Apache memproses aturan rewrite pada .htaccess -> index.php menerima request, memuat class library, dan mencocokkan segmen URL dengan whitelist route -> template (header.php & sidebar.php) dimuat -> file module tujuan dijalankan (menggunakan Form.php dan Database.php) -> template footer.php ditutup -> hasil akhir HTML dikirim kembali ke browser.

---

## Kesimpulan Praktikum
Melalui Praktikum 10 ini, saya memahami penerapan konsep Object-Oriented Programming (OOP) pada PHP mulai dari pembuatan class, object, constructor, hingga pengaturan visibility (public, private, protected). Pembuatan class library Form dan Database yang dilengkapi prepared statement terbukti membuat kode program lebih terstruktur, mudah digunakan kembali (reusable), dan lebih aman dari celah SQL Injection. Selain itu, penerapan arsitektur framework modular dengan index.php sebagai front controller, pemisahan template dan module, serta pengaturan routing berbasis .htaccess membuat pengelolaan aplikasi CRUD berskala lebih besar menjadi jauh lebih rapi dan terorganisasi.