<nav>
    <?php if (Auth::check()): ?>
        <a href="<?= htmlspecialchars(app_url("dashboard/index"), ENT_QUOTES, "UTF-8") ?>">Dashboard</a>
        <a href="<?= htmlspecialchars(app_url("user/list"), ENT_QUOTES, "UTF-8") ?>">Daftar Artikel</a>
        <a href="<?= htmlspecialchars(app_url("user/add"), ENT_QUOTES, "UTF-8") ?>">Tambah Artikel</a>
        <?php if (($_SESSION["user"]["role"] ?? "") === "admin"): ?>
            <a href="<?= htmlspecialchars(app_url("admin/kelola"), ENT_QUOTES, "UTF-8") ?>">Kelola Admin</a>
        <?php endif; ?>
        <a href="<?= htmlspecialchars(app_url("auth/logout"), ENT_QUOTES, "UTF-8") ?>">Logout</a>
    <?php else: ?>
        <a href="<?= htmlspecialchars(app_url("auth/login"), ENT_QUOTES, "UTF-8") ?>">Login</a>
        <a href="<?= htmlspecialchars(app_url("auth/register"), ENT_QUOTES, "UTF-8") ?>">Registrasi</a>
    <?php endif; ?>
</nav>