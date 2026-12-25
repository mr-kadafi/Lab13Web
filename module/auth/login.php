<?php

$error = "";
$success = $_SESSION["success"] ?? "";
$successRedirect = $_SESSION["success_redirect"] ?? "";
unset($_SESSION["success"]);
unset($_SESSION["success_redirect"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Email dan password wajib diisi.";
    } elseif ($auth->login($email, $password)) {
        $_SESSION["success"] = "Login berhasil. Mengalihkan ke halaman artikel...";
        $_SESSION["success_redirect"] = $baseUrl . "/index.php/artikel/index";
        $redirectUrl = $baseUrl . "/index.php/auth/login";
    } else {
        $error = "Email atau password salah.";
    }
}
?>

<div class="auth-container">

    <div class="auth-heading">
        <h2>Selamat Datang</h2>
        <p>Silakan login untuk melanjutkan ke sistem.</p>
    </div>

    <?php if ($success !== ""): ?>
        <div class="auth-message success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <div class="auth-message error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST"
        action="<?= htmlspecialchars($baseUrl . '/index.php/auth/login') ?>"
        class="auth-form">

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Masukkan email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                required
                autocomplete="email">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
                autocomplete="current-password">
        </div>

        <button type="submit" class="auth-button">
            Login
        </button>

    </form>

    <p class="auth-switch">
        Belum memiliki akun?
        <a href="<?= htmlspecialchars($baseUrl . '/index.php/auth/register') ?>">
            Daftar sekarang
        </a>
    </p>

</div>

<?php if ($successRedirect !== ""): ?>
    <script>
        window.setTimeout(function () {
            window.location.href = <?= json_encode($successRedirect, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;
        }, 3000);
    </script>
<?php endif; ?>