<?php

session_start();

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

// Pastikan pengguna sudah login.
if (!isset($_SESSION['user'])) {
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Silakan login terlebih dahulu.'
    ]);

    exit;
}

try {
    // Membuat koneksi database.
    $db = new Database();
    $conn = $db->getConnection();

    // Mengambil parameter pencarian dan halaman.
    $keyword = trim($_GET['q'] ?? '');
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

    $perPage = 10;
    $page = ($page && $page > 0) ? $page : 1;
    $offset = ($page - 1) * $perPage;

    $like = '%' . $keyword . '%';

    // Menghitung jumlah artikel yang sesuai.
    $countSql = "SELECT COUNT(*) AS total
                 FROM artikel
                 WHERE judul LIKE ?";

    $countStmt = $conn->prepare($countSql);
    $countStmt->bind_param("s", $like);
    $countStmt->execute();

    $countResult = $countStmt->get_result();
    $total = (int) $countResult->fetch_assoc()['total'];

    $countStmt->close();

    // Mengambil artikel sesuai halaman.
    $dataSql = "SELECT id, judul, isi
                FROM artikel
                WHERE judul LIKE ?
                ORDER BY id DESC
                LIMIT ? OFFSET ?";

    $dataStmt = $conn->prepare($dataSql);
    $dataStmt->bind_param("sii", $like, $perPage, $offset);
    $dataStmt->execute();

    $result = $dataStmt->get_result();

    $items = [];

    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }

    $dataStmt->close();

    // Menghitung jumlah halaman.
    $totalPages = (int) ceil($total / $perPage);

    // Mengirim respons JSON.
    echo json_encode([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);

    error_log($e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ]);
}
