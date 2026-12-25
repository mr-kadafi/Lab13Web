<?php

$isAuthPage = in_array($routeKey ?? "", [
    "auth/login",
    "auth/register"
], true);

// Menentukan judul berdasarkan modul
$moduleTitle = match ($module ?? "") {
    "barang"  => "Barang",
    "artikel" => "Artikel",
    "profil"  => "Profil Pengguna",
    "admin"   => "Manajemen Pengguna",
    default   => "Aplikasi"
};

// Menentukan judul header
$headerTitle = match ($module ?? "") {
    "profil" => "Profil Pengguna",
    "admin"  => "Aplikasi Manajemen Pengguna",
    default  => "Aplikasi Manajemen Data " . $moduleTitle
};

$baseUrl = $baseUrl ?? "";

$navigationModule = $module ?? "";
if ($navigationModule === "profil") {
    $profileSource = $_GET["from"] ?? "";
    if (in_array($profileSource, ["barang", "artikel"], true)) {
        $navigationModule = $profileSource;
    }
}

$profileUrl = $baseUrl . "/index.php/profil/index";
if (in_array($navigationModule, ["barang", "artikel"], true)) {
    $profileUrl .= "?from=" . rawurlencode($navigationModule);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= $isAuthPage
            ? ($routeKey === "auth/login" ? "Login Pengguna" : "Registrasi Pengguna")
            : htmlspecialchars($moduleTitle, ENT_QUOTES, "UTF-8")
        ?>
    </title>

    <link rel="stylesheet"
        href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/assets/css/style.css">
</head>

<body class="<?= $isAuthPage ? "auth-page" : "" ?>">

    <?php if ($isAuthPage): ?>

        <main class="auth-main">

        <?php else: ?>

            <div class="container">

                <header class="header">
                    <h1>
                        <?= htmlspecialchars($headerTitle, ENT_QUOTES, "UTF-8") ?>
                    </h1>

                    <p>Praktikum Pemrograman Web</p>
                </header>

                <nav class="navbar">

                    <?php if (isset($auth) && $auth->check()): ?>

                        <?php if ($navigationModule === "barang"): ?>

                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/barang/index">
                                Daftar Barang
                            </a>

                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/barang/tambah">
                                Tambah Barang
                            </a>

                        <?php endif; ?>

                        <?php if ($navigationModule === "artikel"): ?>
                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/artikel/index">
                                Daftar Artikel
                            </a>

                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/artikel/tambah">
                                Tambah Artikel
                            </a>

                            <!-- <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/artikel/api-demo">
                            Demo API
                        </a> -->
                        <?php endif; ?>

                        <a href="<?= htmlspecialchars($profileUrl, ENT_QUOTES, "UTF-8") ?>">
                            Profil
                        </a>

                        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/auth/logout">
                            Logout
                        </a>

                    <?php else: ?>

                        <?php if (in_array($module ?? "", ["barang", "artikel"], true)): ?>

                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/<?= htmlspecialchars($module) ?>/index">
                                Daftar <?= htmlspecialchars($moduleTitle) ?>
                            </a>

                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/<?= htmlspecialchars($module) ?>/tambah">
                                Tambah <?= htmlspecialchars($moduleTitle) ?>
                            </a>

                            <?php if (($module ?? "") === "artikel"): ?>
                                <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/artikel/api-demo">
                                    Demo API
                                </a>
                            <?php endif; ?>

                        <?php endif; ?>

                        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/auth/login">
                            Login
                        </a>

                        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php/auth/register">
                            Registrasi
                        </a>

                    <?php endif; ?>

                </nav>

                <main class="main">

                <?php endif; ?>