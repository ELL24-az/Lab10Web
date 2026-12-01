<h2>Tambah Artikel</h2>
<?php
$errors = [];
$form = new Form("", "Simpan");
$form->addField("judul", "Judul", "text", [], ["required" => true]);
$form->addField("kategori", "Kategori", "select", [
    "Teknologi" => "Teknologi", "Pendidikan" => "Pendidikan", "Umum" => "Umum"
]);
$form->addField("status", "Status", "radio", ["draft" => "Draft", "publish" => "Publish"], ["default" => "draft"]);
$form->addField("isi", "Isi", "textarea", [], ["required" => true]);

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
        try {
            $db = new Database();
            if ($db->insertArtikel($judul, $kategori, $status, $isi)) {
                $_SESSION["flash"] = "Artikel berhasil ditambahkan.";
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            }
            $errors[] = "Data gagal disimpan.";
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $errors[] = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
foreach ($errors as $err) echo '<p class="error">' . htmlspecialchars($err, ENT_QUOTES, "UTF-8") . '</p>';
$form->displayForm();
