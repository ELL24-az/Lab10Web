<h2>Daftar Artikel</h2>
<?php
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
if (!empty($_SESSION["flash"])) {
    echo '<p class="ok">' . $e($_SESSION["flash"]) . '</p>';
    unset($_SESSION["flash"]);
}
try {
    $db = new Database();
    $data = $db->getAllArtikel();
} catch (Throwable $ex) {
    echo '<p class="error">Gagal memuat data artikel.</p>';
    $data = [];
}
?>
<a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
<table class="data">
    <tr><th>ID</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= (int)$row["id"] ?></td>
        <td><?= $e($row["judul"]) ?></td>
        <td><?= $e($row["kategori"]) ?></td>
        <td><?= $e($row["status"]) ?></td>
        <td>
            <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a>
            <form method="post" action="<?= BASE_URL ?>/artikel/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$data): ?><tr><td colspan="5">Belum ada data.</td></tr><?php endif; ?>
</table>
