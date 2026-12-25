<?php
// Menentukan alamat dasar aplikasi.
$scriptDir = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? ""));
$scriptDir = rtrim($scriptDir, "/");
$scriptDir = ($scriptDir === "." || $scriptDir === "") ? "" : $scriptDir;

// Menentukan alamat endpoint pagination.
$apiUrl = $scriptDir . "/api/artikel-list.php";
?>

<div class="artikel-container">

    <div class="artikel-heading">
        <div>
            <h2>Daftar Artikel</h2>
            <p>Menampilkan artikel dengan fitur pencarian dan pagination.</p>
        </div>

        <a
            href="<?= htmlspecialchars($scriptDir, ENT_QUOTES, "UTF-8") ?>/index.php/artikel/tambah"
            class="btn btn-primary">
            + Tambah Artikel
        </a>
    </div>

    <!-- Kolom pencarian -->
    <div class="search-box">
        <input
            type="text"
            id="keyword"
            placeholder="Cari judul artikel..."
            autocomplete="off">
    </div>

    <!-- Daftar artikel -->
    <div id="daftar-artikel" class="artikel-list">
        Memuat data artikel...
    </div>

    <!-- Informasi pagination -->
    <p id="info"></p>

    <!-- Tombol pagination -->
    <div id="pagination"></div>

</div>

<script>
    const apiArtikelUrl = <?= json_encode($apiUrl) ?>;

    const daftarArtikel = document.getElementById("daftar-artikel");
    const searchInput = document.getElementById("keyword");
    const pagination = document.getElementById("pagination");
    const info = document.getElementById("info");

    let currentPage = 1;
    let currentKeyword = "";
    let debounceTimer = null;

    // Mengambil data artikel dari API.
    async function loadArtikel(page = 1) {
        daftarArtikel.textContent = "Memuat data artikel...";

        try {
            const params = new URLSearchParams({
                q: currentKeyword,
                page: page
            });

            const response = await fetch(`${apiArtikelUrl}?${params}`, {
                method: "GET",
                headers: {
                    "Accept": "application/json"
                }
            });

            const hasil = await response.json();

            if (!response.ok || !hasil.success) {
                throw new Error(
                    hasil.message || "Gagal mengambil data artikel."
                );
            }

            currentPage = hasil.pagination.current_page;

            renderArtikel(hasil.data);
            renderPagination(hasil.pagination);

        } catch (error) {
            daftarArtikel.textContent = error.message;
            pagination.replaceChildren();
            info.textContent = "";

            console.error("Kesalahan Fetch API:", error);
        }
    }

    // Menampilkan artikel dalam bentuk card.
    function renderArtikel(items) {
        daftarArtikel.replaceChildren();

        if (items.length === 0) {
            daftarArtikel.textContent = "Data artikel tidak ditemukan.";
            return;
        }

        items.forEach(function(artikel) {
            const card = document.createElement("div");
            card.className = "artikel-card";

            const judul = document.createElement("h3");
            judul.textContent = artikel.judul;

            const isi = document.createElement("p");
            isi.textContent = artikel.isi;

            const informasi = document.createElement("small");
            informasi.textContent = "ID Artikel: " + artikel.id;

            card.appendChild(judul);
            card.appendChild(isi);
            card.appendChild(informasi);

            daftarArtikel.appendChild(card);
        });
    }

    // Menampilkan tombol pagination.
    function renderPagination(data) {
        pagination.replaceChildren();

        info.textContent =
            `Halaman ${data.current_page} dari ${data.total_pages} (${data.total} artikel)`;

        if (data.total_pages <= 1) {
            return;
        }

        for (let page = 1; page <= data.total_pages; page++) {
            const button = document.createElement("button");

            button.type = "button";
            button.textContent = page;
            button.disabled = page === data.current_page;

            button.addEventListener("click", function() {
                loadArtikel(page);
            });

            pagination.appendChild(button);
        }
    }

    // Pencarian dengan debounce 300 milidetik.
    searchInput.addEventListener("input", function() {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function() {
            currentKeyword = searchInput.value.trim();
            loadArtikel(1);
        }, 300);
    });

    // Memuat artikel ketika halaman dibuka.
    loadArtikel();
</script>