<?php
// Latihan 1 - Class Mahasiswa
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }
    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
    public function ubahProgramStudi($prodiBaru) { $this->programStudi = $prodiBaru; }
}

$m1 = new Mahasiswa("2024001", "Andi", "Teknik Informatika");
$m2 = new Mahasiswa("2024002", "Budi", "Sistem Informasi");
$m3 = new Mahasiswa("2024003", "Citra", "Teknik Elektro");

echo "<h3>Sebelum diubah</h3>";
$m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData();

// Ubah hanya object $m1 -> $m2 dan $m3 tidak terpengaruh (independen)
$m1->ubahProgramStudi("Data Science");
echo "<h3>Setelah \$m1 diubah prodinya</h3>";
$m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData();
