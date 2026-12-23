<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../class/database.php';

header('Content-Type: application/json; charset=utf-8');

// Membuat token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {

    $db = new Database();
    $method = $_SERVER['REQUEST_METHOD'];

    // =========================
    // METHOD GET
    // =========================
    if ($method === 'GET') {

        $data = $db->getAllArticles();

        echo json_encode([
            'success' => true,
            'data' => $data,
            'csrf_token' => $_SESSION['csrf_token']
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // =========================
    // AUTENTIKASI
    // =========================
    if (!isset($_SESSION['user'])) {

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);

        exit;
    }

    // =========================
    // VALIDASI CSRF
    // =========================
    $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrf)) {

        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Token CSRF tidak valid'
        ]);

        exit;
    }

    // =========================
    // METHOD POST
    // =========================
    if ($method === 'POST') {

        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);
            exit;
        }

        $judul = isset($input['judul']) && is_string($input['judul']) ? trim($input['judul']) : '';
        $isi = isset($input['isi']) && is_string($input['isi']) ? trim($input['isi']) : '';
        $tagInput = $input['tag'] ?? '';
        $tag = is_string($tagInput) ? trim($tagInput) : '';
        $kategori = isset($input['kategori']) && is_string($input['kategori'])
            ? trim($input['kategori'])
            : '';
        $status = isset($input['status']) && is_string($input['status']) ? $input['status'] : '';

        if (
            $judul === '' || $isi === '' || $kategori === '' || !is_string($tagInput) ||
            !in_array($status, ['Draft', 'Terbit'], true)
        ) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Judul, isi, kategori, tag, atau status tidak valid'
            ]);

            exit;
        }

        if ($db->insertArticle($judul, $kategori, $status, $tag, $isi)) {

            http_response_code(201);

            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan'
            ]);

        } else {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ]);
        }

        exit;
    }

    // =========================
    // VALIDASI ID UNTUK PUT,
    // PATCH DAN DELETE
    // =========================
    if (in_array($method, ['PUT', 'PATCH', 'DELETE'])) {

        $id = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'ID artikel tidak valid'
            ]);

            exit;
        }

        // Memastikan artikel tersedia
        $artikel = $db->getArticleById($id);

        if (!$artikel) {

            http_response_code(404);

            echo json_encode([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ]);

            exit;
        }
    }

    // =========================
    // METHOD PUT
    // Mengubah seluruh data
    // =========================
    if ($method === 'PUT') {

        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);
            exit;
        }

        $judul = isset($input['judul']) && is_string($input['judul']) ? trim($input['judul']) : '';
        $isi = isset($input['isi']) && is_string($input['isi']) ? trim($input['isi']) : '';
        $tagInput = $input['tag'] ?? '';
        $tag = is_string($tagInput) ? trim($tagInput) : '';
        $kategori = isset($input['kategori']) && is_string($input['kategori'])
            ? trim($input['kategori'])
            : '';
        $status = isset($input['status']) && is_string($input['status']) ? $input['status'] : '';

        if (
            $judul === '' || $isi === '' || $kategori === '' || !is_string($tagInput) ||
            !in_array($status, ['Draft', 'Terbit'], true)
        ) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Judul, isi, kategori, tag, atau status tidak valid'
            ]);

            exit;
        }

        if ($db->updateArticle($id, $judul, $kategori, $status, $tag, $isi)) {

            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil diperbarui'
            ]);

        } else {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Gagal memperbarui artikel'
            ]);
        }

        exit;
    }

    // =========================
    // METHOD PATCH
    // Mengubah sebagian data
    // =========================
    if ($method === 'PATCH') {

        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);
            exit;
        }

        if (
            !array_key_exists('judul', $input) &&
            !array_key_exists('isi', $input) &&
            !array_key_exists('kategori', $input) &&
            !array_key_exists('status', $input) &&
            !array_key_exists('tag', $input)
        ) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Tidak ada data yang diperbarui'
            ]);

            exit;
        }

        $judul = $artikel['judul'];
        if (array_key_exists('judul', $input)) {
            if (!is_string($input['judul'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Judul tidak valid']);
                exit;
            }
            $judul = trim($input['judul']);
        }

        $isi = $artikel['isi'];
        if (array_key_exists('isi', $input)) {
            if (!is_string($input['isi'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Isi artikel tidak valid']);
                exit;
            }
            $isi = trim($input['isi']);
        }

        $kategori = $artikel['kategori'];
        if (array_key_exists('kategori', $input)) {
            if (!is_string($input['kategori'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Kategori tidak valid']);
                exit;
            }
            $kategori = trim($input['kategori']);
            if ($kategori === '') {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Kategori tidak boleh kosong']);
                exit;
            }
        }

        $status = $artikel['status'];
        if (array_key_exists('status', $input)) {
            if (!is_string($input['status']) || !in_array($input['status'], ['Draft', 'Terbit'], true)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Status artikel tidak valid']);
                exit;
            }
            $status = $input['status'];
        }

        $tag = $artikel['tag'];
        if (array_key_exists('tag', $input)) {
            if (!is_string($input['tag'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Tag artikel tidak valid']);
                exit;
            }
            $tag = trim($input['tag']);
        }

        if ($judul === '' || $isi === '') {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Data artikel tidak boleh kosong'
            ]);

            exit;
        }

        if ($db->updateArticle($id, $judul, $kategori, $status, $tag, $isi)) {

            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil diperbarui'
            ]);

        } else {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Gagal memperbarui artikel'
            ]);
        }

        exit;
    }

    // =========================
    // METHOD DELETE
    // Menghapus artikel
    // =========================
    if ($method === 'DELETE') {

        if ($db->deleteArticle($id)) {

            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil dihapus'
            ]);

        } else {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Gagal menghapus artikel'
            ]);
        }

        exit;
    }

    // =========================
    // METHOD TIDAK DIDUKUNG
    // =========================
    http_response_code(405);

    header('Allow: GET, POST, PUT, PATCH, DELETE');

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}