<?php
// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'perpustakaan');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Proses form tambah peminjaman
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_siswa = $conn->real_escape_string($_POST['nama_siswa']);
    $kelas = $conn->real_escape_string($_POST['kelas']);
    $judul_buku = $conn->real_escape_string($_POST['judul_buku']);
    $tanggal_pinjam = $conn->real_escape_string($_POST['tanggal_pinjam']);
    $tanggal_kembali = $conn->real_escape_string($_POST['tenggat_pengembalian']);

    $sql = "INSERT INTO peminjaman (nama_siswa, kelas, judul_buku, tanggal_pinjam, tenggat_pengembalian) 
            VALUES ('$nama_siswa', '$kelas', '$judul_buku', '$tanggal_pinjam', '$tanggal_kembali')";

    if ($conn->query($sql)) {
        echo "<script>alert('Data peminjaman berhasil ditambahkan!');</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data peminjaman.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman Siswa - Perpustakaan Sekolah XYZ</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS yang sudah ada tetap sama */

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

        /* Login/Register */
        .auth-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.5rem 1.5rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        .btn-login {
            background: #3498db;
            color: white;
        }

        .btn-register {
            background: #e74c3c;
            color: white;
        }

        /* Konten Utama */
        main {
            margin-left: 250px;
            margin-top: 70px;
            padding: 2rem;
        }

        .hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://source.unsplash.com/random/1200x800?library');
            background-size: cover;
            height: 400px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .heroes {
            text-align: center;
        }
        .info-section {
            margin-top: 3rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .info-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .info-card:hover {
            transform: translateY(-5px);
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
        .logout-btn {
            background: #ff6b6b;
            color: #fff;
            border: none;
            padding: 0.8rem 2rem;
            font-size: 1rem;
            border-radius: 25px;
            cursor: pointer;
            transition: background 0.3s ease;
            animation: fadeIn 2s ease-in-out;
        }

        .logout-btn:hover {
            background: #ff4757;
        }
        /* Form Tambah Peminjaman */
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 2rem auto;
        }

        .form-container h2 {
            font-size: 1.8rem;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #34495e;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #3498db;
            outline: none;
        }

        .btn-submit {
            background: #3498db;
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
        }

        .btn-submit:hover {
            background: #2980b9;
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
            <li class="nav-item"><a href="tambah_pinjamSiswa.php" class="nav-link"></i> Tambah Peminjaman Siswa</a></li>
            <li class="nav-item"><a href="list_peminjamAdmin.php" class="nav-link"><i class="fas fa-list"></i> List Pinjam Buku Siswa</a></li>
            <li class="nav-item"><a href="list_petugasAdmin.php" class="nav-link"><i class="fas fa-users"></i> List Petugas Hari Ini</a></li>
        </ul>
    </nav>

    <main>
        <div class="form-container">
            <h2>Tambah Peminjaman Siswa</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama_siswa">Nama Siswa</label>
                    <input type="text" id="nama_siswa" name="nama_siswa" required>
                </div>
                <div class="form-group">
                    <label for="kelas">Kelas</label>
                    <input type="text" id="kelas" name="kelas" required>
                </div>
                <div class="form-group">
                    <label for="judul_buku">Judul Buku</label>
                    <input type="text" id="judul_buku" name="judul_buku" required>
                </div>
                <div class="form-group">
                    <label for="tanggal_pinjam">Tanggal Pinjam</label>
                    <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required>
                </div>
                <div class="form-group">
                    <label for="tanggal_kembali">Tanggal Kembali</label>
                    <input type="date" id="tanggal_kembali" name="tanggal_kembali" required>
                </div>
                <button type="submit" class="btn-submit">Tambah Peminjaman</button>
            </form>
        </div>
    </main>

    <script>
        // Animasi saat scroll untuk info card
        const cards = document.querySelectorAll('.info-card');
        
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    entry.target.style.opacity = 1;
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        });

        cards.forEach(card => {
            card.style.opacity = 0;
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.5s ease-out';
            observer.observe(card);
        });
    </script>
</body>
</html>