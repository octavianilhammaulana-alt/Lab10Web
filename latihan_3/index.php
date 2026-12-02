<?php
require_once __DIR__ . '/class/Database.php';
$pesan = "";
$data = [];
try {
    $db = new Database();
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["simpan"])) {
        $nama = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");
        if ($nama !== "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = $db->insertUser($nama, $email) ? "Data berhasil disimpan." : "Data gagal disimpan.";
        } else {
            $pesan = "Nama dan email valid wajib diisi.";
        }
    }
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus"])) {
        $id = (int)($_POST["id"] ?? 0);
        $pesan = $db->deleteUser($id) ? "Data berhasil dihapus." : "Data gagal dihapus.";
    }
    $data = $db->getAllUsers();
} catch (Throwable $e) {
    $pesan = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Latihan 3 - Database</title>
    </head>
    <body>
        <h2>Latihan 3 - Class Database</h2>
        <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
        <form method="post">
            <label>Nama</label>
            <input type="text" name="nama" required>
            <label>Email</label>
            <input type="text" name="email" required>
            <button type="submit" name="simpan">Simpan</button>
        </form>
        <h3>Data User</h3>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row["id"]) ?></td>
                    <td><?= htmlspecialchars($row["nama"]) ?></td>
                    <td><?= htmlspecialchars($row["email"]) ?></td>
                    <td>
                        <form method="post">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($row["id"]) ?>">
                        <button type="submit" name="hapus">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </body>
</html>