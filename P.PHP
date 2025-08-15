<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        /* Reset CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body Styling */
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        /* Header */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .logo:hover {
            color: #ff6b6b;
        }

        /* Login Container */
        .login-container {
            background: rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            text-align: center;
            width: 300px;
            max-width: 90%; /* Agar responsif */
            animation: fadeIn 1.5s ease-in-out;
            margin-top: 4rem; /* Memberi jarak dari header */
        }

        /* Judul */
        h1 {
            margin-bottom: 1.5rem;
            font-size: 2rem;
            animation: slideIn 1s ease-in-out;
        }

        /* Input Fields */
        input {
            width: 100%;
            padding: 0.8rem;
            margin: 0.5rem 0;
            border: none;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            font-size: 1rem;
            animation: slideIn 1.2s ease-in-out;
        }

        input::placeholder {
            color: #ddd;
        }

        /* Tombol Login dan Daftar */
        button {
            background: #ff6b6b;
            color: #fff;
            border: none;
            padding: 0.8rem;
            font-size: 1rem;
            border-radius: 25px;
            cursor: pointer;
            transition: background 0.3s ease;
            animation: fadeIn 2s ease-in-out;
            width: 100%; /* Tombol memenuhi lebar container */
            margin-top: 0.5rem;
        }

        button:hover {
            background: #ff4757;
        }

        .register-btn {
            background: transparent;
            border: 2px solid #ff6b6b;
            color: #ff6b6b;
        }

        .register-btn:hover {
            background: #ff6b6b;
            color: #fff;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
     <!-- Header dengan Logo -->
     <header>
        <div class="logo" onclick="window.location.href='index.html'">Perpustakaan XYZ</div>
    </header>
    
    <div class="register-container">
        <h1>Daftar Akun</h1>
        <form action="register.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
            <button type="submit">Daftar</button>
        </form>
        <p class="login-link">Sudah punya akun? <a href="login.html">Login disini</a></p>
    </div>
</body>
</html>