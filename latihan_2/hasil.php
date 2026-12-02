<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Hasil Form</title></head><body>
<h2>Hasil Form</h2>
<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
    <?php foreach ($_POST as $nama => $nilai): ?>
        <p><strong><?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?>:</strong>
        <?php if (is_array($nilai)): ?><?= htmlspecialchars(implode(", ", $nilai), ENT_QUOTES, "UTF-8") ?>
        <?php else: ?><?= htmlspecialchars($nilai, ENT_QUOTES, "UTF-8") ?><?php endif; ?></p>
    <?php endforeach; ?>
<?php else: ?><p>Belum ada data yang dikirim.</p><?php endif; ?>
<p><a href="index.php">Kembali ke form</a></p>
</body></html>