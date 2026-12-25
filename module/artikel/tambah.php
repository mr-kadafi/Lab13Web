<?php
// Membuat token CSRF jika belum tersedia
$_SESSION['csrf_token'] = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));

// Menentukan alamat dasar aplikasi
$scriptDir = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? ""));
$scriptDir = rtrim($scriptDir, "/");
$scriptDir = ($scriptDir === "." || $scriptDir === "") ? "" : $scriptDir;

// Menentukan alamat endpoint API
$apiUrl = $scriptDir . "/api/artikel.php";
?>

<div class="artikel-form-container">

    <div class="artikel-form-heading">
        <h2>Tambah Artikel</h2>
        <p>Silakan masukkan judul dan isi artikel yang ingin ditambahkan.</p>
    </div>

    <!-- novalidate menonaktifkan validasi bawaan browser -->
    <form id="form-artikel" novalidate>

        <div class="form-group">
            <label for="judul">Judul Artikel</label>

            <input
                type="text"
                id="judul"
                name="judul"
                placeholder="Masukkan judul artikel"
                autocomplete="off">
        </div>

        <div class="form-group">
            <label for="isi">Isi Artikel</label>

            <textarea
                id="isi"
                name="isi"
                rows="7"
                placeholder="Masukkan isi artikel"></textarea>
        </div>

        <div class="artikel-form-actions">

            <button type="submit" id="btn-simpan" class="btn btn-primary">
                Simpan Artikel
            </button>

            <a
                href="<?= htmlspecialchars($scriptDir, ENT_QUOTES, "UTF-8") ?>/index.php/artikel/index"
                class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

    <!-- Tempat menampilkan pesan validasi -->
    <div
        id="pesan-artikel"
        class="artikel-message"
        role="alert"
        aria-live="polite"
        hidden>
    </div>

</div>

<script>
    // Alamat endpoint API dan token CSRF
    const apiTambahArtikel = <?= json_encode($apiUrl) ?>;
    const csrfToken = <?= json_encode($_SESSION['csrf_token']) ?>;

    // Mengambil elemen HTML
    const formArtikel = document.getElementById("form-artikel");
    const inputJudul = document.getElementById("judul");
    const inputIsi = document.getElementById("isi");
    const tombolSimpan = document.getElementById("btn-simpan");
    const pesanArtikel = document.getElementById("pesan-artikel");

    // Fungsi menampilkan pesan
    function tampilkanPesan(pesan, jenis) {
        pesanArtikel.textContent = pesan;
        pesanArtikel.className = "artikel-message " + jenis;
        pesanArtikel.hidden = false;
    }

    // Menghapus pesan ketika pengguna mulai memperbaiki input
    function hapusPesan() {
        pesanArtikel.textContent = "";
        pesanArtikel.hidden = true;
        pesanArtikel.className = "artikel-message";

        inputJudul.removeAttribute("aria-invalid");
        inputIsi.removeAttribute("aria-invalid");
    }

    inputJudul.addEventListener("input", hapusPesan);
    inputIsi.addEventListener("input", hapusPesan);

    // Proses pengiriman formulir
    formArtikel.addEventListener("submit", async function(event) {

        event.preventDefault();

        const dataArtikel = {
            judul: inputJudul.value.trim(),
            isi: inputIsi.value.trim()
        };



        // Menonaktifkan tombol selama proses penyimpanan
        tombolSimpan.disabled = true;
        tombolSimpan.textContent = "Menyimpan...";
        hapusPesan();

        try {

            // Mengirim data menggunakan Fetch API
            const response = await fetch(apiTambahArtikel, {
                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-Token": csrfToken
                },

                body: JSON.stringify(dataArtikel)
            });

            const hasil = await response.json();

            // Memeriksa respons API
            if (!response.ok || !hasil.success) {

                throw new Error(
                    `HTTP ${response.status} ${response.statusText}: ${hasil.message || "Artikel gagal ditambahkan."}`
                );

            }

            // Menampilkan pesan keberhasilan
            tampilkanPesan(
                hasil.message + " ID Artikel: " + hasil.data.id,
                "success"
            );

            // Mengosongkan formulir
            formArtikel.reset();

        } catch (error) {

            tampilkanPesan(error.message, "error");

            // Memberikan fokus pada kolom yang belum diisi
            if (inputJudul.value.trim() === "") {
                inputJudul.setAttribute("aria-invalid", "true");
                inputJudul.focus();
            } else if (inputIsi.value.trim() === "") {
                inputIsi.setAttribute("aria-invalid", "true");
                inputIsi.focus();
            }

            console.error("Kesalahan Fetch API POST:", error);

        }

    });
</script>