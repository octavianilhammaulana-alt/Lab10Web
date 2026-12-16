<?php
class Database
{
    protected $conn;
    protected $contentConn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["barang_db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");

        $this->contentConn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["content_db_name"]
        );

        if ($this->contentConn->connect_error) {
            error_log($this->contentConn->connect_error);
            throw new RuntimeException("Koneksi database konten gagal.");
        }
        $this->contentConn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllBarang()
    {
        $result = $this->conn->query("SELECT id_barang, nama, kategori, harga_jual, harga_beli, stok, gambar FROM data_barang ORDER BY id_barang DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarang($id)
    {
        $stmt = $this->conn->prepare("SELECT id_barang, nama, kategori, harga_jual, harga_beli, stok, gambar FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function insertBarang($nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)
    {
        $stmt = $this->conn->prepare("INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar);
        return $stmt->execute();
    }

    public function updateBarang($id, $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar = null)
    {
        if ($gambar === null) {
            $stmt = $this->conn->prepare("UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ? WHERE id_barang = ?");
            $stmt->bind_param("sssssi", $nama, $kategori, $harga_jual, $harga_beli, $stok, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ?, gambar = ? WHERE id_barang = ?");
            $stmt->bind_param("ssssssi", $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar, $id);
        }
        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getKategoriBarang()
    {
        $result = $this->conn->query("SELECT DISTINCT kategori FROM data_barang ORDER BY kategori");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllArtikel()
    {
        $result = $this->contentConn->query("SELECT id, judul, kategori, status, tag, isi FROM artikel ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertArtikel($judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->contentConn->prepare("INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
        return $stmt->execute();
    }

    public function getArtikel($id)
    {
        $stmt = $this->contentConn->prepare("SELECT id, judul, kategori, status, tag, isi FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateArtikel($id, $judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->contentConn->prepare("UPDATE artikel SET judul = ?, kategori = ?, status = ?, tag = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $judul, $kategori, $status, $tag, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->contentConn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAllKategori()
    {
        $result = $this->conn->query("SELECT id, nama FROM kategori ORDER BY nama");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getKategori($id)
    {
        $stmt = $this->conn->prepare("SELECT id, nama FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertKategori($nama)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama) VALUES (?)");
        $stmt->bind_param("s", $nama);
        return $stmt->execute();
    }

    public function updateKategori($id, $nama)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama = ? WHERE id = ?");
        $stmt->bind_param("si", $nama, $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
        $this->contentConn->close();
    }

    public function findUserByEmail($email)
    {
        $stmt = $this->contentConn->prepare("SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }
    public function register_user($nama, $email, $passwordhash)
    {
        $role = "user";
        $stmt = $this->contentConn->prepare("INSERT INTO users (nama, email, password_hash, role) values (?, ?, ? ,?)");
        $stmt->bind_param("ssss", $nama, $email, $passwordhash, $role);
        return $stmt->execute();
    }
}
?>