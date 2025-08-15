<?php
// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'perpustakaan');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil ID peminjaman dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus data peminjaman berdasarkan ID
    $delete_sql = "DELETE FROM peminjaman WHERE id = $id";

    if ($conn->query($delete_sql) === TRUE) {
        echo "<script>alert('Data peminjaman berhasil dihapus'); window.location.href = 'list_peminjamAdmin.php';</script>";
    } else {
        echo "Error: " . $delete_sql . "<br>" . $conn->error;
    }
} else {
    echo "<script>alert('ID tidak valid'); window.location.href = 'list_peminjamAdmin.php';</script>";
}

$conn->close();
?>