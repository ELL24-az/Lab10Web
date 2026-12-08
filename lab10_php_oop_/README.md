# LAPORAN PRAKTIKUM 10

## Pemrograman Web – PHP OOP dan Modular

- **Nama:** Elisia Putri Sarmelinda
- **NIM:** 312510456
- **Kelas:** I252A
- **Mata Kuliah:** Pemrograman Web

### 2. Tujuan Praktikum

Praktikum ini bertujuan untuk memahami konsep Object Oriented Programming (OOP) menggunakan PHP, membuat dan menggunakan class, mengelola koneksi database, serta menerapkan struktur aplikasi modular dengan pemisahan module dan template.

### 3. Dasar Teori dan Hasil Praktikum

Pada praktikum ini dibuat aplikasi modular menggunakan PHP. Aplikasi menggunakan konsep OOP dengan beberapa class, seperti `Database` dan `Form`.

Class Database digunakan untuk mengelola koneksi dan operasi terhadap database, sedangkan class Form digunakan untuk membantu membuat dan menampilkan form.

Aplikasi juga menggunakan module untuk mengelola fitur dan template untuk mengatur tampilan halaman. Sistem routing digunakan agar setiap halaman dapat diakses melalui URL yang telah ditentukan.

### 4. Struktur Folder

```text
lab10_php_oop/
│
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── Auth.php            [Praktikum 11]
│
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── auth/               [Praktikum 11]
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/          [Praktikum 11]
│   │   ├── index.php
│   │   └── profil.php
│   └── admin/              [Praktikum 11]
│       └── kelola.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── config.php
├── database.sql
├── migrasi_praktikum11.sql [Praktikum 11]
├── index.php
└── .htaccess
```

### 5. Hasil Praktikum

Hasil praktikum berupa aplikasi modular PHP yang dapat menampilkan daftar pengguna dari database. Aplikasi juga menyediakan fitur untuk menambahkan, mengubah, dan menghapus data pengguna.

Penggunaan class membuat kode lebih terstruktur dan mudah digunakan kembali. Pemisahan module dan template juga membantu mempermudah pengelolaan aplikasi.

### 6. Jawaban Pertanyaan

**1. Jelaskan perbedaan class dan object dengan contoh.**

Class adalah cetakan atau rancangan untuk membuat sebuah object. Sedangkan object adalah hasil nyata yang dibuat dari class tersebut.

Contoh:

```php
class Mobil {
    public $warna = "Merah";
}

$mobilSaya = new Mobil();
```

`Mobil` merupakan class, sedangkan `$mobilSaya` merupakan object yang dibuat dari class tersebut.

**2. Apa fungsi constructor dan kapan `__construct()` dijalankan?**

Constructor berfungsi untuk menginisialisasi object atau memberikan nilai awal pada property. Method `__construct()` akan dijalankan secara otomatis ketika object dibuat menggunakan `new`.

**3. Jelaskan perbedaan public, private, dan protected.**

- `public`: dapat diakses dari dalam maupun luar class.
- `private`: hanya dapat diakses dari dalam class itu sendiri.
- `protected`: dapat diakses dari dalam class dan class turunannya.

Ketiganya digunakan untuk mengatur hak akses terhadap property dan method.

**4. Apa fungsi `$this` di dalam method class?**

`$this` digunakan untuk mengakses property atau method milik object yang sedang digunakan di dalam class.

Contohnya, `$this->nama` digunakan untuk mengambil nilai property `nama` dari object tersebut.

**5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**

Karena class library berfungsi sebagai tempat menyimpan kumpulan class, property, dan method yang dapat digunakan oleh file lain. Class tersebut tidak otomatis menampilkan halaman HTML karena tidak berisi instruksi untuk menghasilkan tampilan secara langsung.

**6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.**

Alur penggunaan class Form adalah:

1. Memanggil file class Form menggunakan `require` atau `include`.
2. Membuat object dari class Form menggunakan `new Form()`.
3. Menambahkan atau mengatur field form yang dibutuhkan.
4. Memanggil method `displayForm()` untuk menampilkan form.
5. Form kemudian ditampilkan pada halaman browser.

**7. Apa tanggung jawab class Database?**

Class Database bertanggung jawab untuk mengelola hubungan antara aplikasi PHP dengan database. Tugasnya meliputi membuat koneksi, menjalankan query, mengambil data, menambahkan data, mengubah data, menghapus data, dan menutup koneksi.

