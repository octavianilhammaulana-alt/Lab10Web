<?php
require_once __DIR__ . '/class/Form.php';
$form = new Form("hasil.php", "Kirim Data");
$form->addField("nama", "Nama Lengkap", "text", [], true, $_POST["nama"] ?? "");
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true, $_POST["tanggal_lahir"] ?? "");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], true, $_POST["jenis_kelamin"] ?? "");
$form->addField("agama", "Agama", "select", ["Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"], true, $_POST["agama"] ?? "Islam");
$form->addField("hobi", "Hobi", "checkbox", ["Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"], false, $_POST["hobi"] ?? []);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, $_POST["alamat"] ?? "");
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<title>Latihan 2 - Pengembangan Form</title>
</head>
<body>
<h2>Latihan 2 - Pengembangan Form</h2>
<?php $form->displayForm(); ?>
</body>
</html>