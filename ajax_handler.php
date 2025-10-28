<?php
require_once 'config.php';

if (!isset($_GET['type'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Parameter type diperlukan.']);
    exit;
}

$type = $_GET['type'];

header('Content-Type: application/json');

switch ($type) {
    case 'search_promo':
        $keyword = $_GET['keyword'] ?? '';
        $stmt = $conn->prepare("SELECT * FROM tb_promo WHERE judul_promo LIKE CONCAT('%', ?, '%') ORDER BY created_at DESC");
        $stmt->bind_param("s", $keyword);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        echo json_encode($data);
        break;

    case 'search_menu':
        $keyword = $_GET['keyword'] ?? '';
        $stmt = $conn->prepare("SELECT * FROM tb_menu WHERE nama_menu LIKE CONCAT('%', ?, '%') ORDER BY created_at DESC");
        $stmt->bind_param("s", $keyword);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        echo json_encode($data);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Type tidak dikenali.']);
        break;
}
