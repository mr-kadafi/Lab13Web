<?php if (isset($auth) && $auth->check()): ?>

    <nav class="sidebar">

        <?php if (($module ?? "") === "barang"): ?>

            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php/barang/index">
                Daftar Barang
            </a>

            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php/barang/tambah">
                Tambah Barang
            </a>

        <?php elseif (($module ?? "") === "artikel"): ?>

            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php/artikel/index">
                Daftar Artikel
            </a>

            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php/artikel/tambah">
                Tambah Artikel
            </a>

            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php/artikel/api-demo">
                Demo API
            </a>

        <?php endif; ?>

        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8") ?>/index.php/profil/index">
            Profil Pengguna
        </a>

    </nav>

<?php endif; ?>