**8. Mengapa konfigurasi koneksi dipisahkan dari class Database?**

Agar pengaturan database seperti host, username, password, dan nama database tidak bercampur dengan proses pengelolaan database. Pemisahan ini membuat kode lebih rapi, mudah diperbarui, dan lebih mudah digunakan kembali.

**9. Apa perbedaan module dan template?**

Module berfungsi untuk mengelola isi atau fitur utama aplikasi, seperti menampilkan, menambah, mengubah, dan menghapus data.

Sedangkan template berfungsi untuk mengatur tampilan umum aplikasi, seperti header, sidebar, dan footer.

**10. Apa fungsi `index.php` sebagai front controller?**

`index.php` sebagai front controller berfungsi menjadi pintu masuk utama aplikasi. File ini menerima request dari browser, membaca URL, menentukan route yang diminta, kemudian memanggil module yang sesuai untuk ditampilkan.

**11. Bagaimana `.htaccess` meneruskan URL ke `index.php`?**

File `.htaccess` menggunakan aturan URL rewriting dari Apache melalui `mod_rewrite`. Aturan tersebut akan meneruskan URL yang bukan file atau folder sebenarnya ke `index.php`, sehingga URL dapat diproses oleh sistem routing aplikasi.

**12. Mengapa router perlu whitelist route?**

Whitelist route digunakan untuk membatasi halaman atau module yang boleh diakses melalui URL. Dengan begitu, pengguna tidak dapat sembarangan memanggil file lain di dalam aplikasi. Hal ini membantu meningkatkan keamanan dan mencegah akses ke file yang tidak seharusnya dibuka.

**13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?**

SQL injection adalah serangan yang memanfaatkan input pengguna untuk memanipulasi perintah SQL. Risikonya adalah data dapat diakses, diubah, atau dihapus tanpa izin.

Prepared statement membantu mengurangi risiko tersebut dengan memisahkan perintah SQL dari nilai input pengguna. Data input dikirim melalui parameter sehingga tidak langsung dianggap sebagai bagian dari perintah SQL.

**14. Jelaskan alur request browser hingga konten modul ditampilkan.**

Alurnya adalah:

1. Pengguna membuka URL melalui browser.
2. Server Apache menerima request.
3. File `.htaccess` meneruskan URL ke `index.php`.
4. `index.php` membaca URL dan menentukan route.
5. Router memeriksa apakah route termasuk whitelist.
6. Jika route valid, router memanggil module yang sesuai.
7. Template seperti header dan sidebar ditampilkan.
8. Konten dari module ditampilkan di dalam halaman.
9. Footer ditampilkan dan halaman dikirim kembali ke browser.

### 7. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, saya memahami dasar penggunaan OOP pada PHP, mulai dari pembuatan class dan object hingga penggunaan constructor, property, dan method.

Saya juga memahami cara menghubungkan aplikasi dengan database menggunakan class Database, menggunakan class Form, serta membagi aplikasi menjadi module dan template. Dengan adanya front controller dan routing, pengelolaan halaman menjadi lebih terstruktur.

Praktikum ini memberikan pemahaman bahwa penggunaan konsep OOP dan modular dapat membuat kode program lebih rapi, mudah dikelola, dan dapat dikembangkan kembali.

---

# LAPORAN PRAKTIKUM 11

## Pemrograman Web – Autentikasi dan Manajemen Sesi PHP

- **Nama:** Elisia Putri Sarmelinda
- **NIM:** 312510456
- **Kelas:** I252A
- **Mata Kuliah:** Pemrograman Web

### 1. Ringkasan

Praktikum 11 melanjutkan project Praktikum 10 (tanpa membuat aplikasi baru). Ditambahkan registrasi, login, logout, session, dashboard, halaman profil, pembatasan akses route, dan role admin. Class `Database`, `Form`, template, routing whitelist, serta CRUD artikel tetap dipertahankan.

Perubahan file:

| File                                      | Perubahan                                                             |
| ----------------------------------------- | --------------------------------------------------------------------- |
| `class/Database.php`                      | Tambah `findUserByEmail()`, `registerUser()`, `getAllUsersWithRole()` |
| `class/Auth.php`                          | **Baru**: `check()`, `user()`, `requireLogin()`, `requireRole()`      |
| `index.php`                               | Muat `Auth.php`, tambah route, `$protectedRoutes`, `$roleRoutes`      |
| `module/auth/*`                           | **Baru**: register, login, logout                                     |
| `module/dashboard/*`                      | **Baru**: dashboard dan profil                                        |
| `module/admin/kelola.php`                 | **Baru**: halaman khusus role admin                                   |
| `template/sidebar.php`                    | Menu berubah sesuai status login dan role                             |
| `database.sql`, `migrasi_praktikum11.sql` | Skema `users` baru dan skrip migrasi                                  |

