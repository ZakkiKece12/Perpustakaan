<?php
// Pastikan file koneksi.php di-require dengan benar
require 'koneksi.php';

// Debugging: Cek apakah koneksi berhasil
if (!$conn) {
    die("Koneksi database gagal!");
}

// Proses form tambah buku
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $kategori = $_POST['kategori'];
    $cover = $_FILES['cover'];

    // Validasi file
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $fileType = mime_content_type($cover['tmp_name']);

    if (!in_array($fileType, $allowedTypes)) {
        $error = "Hanya file JPG, PNG, atau GIF yang diizinkan!";
    } else {
        // Simpan file ke folder uploads
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid() . '_' . basename($cover['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($cover['tmp_name'], $targetPath)) {
            // Simpan ke database
            $stmt = $conn->prepare("INSERT INTO buku (judul, penulis, kategori, cover) VALUES (:judul, :penulis, :kategori, :cover)");
            if (!$stmt) {
                die("Error prepare statement: " . $conn->errorInfo()[2]);
            }

            // Bind parameter menggunakan bindValue()
            $stmt->bindValue(':judul', $judul, PDO::PARAM_STR);
            $stmt->bindValue(':penulis', $penulis, PDO::PARAM_STR);
            $stmt->bindValue(':kategori', $kategori, PDO::PARAM_STR);
            $stmt->bindValue(':cover', $targetPath, PDO::PARAM_STR);

            if ($stmt->execute()) {
                // Redirect ke index.php setelah berhasil
                header("Location: bukuAdmin.php?success=1");
                exit();
            } else {
                $error = "Gagal menyimpan data: " . $stmt->errorInfo()[2];
            }
        } else {
            $error = "Gagal mengupload file!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS Global */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            max-width: 600px;
            width: 100%;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: #2c3e50;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #34495e;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="file"]:focus {
            border-color: #3498db;
            outline: none;
        }

        button {
            width: 100%;
            padding: 0.8rem;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #2980b9;
        }

        .message {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 5px;
            text-align: center;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 1rem;
            color: #3498db;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Buku Baru</h2>

        <?php if (isset($error)): ?>
            <div class="message error"><?= $error ?></div>
        <?php endif; ?>

        <form action="tambah_buku.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="judul">Judul Buku:</label>
                <input type="text" id="judul" name="judul" required>
            </div>

            <div class="form-group">
                <label for="penulis">Penulis:</label>
                <input type="text" id="penulis" name="penulis" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori:</label>
                <input type="text" id="kategori" name="kategori" required>
            </div>

            <div class="form-group">
                <label for="cover">Cover Buku:</label>
                <input type="file" id="cover" name="cover" accept="image/*" required>
            </div>

            <button type="submit">Simpan Buku</button>
        </form>

        <a href="bukuAdmin.php" class="back-link">Kembali ke Halaman Utama</a>
    </div>
</body>
</html>