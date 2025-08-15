<?php
// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'perpustakaan');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil ID petugas dari URL
$id_petugas = $_GET['id'];

// Hapus data petugas berdasarkan ID
$delete_sql = "DELETE FROM petugas_hari_ini WHERE id_petugas = $id_petugas";

if ($conn->query($delete_sql) === TRUE) {
    echo "<script>alert('Data petugas berhasil dihapus'); window.location.href = 'list_petugasAdmin.php';</script>";
} else {
    echo "Error: " . $delete_sql . "<br>" . $conn->error;
}

$conn->close();
?>