### 2. Konfigurasi dan Cara Menjalankan

1. Letakkan folder project di docroot (`htdocs`/`www`) dengan nama `lab10_php_oop`. Jika nama folder berbeda, ubah `base_url` di `config.php` dan `RewriteBase` di `.htaccess`.
2. Aktifkan `mod_rewrite` pada Apache, lalu jalankan Apache dan MySQL.
3. Database:
   - **Baru**: import `database.sql`.
   - **Sudah ada dari Praktikum 10**: jalankan `migrasi_praktikum11.sql` satu kali.
4. Buka `http://localhost/lab10_php_oop/auth/register`.

Pengaturan database ada di `config.php` (host, username, password, db_name, base_url).

### 3. Skema Tabel `users`

| Kolom         | Tipe               | Keterangan                        |
| ------------- | ------------------ | --------------------------------- |
| id            | INT AUTO_INCREMENT | Primary key                       |
| nama          | VARCHAR(100)       | NOT NULL                          |
| email         | VARCHAR(120)       | NOT NULL, UNIQUE                  |
| password_hash | VARCHAR(255)       | NOT NULL, hasil `password_hash()` |
| role          | VARCHAR(20)        | NOT NULL, default `user`          |

### 4. Daftar Route

| Route                                                | Akses                                                    |
| ---------------------------------------------------- | -------------------------------------------------------- |
| `/artikel/index`                                     | Publik                                                   |
| `/artikel/tambah`, `/artikel/ubah`, `/artikel/hapus` | Wajib login                                              |
| `/auth/register`, `/auth/login`                      | Publik (login mengarahkan ke dashboard jika sudah login) |
| `/auth/logout`                                       | Menghapus session                                        |
| `/dashboard/index`, `/dashboard/profil`              | Wajib login                                              |
| `/admin/kelola`                                      | Wajib login + role `admin` (selain itu 403)              |
| Route lain                                           | 404                                                      |

### 5. Akun Uji

Tidak ada password asli yang disimpan di repository.

- Akun biasa: daftar sendiri lewat `/auth/register`.
- Akun admin: daftar lewat form, lalu ubah role di phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

Setelah role diubah, **logout lalu login ulang** agar role baru masuk ke session.

### 6. Hasil Pengujian

Seluruh skenario diuji menggunakan HTTP request (curl) terhadap aplikasi.

| No  | Skenario                            | Hasil                                                                      |
| --- | ----------------------------------- | -------------------------------------------------------------------------- |
| 1   | Akses `/auth/register`              | Form registrasi tampil                                                     |
| 2   | Data kosong/email tidak valid       | Ditolak: "Nama dan email yang valid wajib diisi."                          |
| 3   | Password < 8 karakter               | Ditolak: "Password minimal 8 karakter."                                    |
| 4   | Email sudah dipakai                 | "Email sudah terdaftar."                                                   |
| 5   | Registrasi valid                    | Tersimpan; `password_hash` berawalan `$2y$10$`                             |
| 6   | Login password salah                | "Email atau password tidak sesuai." (pesan sama untuk email tak terdaftar) |
| 7   | Login benar                         | Redirect ke dashboard                                                      |
| 8   | Dashboard/tambah/hapus tanpa login  | Redirect ke `/auth/login`                                                  |
| 9   | Refresh dashboard                   | Tetap login                                                                |
| 10  | Logout lalu akses dashboard         | Redirect ke login                                                          |
| 11  | Route tak terdaftar                 | 404                                                                        |
| 12  | Role `user` membuka `/admin/kelola` | 403                                                                        |

**Screenshot** (lampirkan sendiri): struktur direktori, registrasi, kolom `password_hash` di phpMyAdmin, login, dashboard, logout, akses tanpa login, dan 403 untuk role user.

### 7. Kendala dan Solusi

