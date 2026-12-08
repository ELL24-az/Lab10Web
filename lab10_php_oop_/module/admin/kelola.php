<?php
// Pemeriksaan role sudah dilakukan di router ($roleRoutes). Dicek lagi di sini
// sebagai pertahanan berlapis jika file ini dipanggil dari route lain.
Auth::requireRole("admin");

try {
    $db = new Database();
    $users = $db->getAllUsersWithRole();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $users = [];
    echo '<p class="error">Gagal memuat data pengguna.</p>';
}
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Kelola Pengguna (Admin)</h2>
<table class="data">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td>
        <td><?= $e($u["nama"]) ?></td>
        <td><?= $e($u["email"]) ?></td>
        <td><?= $e($u["role"]) ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$users): ?><tr><td colspan="4">Belum ada pengguna.</td></tr><?php endif; ?>
</table>
