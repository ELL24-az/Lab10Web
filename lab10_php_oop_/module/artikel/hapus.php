<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
    if ($id) {
        try {
            $db = new Database();
            $_SESSION["flash"] = $db->deleteArtikel($id) ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.";
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $_SESSION["flash"] = "Terjadi kesalahan saat menghapus data.";
        }
    }
}
header("Location: " . BASE_URL . "/artikel/index");
exit;
