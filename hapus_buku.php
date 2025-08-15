<?php
require 'koneksi.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];

try {
    $stmt = $conn->prepare('DELETE FROM buku WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['status' => 'success']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus buku']);
}
?>