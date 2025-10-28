<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Hanya metode POST yang diizinkan.']);
    exit;
}

if (!isset($_FILES['gambar'])) {
    http_response_code(400);
    echo json_encode(['error' => 'File gambar tidak ditemukan.']);
    exit;
}

$upload_dir = 'uploads/';
$filename = time() . '_' . basename($_FILES['gambar']['name']);
$target_path = $upload_dir . $filename;

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path)) {
    echo json_encode(['success' => true, 'path' => $target_path]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Gagal mengupload gambar.']);
}
