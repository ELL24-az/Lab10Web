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
│   └── Form.php
│
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── config.php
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
