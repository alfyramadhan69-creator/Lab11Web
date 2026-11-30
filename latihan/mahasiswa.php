<?php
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

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }
}

$mhs1 = new Mahasiswa("312510298", "Alfy Ramadhan", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510001", "Siti Aminah", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510002", "Budi Santoso", "Manajemen");

echo "<h3>Data awal</h3>";
echo "<p>"; $mhs1->tampilkanData(); echo "</p>";
echo "<p>"; $mhs2->tampilkanData(); echo "</p>";
echo "<p>"; $mhs3->tampilkanData(); echo "</p>";

$mhs2->ubahProgramStudi("Akuntansi");

echo "<h3>Setelah program studi mahasiswa kedua diubah</h3>";
echo "<p>"; $mhs1->tampilkanData(); echo "</p>";
echo "<p>"; $mhs2->tampilkanData(); echo "</p>";
echo "<p>"; $mhs3->tampilkanData(); echo "</p>";
?>