1. **URL redirect tidak cocok dengan nama folder.** Modul menuliskan `/Lab10Web/...` padahal folder project bernama `lab10_php_oop`, sehingga redirect menghasilkan 404. Solusi: semua URL memakai konstanta `BASE_URL` dari `config.php`, jadi hanya satu tempat yang perlu diubah.
2. **Role admin tidak langsung berlaku.** Setelah role diubah di database, akun masih mendapat 403 karena role tersimpan di session saat login. Solusi: logout lalu login ulang agar session dibuat dengan role baru.

### 8. Jawaban Pertanyaan Pemahaman

**1. Apa perbedaan autentikasi dan otorisasi?**
Autentikasi memastikan siapa pengguna itu (cek email dan password). Otorisasi menentukan apa yang boleh dilakukan pengguna yang sudah terautentikasi (misalnya hanya admin boleh membuka halaman kelola).

**2. Mengapa password tidak boleh disimpan sebagai teks biasa?**
Jika database bocor, semua password langsung terbaca dan dapat dipakai untuk masuk ke akun, termasuk di layanan lain jika pengguna memakai password yang sama. Hash bersifat satu arah sehingga password asli sulit dipulihkan.

**3. Apa perbedaan `password_hash()` dan `password_verify()`?**
`password_hash()` mengubah password menjadi hash (dengan salt otomatis) untuk disimpan saat registrasi. `password_verify()` mencocokkan password yang diketik saat login dengan hash yang tersimpan, dan mengembalikan true/false.

**4. Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?**
Fungsi ini memulai atau melanjutkan session berdasarkan session ID di cookie sehingga `$_SESSION` dapat dipakai. Ia mengirim header (cookie), padahal header tidak dapat dikirim setelah ada output, jika tidak akan muncul error "headers already sent".

**5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?**
Untuk mencegah session fixation, yaitu penyerang yang sudah mengetahui session ID lama korban. Dengan ID baru (dan ID lama dihapus), ID lama tidak berguna lagi.

**6. Data apa yang layak disimpan ke session?**
Data minimal untuk identitas dan hak akses: id, nama, email, dan role. Password dan `password_hash` tidak boleh disimpan di session.

**7. Mengapa route dashboard harus diperiksa di sisi server?**
Karena semua yang ada di sisi klien dapat dimanipulasi. Pengguna bisa mengetik URL dashboard langsung tanpa melewati menu atau halaman login, jadi hanya pemeriksaan di server (`Auth::requireLogin()`) yang dapat diandalkan.

**8. Apa perbedaan menyembunyikan menu dan membatasi akses route?**
Menyembunyikan menu hanya mengubah tampilan; URL tetap bisa dibuka manual. Membatasi akses route memeriksa session di server dan menolak request (redirect atau 403) walaupun URL diketik langsung.

**9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?**
Jika bisa dipilih, siapa pun dapat mendaftar sebagai admin dan mendapat hak istimewa (privilege escalation). Karena itu `registerUser()` selalu menetapkan role `user`, dan role admin hanya diubah langsung di database.

**10. Jelaskan alur login hingga dashboard ditampilkan.**

1. Pengguna mengisi email dan password lalu mengirim form (POST) ke `/auth/login`.
2. Router (whitelist) memanggil `module/auth/login.php`.
3. `Database::findUserByEmail()` mengambil akun dengan prepared statement.
4. `password_verify()` membandingkan password dengan `password_hash`.
5. Jika cocok, `session_regenerate_id(true)` dipanggil dan data pengguna disimpan di `$_SESSION["user"]`.
6. Pengguna diarahkan ke `/dashboard/index`.
7. Router melihat route ini ada di `$protectedRoutes`, memanggil `Auth::requireLogin()`, dan karena session ada, dashboard ditampilkan.

## Dokumentasi Screenshot

### 1. Halaman Utama

<img src="screenshots/01-halaman-utama.png.png" width="600">

### 2. Halaman Registrasi

<img src="screenshots/02-halaman-registrasi.png.png" width="600">

### 3. Registrasi Berhasil

<img src="screenshots/03-registrasi-berhasil.png.png" width="600">

### 4. Database Users

<img src="screenshots/04-database-users.png.png" width="600">

### 5. Halaman Login

<img src="screenshots/05-halaman-login.png.png" width="600">

### 6. Login Berhasil dan Dashboard

<img src="screenshots/06-login-berhasil-dashboard.png.png" width="600">

### 8. Halaman Profil

<img src="screenshots/08-halaman-profil.png.png" width="600">

### 9. Hasil Logout

<img src="screenshots/09-hasil-logout.png.png" width="600">
