<h2>Ubah Artikel</h2>
<?php
$id = filter_var($_GET["id"] ?? $_POST["id"] ?? null, FILTER_VALIDATE_INT);
$errors = [];
$artikel = null;

try {
    $db = new Database();
    if ($id) $artikel = $db->getArtikel($id);
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $errors[] = "Terjadi kesalahan pada database.";
}

if (!$artikel) {
    http_response_code(404);
    echo "<p class='error'>Artikel tidak ditemukan.</p>";
    return;
}

$form = new Form(BASE_URL . "/artikel/ubah?id=" . (int)$id, "Perbarui");
$form->addField("judul", "Judul", "text", [], ["required" => true]);
$form->addField("kategori", "Kategori", "select", [
    "Teknologi" => "Teknologi", "Pendidikan" => "Pendidikan", "Umum" => "Umum"
]);
$form->addField("status", "Status", "radio", ["draft" => "Draft", "publish" => "Publish"]);
$form->addField("isi", "Isi", "textarea", [], ["required" => true]);
$form->setValues($artikel);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul    = trim($_POST["judul"] ?? "");
    $kategori = $_POST["kategori"] ?? "";
    $status   = $_POST["status"] ?? "";
    $isi      = trim($_POST["isi"] ?? "");
    $form->setValues(["judul" => $judul, "kategori" => $kategori, "status" => $status, "isi" => $isi]);

    if ($judul === "") $errors[] = "Judul wajib diisi.";
    if (!in_array($kategori, ["Teknologi", "Pendidikan", "Umum"], true)) $errors[] = "Kategori tidak valid.";
    if (!in_array($status, ["draft", "publish"], true)) $errors[] = "Status tidak valid.";
    if ($isi === "") $errors[] = "Isi wajib diisi.";

    if (!$errors) {
        if ($db->updateArtikel($id, $judul, $kategori, $status, $isi)) {
            $_SESSION["flash"] = "Artikel berhasil diperbarui.";
            header("Location: " . BASE_URL . "/artikel/index");
            exit;
        }
        $errors[] = "Data gagal diperbarui.";
    }
}
foreach ($errors as $err) echo '<p class="error">' . htmlspecialchars($err, ENT_QUOTES, "UTF-8") . '</p>';
$form->displayForm();
