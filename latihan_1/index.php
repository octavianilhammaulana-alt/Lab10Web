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

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mahasiswaA = new Mahasiswa("2024001", "Andi", "Informatika");
$mahasiswaB = new Mahasiswa("2024002", "Budi", "Sistem Informasi");
$mahasiswaC = new Mahasiswa("2024003", "Citra", "Teknik Komputer");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Class dan Object</title></head>
<body>
<h2>Latihan 1 - Class dan Object</h2>
<h3>Data awal</h3>
<?php $mahasiswaA->tampilkanData(); $mahasiswaB->tampilkanData(); $mahasiswaC->tampilkanData(); ?>
<h3>Setelah program studi mahasiswa pertama diubah</h3>
<?php $mahasiswaA->ubahProgramStudi("Rekayasa Perangkat Lunak"); $mahasiswaA->tampilkanData(); $mahasiswaB->tampilkanData(); $mahasiswaC->tampilkanData(); ?>
</body></html>