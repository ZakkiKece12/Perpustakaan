<?php
// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'perpustakaan');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data petugas hari ini dari database
$sql1 = "SELECT * FROM petugas_hari_ini WHERE tanggal = CURDATE()";
$result1 = $conn->query($sql1);

// Ambil data semua petugas dari database
$sql2 = "SELECT * FROM petugas_hari_ini";
$result2 = $conn->query($sql2);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Petugas Hari Ini - Perpustakaan Sekolah XYZ</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS yang sudah ada tetap sama */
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
        /* Tabel List Petugas */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 2rem;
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
        <a href="index2.html" class="logo">
            <i class="fas fa-book-open logo-icon"></i>
            <span class="logo-text">Perpustakaan XYZ</span>
        </a>
        <div class="profile-container">
            <span class="profile-username">John Doe</span>
            <img src="https://2.bp.blogspot.com/-Z2f_rpbGnXs/WpKK4rFuefI/AAAAAAAAAQ0/h4Cm6zcmu_UdJrcXvS6HH3TOg3lBTWIEwCEwYBhgL/s1600/1519398909.png" alt="Profil" class="profile-picture" 
                 onclick="window.location.href='profil.html'">
        </div>
    </header>

    <nav class="sidebar">
        <ul class="nav-menu">
            <li class="nav-item"><a href="index2.html" class="nav-link"><i class="fas fa-home"></i> Beranda</a></li>
            <li class="nav-item"><a href="bukuUser.php" class="nav-link"><i class="fas fa-book"></i> Koleksi Buku</a></li>
            <li class="nav-item"><a href="tentang.php" class="nav-link"><i class="fas fa-info-circle"></i> Tentang</a></li>
            <li class="nav-item"><a href="list_peminjam.php" class="nav-link"><i class="fas fa-list"></i> List Pinjam Buku Siswa</a></li>
            <li class="nav-item"><a href="list_petugas.php" class="nav-link"><i class="fas fa-users"></i> List Petugas Hari Ini</a></li>
        </ul>
    </nav>

    <main>
        <h1>List Petugas Hari Ini</h1>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Petugas</th>
                    <th>Jabatan</th>
                    <th>Shift</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result1->num_rows > 0) {
                    $no = 1;
                    while ($row = $result1->fetch_assoc()) {
                        echo "<tr>
                                <td>{$no}</td>
                                <td>{$row['nama_petugas']}</td>
                                <td>{$row['jabatan']}</td>
                                <td>{$row['shift']}</td>
                                <td>{$row['tanggal']}</td>
                                
                              </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='6'>Tidak ada data petugas hari ini.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </main>

    <main>
        <h1>List Petugas</h1>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Petugas</th>
                    <th>Jabatan</th>
                    <th>Shift</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result2->num_rows > 0) {
                    $no = 1;
                    while ($row = $result2->fetch_assoc()) {
                        echo "<tr>
                                <td>{$no}</td>
                                <td>{$row['nama_petugas']}</td>
                                <td>{$row['jabatan']}</td>
                                <td>{$row['shift']}</td>
                                <td>{$row['tanggal']}</td>
                                
                              </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='6'>Tidak ada data petugas.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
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