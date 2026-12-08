
<?php
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = "";

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->addField("password", "Password", "password", [], ["required" => true]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $form->setValues([
        "nama" => $nama,
        "email" => $email
    ]);

    if (
        $nama === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8
    ) {
        $pesan = "Nama wajib diisi, email harus valid, dan password minimal 8 karakter.";
    } else {
        try {
            $db = new Database();

            $pesan = $db->insertUser($nama, $email, $password)
                ? "Data berhasil disimpan."
                : "Data gagal disimpan. Email mungkin sudah terdaftar.";

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
</head>
<body>
    <h2>Form Input User (OOP)</h2>

    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

    <?php $form->displayForm(); ?>
</body>
</html>
