<?php
// proses_tambah_petugas.php
$conn = new mysqli('localhost', 'root', '', 'perpustakaan');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $conn->real_escape_string($_POST['nama_petugas']);
    $jabatan = $conn->real_escape_string($_POST['jabatan']);
    $shift = $conn->real_escape_string($_POST['shift']);
    $tanggal = $conn->real_escape_string($_POST['tanggal']);

    $sql = "INSERT INTO petugas_hari_ini (nama_petugas, jabatan, shift, tanggal) 
            VALUES ('$nama', '$jabatan', '$shift', '$tanggal')";

    if ($conn->query($sql) === TRUE) {
        header("Location: list_petugasAdmin.php?success=1");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
