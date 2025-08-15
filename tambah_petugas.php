<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Petugas - Perpustakaan XYZ</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Gunakan CSS yang sama dengan halaman list */
        /* ... (copy semua CSS dari halaman list_petugasAdmin.php) ... */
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
        .btn-tambah {
    background: #27ae60;
    color: white;
    padding: 0.8rem 1.5rem;
    border-radius: 25px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.btn-tambah:hover {
    background: #219653;
    transform: translateY(-2px);
    box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
}

.btn-tambah:active {
    transform: translateY(0);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
        /* Tambahan style untuk form */
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 2rem auto;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52,152,219,0.1);
        }

        .btn-submit {
            background: #27ae60;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
            width: 100%;
        }

        .btn-submit:hover {
            background: #219653;
            transform: translateY(-2px);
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
            <img src="https://th.bing.com/th/id/OIP.piKOJai79DEOjDejgjEbRwHaH5?w=197&h=210&c=7&r=0&o=5&dpr=1.3&pid=1.7" 
                 alt="Profil" 
                 class="profile-picture" 
                 onclick="window.location.href='profil2.php'">
        </div>
    </header>

    <nav class="sidebar">
        <ul class="nav-menu">
            <li class="nav-item"><a href="index3.html" class="nav-link"><i class="fas fa-home"></i> Beranda</a></li>
            <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-book"></i> Koleksi Buku</a></li>
            <li class="nav-item"><a href="tentang2.php" class="nav-link"><i class="fas fa-info-circle"></i> Tentang</a></li>
            <li class="nav-item"><a href="tambah_pinjamSiswaAdmin.php" class="nav-link"></i> Tambah Peminjaman Siswa</a></li>
            <li class="nav-item"><a href="list_peminjamAdmin.php" class="nav-link"><i class="fas fa-list"></i> List Pinjam Buku Siswa</a></li>
            <li class="nav-item"><a href="list_petugasAdmin.php" class="nav-link"><i class="fas fa-users"></i> List Petugas Hari Ini</a></li>
        </ul>
    </nav>

    <main>
        <div class="form-container">
            <h2 style="margin-bottom: 2rem; color: #2c3e50;">Tambah Petugas Baru</h2>
            <form action="proses_tambah_petugas.php" method="POST">
                <div class="form-group">
                    <label for="nama_petugas">Nama Petugas:</label>
                    <input type="text" id="nama_petugas" name="nama_petugas" required>
                </div>

                <div class="form-group">
                    <label for="jabatan">Jabatan:</label>
                    <select id="jabatan" name="jabatan" required>
                        <option value="">Pilih Jabatan</option>
                        <option value="Pustakawan">Pustakawan</option>
                        <option value="Koordinator Shift">Koordinator Shift</option>
                        <option value="Staff Administrasi">Staff Administrasi</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="shift">Shift:</label>
                    <select id="shift" name="shift" required>
                        <option value="">Pilih Shift</option>
                        <option value="Pagi (07.00-12.00)">Pagi (07.00-12.00)</option>
                        <option value="Siang (12.00-17.00)">Siang (12.00-17.00)</option>
                        <option value="Malam (17.00-21.00)">Malam (17.00-21.00)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal:</label>
                    <input type="date" id="tanggal" name="tanggal" required 
                           value="<?php echo date('Y-m-d'); ?>">
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Simpan Data
                </button>
            </form>
        </div>
    </main>

    <script>
        // Script untuk validasi client-side
        document.querySelector('form').addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validasi semua field
            document.querySelectorAll('input, select').forEach(element => {
                if (!element.value.trim()) {
                    isValid = false;
                    element.style.borderColor = '#e74c3c';
                } else {
                    element.style.borderColor = '#ddd';
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Silakan lengkapi semua field yang wajib diisi!');
            }
        });
    </script>
</body>
</html>