<?php
$user = Auth::user();
?>
<section class="main">
    <h2>Dashboard</h2>
    <p>
        Selamat datang,
        <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.
    </p>
    <p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
    <p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>
    <a href="<?= htmlspecialchars(app_url("auth/logout"), ENT_QUOTES, "UTF-8") ?>">Logout</a>
    <p>Aplikasi pengelolaan data barang dari project praktikum sebelumnya yang diintegrasikan dengan class library dan routing Praktikum 10.</p>
    <p><a href="<?= htmlspecialchars(app_url("user/list"), ENT_QUOTES, "UTF-8") ?>">Lihat Data Barang</a></p>
</section>