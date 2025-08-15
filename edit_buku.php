<?php
require 'koneksi.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];
$judul = $data['judul'];
$penulis = $data['penulis'];
$kategori = $data['kategori'];

try {
    $stmt = $conn->prepare('UPDATE buku SET judul = ?, penulis = ?, kategori = ? WHERE id = ?');
    $stmt->execute([$judul, $penulis, $kategori, $id]);
    echo json_encode(['status' => 'success']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate buku']);
}
?>