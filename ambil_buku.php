<?php
require 'koneksi.php';

header('Content-Type: application/json');

try {
    $stmt = $conn->query('SELECT * FROM buku');
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($books);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mengambil data buku']);
}
?>