<?php
// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'perpustakaan');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Fungsi untuk menghitung denda
function hitungDenda($tenggat_pengembalian) {
    $tanggal_hari_ini = date('Y-m-d');
    if (strtotime($tanggal_hari_ini) > strtotime($tenggat_pengembalian)) {
        $selisih_hari = (strtotime($tanggal_hari_ini) - strtotime($tenggat_pengembalian)) / (60 * 60 * 24);
        return $selisih_hari * 1000; // Denda 1000 per hari
    }
    return 0;
}

// Ambil data peminjaman dari database
$sql = "SELECT * FROM peminjaman";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Peminjam Siswa - Perpustakaan Sekolah XYZ</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
         /* CSS tetap sama seperti sebelumnya */
         * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        /* Header */
        header {
            background: #2c3e50;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .profile-container {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .profile-picture {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid white;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .profile-picture:hover {
            transform: scale(1.1);
        }

        .profile-username {
            color: white;
            font-weight: 500;
            margin-right: 1rem;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            color: white;
            text-decoration: none;
        }

        .logo-icon {
            font-size: 1.8rem;
            color: #3498db;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(45deg, #3498db, #2c3e50);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }


        /* Navigasi */
        .sidebar {
            position: fixed;
            left: 0;
            top: 70px;
            bottom: 0;
            width: 250px;
            background: white;
            padding: 2rem 1rem;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            transform: translateX(-100%);
            animation: slideIn 0.5s forwards 0.3s;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-item {
            margin: 1rem 0;
            transform: translateX(-20px);
            opacity: 0;
            animation: slideRight 0.5s forwards;
        }

        .nav-item:nth-child(1) { animation-delay: 0.4s; }
        .nav-item:nth-child(2) { animation-delay: 0.5s; }
        .nav-item:nth-child(3) { animation-delay: 0.6s; }
        .nav-item:nth-child(4) { animation-delay: 0.7s; }
        .nav-item:nth-child(5) { animation-delay: 0.8s; }
        .nav-item:nth-child(6) { animation-delay: 0.9s; }

        .nav-link {
            text-decoration: none;
            color: #34495e;
            font-weight: 500;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
            display: block;
        }

        .nav-link:hover {
            background: #3498db;
            color: white;
            transform: translateX(10px);
        }

        /* Konten Utama */
        main {
            margin-left: 250px;
            margin-top: 70px;
            padding: 2rem;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #3498db;
            color: white;
        }

        tr:hover {
            background: #f1f1f1;
        }

        /* Animasi */
        @keyframes slideIn {
            to {
                transform: translateX(0);
            }
        }

        @keyframes slideRight {
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Responsif */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            main {
                margin-left: 200px;
            }
        }
        /* Tambahan CSS untuk tombol aksi */
        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-edit, .btn-hapus {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
        }

        .btn-edit {
            background: #3498db;
            color: white;
            border: 1px solid #2980b9;
        }

        .btn-hapus {
            background: #e74c3c;
            color: white;
            border: 1px solid #c0392b;
        }

        .btn-edit:hover {
            background: #2980b9;
            transform: translateY(-1px);
        }

        .btn-hapus:hover {
            background: #c0392b;
            transform: translateY(-1px);
        }

    </style>
</head>
<body>
    <header>
        <a href="index3.html" class="logo">
            <i class="fas fa-book-open logo-icon"></i>
            <span class="logo-text">Perpustakaan XYZ</span>
        </a>
        <div class="profile-container">
            <span class="profile-username">Akbar Dev</span>
            <img src="https://th.bing.com/th/id/OIP.piKOJai79DEOjDejgjEbRwHaH5?w=197&h=210&c=7&r=0&o=5&dpr=1.3&pid=1.7" alt="Profil" class="profile-picture" 
                 onclick="window.location.href='profil2.php'">
        </div>
    </header>

    <nav class="sidebar">
        <ul class="nav-menu">
            <li class="nav-item"><a href="index3.html" class="nav-link"><i class="fas fa-home"></i> Beranda</a></li>
            <li class="nav-item"><a href="bukuAdmin.php" class="nav-link"><i class="fas fa-book"></i> Koleksi Buku</a></li>
            <li class="nav-item"><a href="tentang2.php" class="nav-link"><i class="fas fa-info-circle"></i> Tentang</a></li>
            <li class="nav-item"><a href="tambah_pinjamSiswaAdmin.php" class="nav-link"></i> Tambah Peminjaman Siswa</a></li>
            <li class="nav-item"><a href="list_peminjamAdmin.php" class="nav-link"><i class="fas fa-list"></i> List Pinjam Buku Siswa</a></li>
            <li class="nav-item"><a href="list_petugasAdmin.php" class="nav-link"><i class="fas fa-users"></i> List Petugas Hari Ini</a></li>
        </ul>
    </nav>

    <main>
        <h1>List Peminjam Buku Siswa</h1>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tenggat Pengembalian</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
if ($result->num_rows > 0) {
    $no = 1;
    while ($row = $result->fetch_assoc()) {
        $denda = hitungDenda($row['tenggat_pengembalian']);
        echo "<tr>
                <td>{$no}</td>
                <td>{$row['nama_siswa']}</td>
                <td>{$row['kelas']}</td>
                <td>{$row['judul_buku']}</td>
                <td>{$row['tanggal_pinjam']}</td>
                <td>{$row['tenggat_pengembalian']}</td>
                <td>{$row['status']}</td>
                <td>Rp " . number_format($denda, 0, ',', '.') . "</td>
                <td>
                    <div class='action-buttons'>
                        <a href='edit.php?id={$row['id']}' class='btn-edit'>
                            <i class='fas fa-edit'></i>
                            Edit
                        </a>
                        <a href='delete.php?id={$row['id']}' class='btn-hapus' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">
                            <i class='fas fa-trash'></i>
                            Hapus
                        </a>
                        
                    </div>
                </td>
              </tr>";
        $no++;
    }
} else {
    echo "<tr><td colspan='9'>Tidak ada data peminjaman.</td></tr>";
}
$conn->close();
?>
            </tbody>
        </table>
    </main>

    <script>
        // Animasi saat scroll untuk info card (unchanged)
    </script>
</body>
</html>