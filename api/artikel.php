<?php

session_start();

require_once __DIR__ . '/../class/Database.php';

// Mengatur format respons menjadi JSON
header('Content-Type: application/json; charset=utf-8');

// Memeriksa metode HTTP
$method = $_SERVER['REQUEST_METHOD'];

try {

    $db = new Database();

    // =====================================
    // METHOD GET: Mengambil data artikel
    // =====================================
    if ($method === 'GET') {

        $data = $db->getAllArtikel();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // =====================================
    // METHOD POST: Menambahkan artikel
    // =====================================
    if ($method === 'POST') {

        // Memastikan pengguna sudah login
        if (!isset($_SESSION['user'])) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ]);

            exit;
        }

        // Memvalidasi token CSRF
        $csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $csrfToken)
        ) {
            http_response_code(403);

            echo json_encode([
                'success' => false,
                'message' => 'Token CSRF tidak valid.'
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        // Membaca data JSON dari request
        $input = json_decode(file_get_contents('php://input'), true);

        // Memvalidasi input
        $judul = is_array($input) && is_string($input['judul'] ?? null)
            ? trim($input['judul'])
            : '';
        $isi = is_array($input) && is_string($input['isi'] ?? null)
            ? trim($input['isi'])
            : '';

        if ($judul === '' || $isi === '') {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi artikel wajib diisi.'
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        // Menyimpan artikel ke database
        $id = $db->insertArtikel($judul, $isi);

        if ($id) {
            http_response_code(201);

            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan.',
                'data' => [
                    'id' => $id,
                    'judul' => $judul,
                    'isi' => $isi
                ]
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Artikel gagal disimpan.'
        ]);

        exit;
    }

    // =====================================
    // METHOD LAIN: Tidak diizinkan
    // =====================================
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan.'
    ]);
} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server.'
    ], JSON_UNESCAPED_UNICODE);
}
