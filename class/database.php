<?php

class Database
{
    protected $conn;
    protected $barangConn = null;

    // =========================
    // KONEKSI DATABASE UTAMA
    // =========================

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["content_db_name"]
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException(
                "Koneksi database OOP gagal."
            );
        }

        $this->conn->set_charset("utf8mb4");
    }

    // =========================
    // KONEKSI KHUSUS BARANG
    // =========================

    private function connectBarang()
    {
        if ($this->barangConn === null) {
            require __DIR__ . '/../config.php';

            $this->barangConn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["barang_db_name"]
            );

            if ($this->barangConn->connect_error) {
                throw new RuntimeException(
                    "Koneksi database Barang gagal."
                );
            }

            $this->barangConn->set_charset("utf8mb4");
        }
    }

    // =========================
    // QUERY
    // =========================

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // =========================
    // CRUD USER
    // =========================

    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);

        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // =========================
    // CRUD ARTIKEL
    // =========================

    public function getAllArticles()
    {
        $result = $this->conn->query(
            "SELECT * FROM artikel ORDER BY id DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArticleById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArticle($judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, status, tag, isi)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);

        return $stmt->execute();
    }

    public function updateArticle($id, $judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel
             SET judul = ?, kategori = ?, status = ?, tag = ?, isi = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "sssssi",
            $judul,
            $kategori,
            $status,
            $tag,
            $isi,
            $id
        );

        return $stmt->execute();
    }

    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    public function countArticlesByKeyword($keyword = '')
    {
        $like = '%' . $keyword . '%';
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?"
        );
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_assoc()['total'];
        $stmt->close();

        return $total;
    }

    public function getArticlesPaginated($keyword = '', $limit = 10, $offset = 0)
    {
        $like = '%' . $keyword . '%';
        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi
             FROM artikel
             WHERE judul LIKE ?
             ORDER BY id DESC
             LIMIT ? OFFSET ?"
        );
        $stmt->bind_param("sii", $like, $limit, $offset);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $items;
    }

    // =========================
    // CRUD BARANG
    // =========================

    public function getAllBarang()
    {
        $this->connectBarang();

        $result = $this->barangConn->query(
            "SELECT * FROM data_barang
             ORDER BY id_barang DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarangById($id)
    {
        $this->connectBarang();

        $stmt = $this->barangConn->prepare(
            "SELECT * FROM data_barang
             WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insertBarang(
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $gambar
    ) {
        $this->connectBarang();

        $stmt = $this->barangConn->prepare(
            "INSERT INTO data_barang
            (nama, kategori, harga_jual, harga_beli, stok, gambar)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssddis",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar
        );

        return $stmt->execute();
    }

    public function updateBarang(
        $id,
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $gambar
    ) {
        $this->connectBarang();

        $stmt = $this->barangConn->prepare(
            "UPDATE data_barang
             SET nama = ?, kategori = ?, harga_jual = ?,
                 harga_beli = ?, stok = ?, gambar = ?
             WHERE id_barang = ?"
        );

        $stmt->bind_param(
            "ssddisi",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar,
            $id
        );

        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $this->connectBarang();

        $stmt = $this->barangConn->prepare(
            "DELETE FROM data_barang
             WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // =========================
    // MENUTUP KONEKSI
    // =========================

    public function close()
    {
        if ($this->conn) {
            $this->conn->close();
        }

        if ($this->barangConn !== null) {
            $this->barangConn->close();
        }
    }

    // =========================
    // AUTENTIKASI PENGGUNA
    // =========================

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users
            (nama, email, password_hash, role)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $nama,
            $email,
            $passwordHash,
            $role
        );

        return $stmt->execute();
    }
}