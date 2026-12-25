<?php
// Menentukan alamat endpoint API
$apiUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/api/artikel.php';
?>

<div class="artikel-api-container">

    <h2>Demo Integrasi API Artikel</h2>

    <p>
        Halaman ini digunakan untuk menampilkan dan menambahkan
        artikel melalui REST API menggunakan Fetch API.
    </p>

    <!-- Form tambah artikel -->
    <h3>Tambah Artikel</h3>

    <form id="form-artikel">
        <div>
            <label for="judul">Judul Artikel</label>
            <input
                type="text"
                id="judul"
                name="judul"
                placeholder="Masukkan judul artikel"
                required>
        </div>

        <div>
            <label for="isi">Isi Artikel</label>
            <textarea
                id="isi"
                name="isi"
                rows="5"
                placeholder="Masukkan isi artikel"
                required></textarea>
        </div>

        <button type="submit" id="btn-simpan">
            Simpan Artikel
        </button>
    </form>

    <p id="pesan-artikel"></p>

    <hr>

    <!-- Daftar artikel -->
    <h3>Daftar Artikel</h3>

    <button type="button" id="btn-muat-artikel">
        Muat Data Artikel
    </button>

    <div id="daftar-artikel">
        Memuat data artikel...
    </div>

</div>

<script>
    // Alamat endpoint API
    const apiUrl = <?= json_encode($apiUrl) ?>;

    // Mengambil elemen HTML
    const formArtikel = document.getElementById('form-artikel');
    const daftarArtikel = document.getElementById('daftar-artikel');
    const pesanArtikel = document.getElementById('pesan-artikel');
    const tombolMuat = document.getElementById('btn-muat-artikel');
    const tombolSimpan = document.getElementById('btn-simpan');

    // Fungsi mengambil dan menampilkan artikel
    async function muatArtikel() {
        daftarArtikel.textContent = 'Memuat data artikel...';

        try {
            const response = await fetch(apiUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const hasil = await response.json();

            if (!response.ok || !hasil.success) {
                throw new Error(hasil.message || 'Gagal mengambil data artikel.');
            }

            daftarArtikel.replaceChildren();

            if (hasil.data.length === 0) {
                daftarArtikel.textContent = 'Belum ada data artikel.';
                return;
            }

            hasil.data.forEach(function(artikel) {
                const card = document.createElement('div');

                const judul = document.createElement('h4');
                judul.textContent = artikel.judul;

                const isi = document.createElement('p');
                isi.textContent = artikel.isi;

                const id = document.createElement('small');
                id.textContent = 'ID Artikel: ' + artikel.id;

                card.appendChild(judul);
                card.appendChild(isi);
                card.appendChild(id);

                daftarArtikel.appendChild(card);
            });

        } catch (error) {
            daftarArtikel.textContent = error.message;
            console.error('Kesalahan GET:', error);
        }
    }

    // Mengirim artikel menggunakan Fetch API POST
    formArtikel.addEventListener('submit', async function(event) {
        event.preventDefault();

        pesanArtikel.textContent = 'Menyimpan artikel...';
        tombolSimpan.disabled = true;

        const dataArtikel = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };

        try {
            const response = await fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(dataArtikel)
            });

            const hasil = await response.json();

            if (!response.ok || !hasil.success) {
                throw new Error(hasil.message || 'Artikel gagal disimpan.');
            }

            pesanArtikel.textContent = hasil.message;

            // Mengosongkan form setelah berhasil
            formArtikel.reset();

            // Memuat ulang daftar artikel tanpa reload halaman
            await muatArtikel();

        } catch (error) {
            pesanArtikel.textContent = error.message;
            console.error('Kesalahan POST:', error);
        } finally {
            tombolSimpan.disabled = false;
        }
    });

    // Memuat ulang data ketika tombol diklik
    tombolMuat.addEventListener('click', muatArtikel);

    // Memuat data ketika halaman dibuka
    muatArtikel();
</script>