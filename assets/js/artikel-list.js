const API_URL = '/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/api/artikel-list.php';

let currentPage = 1;
let currentKeyword = '';
let debounceTimer = null;

const searchInput = document.getElementById('keyword');
const artikelBody = document.getElementById('artikel-body');
const pagination = document.getElementById('pagination');
const info = document.getElementById('info');

// Mengambil data artikel dari API.
async function loadArtikel(page = 1) {
    try {
        artikelBody.textContent = 'Memuat data...';

        const params = new URLSearchParams({
            q: currentKeyword,
            page: page
        });

        const response = await fetch(`${API_URL}?${params}`);
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal mengambil data artikel.');
        }

        currentPage = result.pagination.current_page;

        renderArtikel(result.data);
        renderPagination(result.pagination);

    } catch (error) {
        artikelBody.textContent = error.message;
        pagination.replaceChildren();
        info.textContent = '';
    }
}

// Menampilkan daftar artikel dengan textContent.
function renderArtikel(items) {
    artikelBody.replaceChildren();

    if (items.length === 0) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');

        cell.colSpan = 3;
        cell.textContent = 'Data artikel tidak ditemukan.';

        row.appendChild(cell);
        artikelBody.appendChild(row);
        return;
    }

    items.forEach((artikel, index) => {
        const row = document.createElement('tr');

        const no = document.createElement('td');
        no.textContent = (currentPage - 1) * 10 + index + 1;

        const judul = document.createElement('td');
        judul.textContent = artikel.judul;

        const isi = document.createElement('td');
        isi.textContent = artikel.isi;

        row.append(no, judul, isi);
        artikelBody.appendChild(row);
    });
}

// Membuat tombol pagination.
function renderPagination(data) {
    pagination.replaceChildren();

    info.textContent =
        `Halaman ${data.current_page} dari ${data.total_pages} (${data.total} artikel)`;

    if (data.total_pages <= 1) {
        return;
    }

    for (let page = 1; page <= data.total_pages; page++) {
        const button = document.createElement('button');

        button.type = 'button';
        button.textContent = page;
        button.disabled = page === data.current_page;

        button.addEventListener('click', () => {
            loadArtikel(page);
        });

        pagination.appendChild(button);
    }
}

// Pencarian dengan jeda (debounce).
searchInput.addEventListener('input', function () {
    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(() => {
        currentKeyword = searchInput.value.trim();
        loadArtikel(1);
    }, 300);
});

// Memuat artikel saat halaman dibuka.
loadArtikel();
