<?php
// Menguji class Form dengan semua tipe field (Latihan 2)
require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email");
$form->addField("pass", "Password", "password");
$form->addField("tgl_lahir", "Tanggal Lahir", "date");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
], ["default" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["default" => "Cikarang"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") $form->setValues($_POST);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
<h3>Data yang dikirim</h3>
<ul>
<?php foreach ($_POST as $k => $v): ?>
    <li><b><?= htmlspecialchars($k, ENT_QUOTES, "UTF-8") ?></b>:
        <?= htmlspecialchars(is_array($v) ? implode(", ", $v) : $v, ENT_QUOTES, "UTF-8") ?></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
</body>
</html>
