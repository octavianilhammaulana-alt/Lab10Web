<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;
    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }
    public function ubahHarga($hargaBaru) { $this->harga = $hargaBaru; }
    public function tambahStok($jumlah) { $this->stok += $jumlah; }
    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . htmlspecialchars($this->stok) . "<br>";
    }
}
$produk = new Produk("BRG001", "Keyboard", 150000, 10);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Pengayaan A - Produk</title></head><body>
<h2>Class Produk</h2><?php $produk->tampilkanInfo(); ?><h3>Setelah perubahan</h3><?php $produk->ubahHarga(175000); $produk->tambahStok(5); $produk->tampilkanInfo(); ?>
</body></html>