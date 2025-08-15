<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - Perpustakaan Sekolah XYZ</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* [Styles tetap sama sampai bagian .role-badge] */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        /* Header Utama */
        .main-header {
            background: #2c3e50;
            padding: 1rem 2rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        /* Header Profil */
        .profile-header {
            background: #2c3e50;
            padding: 100px 0 60px;
            text-align: center;
            position: relative;
            margin-top: 60px;
        }

        .profile-picture {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid white;
            object-fit: cover;
            position: absolute;
            left: 50%;
            bottom: -60px;
            transform: translateX(-50%);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        /* Konten Utama */
        main {
            padding: 2rem;
            max-width: 800px;
            margin: 100px auto 0;
        }

        .profile-info {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        h1 {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .role-badge {
            background: #3498db;
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 1.5rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .info-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #3498db;
        }

        .info-card i {
            font-size: 1.2rem;
            color: #3498db;
            margin-bottom: 0.8rem;
            display: block;
        }

        .info-card h3 {
            font-size: 1.1rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .info-card p {
            font-size: 0.95rem;
            color: #6c757d;
            line-height: 1.5;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .main-header {
                padding: 1rem;
            }
            
            .logo-text {
                font-size: 1.3rem;
            }
            
            .profile-header {
                padding: 80px 0 50px;
            }
            
            .profile-picture {
                width: 100px;
                height: 100px;
            }
        }
        .role-badge {
            background: #27ae60; /* Ubah warna menjadi hijau */
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 1.5rem;
        }

        /* [Styles lainnya tetap sama] */
    </style>
</head>
<body>
    <!-- Header Utama -->
    <header class="main-header">
        <a href="index3.html" class="logo">
            <i class="fas fa-book-open logo-icon"></i>
            <span class="logo-text">Perpustakaan XYZ</span>
        </a>
    </header>

    <!-- Header Profil -->
    <div class="profile-header">
        <img src="https://th.bing.com/th/id/OIP.piKOJai79DEOjDejgjEbRwHaH5?w=197&h=210&c=7&r=0&o=5&dpr=1.3&pid=1.7" 
             alt="Profil Admin" 
             class="profile-picture">
    </div>

    <!-- Konten Utama -->
    <main>
        <div class="profile-info">
            <h1>Akbar Dev</h1>
            <div class="role-badge">Kepala Perpustakaan</div>
            
            <div class="info-grid">
                <div class="info-card">
                    <i class="fas fa-id-badge"></i>
                    <h3>Informasi Pegawai</h3>
                    <p>ID Admin: LIB-ADM-001<br>
                    Jabatan: Kepala Perpustakaan<br>
                    Departemen: Sumber Daya Pendidikan</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Kontak Resmi</h3>
                    <p>admin@perpustakaanxyz.sch.id<br>
                    +62 234 5678 901<br>
                    Ekstensi: 123</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-building"></i>
                    <h3>Lokasi Kantor</h3>
                    <p>Gedung Perpustakaan Lantai 2<br>
                    Ruang Kerja: A201<br>
                    Jam Kerja: 07.30 - 16.00 WIB</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-user-shield"></i>
                    <h3>Hak Akses</h3>
                    <p>Level Akses: Super Admin<br>
                    Sistem Terdaftar sejak:<br>
                    1 Januari 2020</p>
                </div>
            </div>

            <div class="info-grid" style="margin-top: 2rem;">
                <div class="info-card">
                    <i class="fas fa-tasks"></i>
                    <h3>Tugas & Tanggung Jawab</h3>
                    <p>- Manajemen koleksi perpustakaan<br>
                       - Supervisi staf perpustakaan<br>
                       - Pengembangan sistem informasi</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-key"></i>
                    <h3>Keamanan Sistem</h3>
                    <p>Terakhir ganti password:<br>
                    15 Mei 2024<br>
                    Verifikasi 2 faktor: Aktif</p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>