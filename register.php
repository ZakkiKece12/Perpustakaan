<?php
session_start();

// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'auth_system');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Jika form di-submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validasi input
    $errors = [];

    // 1. Cek apakah semua field diisi
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "Semua field harus diisi!";
    }

    // 2. Cek kesamaan password dan confirm password
    if ($password !== $confirm_password) {
        $errors[] = "Password dan konfirmasi password tidak cocok!";
    }

    // 3. Cek format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid!";
    }

    // 4. Cek apakah username atau email sudah terdaftar
    if (empty($errors)) {
        $check_user = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $check_user->bind_param("ss", $username, $email);
        $check_user->execute();
        $result = $check_user->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "Username atau email sudah terdaftar!";
        }
    }

    // Jika tidak ada error, simpan data ke database
    if (empty($errors)) {
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $password);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
            header("Location: login.html");
            exit();
        } else {
            $errors[] = "Terjadi kesalahan saat menyimpan data.";
        }
    }

    // Simpan error ke session
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: register.html");
        exit();
    }
}
?>