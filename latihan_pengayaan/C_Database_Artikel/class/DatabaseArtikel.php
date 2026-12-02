<?php
class DatabaseArtikel
{
    protected $conn;
    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli($config["host"], $config["username"], $config["password"], $config["db_name"]);
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }
    public function getAllArtikel()
    {
        $result = $this->conn->query("SELECT id, judul, kategori, status, tag, isi FROM artikel");
        if ($result === false) {
            throw new RuntimeException("Gagal mengambil data artikel.");
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function insertArtikel($judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
        return $stmt->execute();
    }
    public function updateArtikel($id, $judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, kategori = ?, status = ?, tag = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $judul, $kategori, $status, $tag, $isi, $id);
        return $stmt->execute();
    }
    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>