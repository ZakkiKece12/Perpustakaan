<?php
require 'koneksi.php';

// Ambil data JSON dari request
$data = json_decode(file_get_contents("php://input"), true);

// Pastikan semua data yang diperlukan dikirim
if (isset($data['judul'], $data['penulis'], $data['kategori'], $data['cover'])) {
    $judul = $conn->real_escape_string($data['judul']);
    $penulis = $conn->real_escape_string($data['penulis']);
    $kategori = $conn->real_escape_string($data['kategori']);
    $cover = $conn->real_escape_string($data['cover']);

    // Query untuk menyimpan data ke database
    $sql = "INSERT INTO buku (judul, penulis, kategori, cover) VALUES ('$judul', '$penulis', '$kategori', '$cover')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal menyimpan data: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
}

// Tutup koneksi
$conn->close();
?>

?>