<?php
require_once __DIR__ . '/../class/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = new database();

    $keyword = trim($_GET['q'] ?? '');
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $perPage = 10;

    $page = ($page && $page > 0) ? $page : 1;
    $offset = ($page - 1) * $perPage;

    $total = $db->countArticlesByKeyword($keyword);
    $items = $db->getArticlesPaginated($keyword, $perPage, $offset);
    $totalPages = (int) ceil($total / $perPage);

    $db->close();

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
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ]);
}