<?php
// Jika sudah login, langsung ke dashboard
if (Auth::check()) {
    header("Location: " . BASE_URL . "/dashboard/index");
    exit;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db   = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            // Jangan simpan password / password_hash ke session
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            header("Location: " . BASE_URL . "/dashboard/index");
            exit;
        } else {
            // Pesan umum: tidak membocorkan apakah email terdaftar
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<p class="error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<form method="post">
    <p><label>Email</label><br>
    <input type="email" name="email" required
           value="<?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8") ?>"></p>
    <p><label>Password</label><br>
    <input type="password" name="password" required></p>
    <button type="submit">Login</button>
</form>
<p><a href="<?= BASE_URL ?>/auth/register">Belum punya akun? Registrasi</a></p>
