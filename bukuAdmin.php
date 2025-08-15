<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - Perpustakaan Sekolah XYZ</title>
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

        .book-collection {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .book-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .book-card:hover {
            transform: translateY(-5px);
        }

        .book-cover {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin: 1rem 0 0.5rem;
        }

        .book-author {
            font-size: 0.9rem;
            color: #666;
        }

        .book-category {
            font-size: 0.8rem;
            color: #3498db;
            margin-top: 0.5rem;
        }

        /* Tombol Edit dan Hapus */
        .book-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
        }

        .book-actions button {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background 0.3s ease;
        }

        .book-actions .edit-btn {
            background: #3498db;
            color: white;
        }

        .book-actions .edit-btn:hover {
            background: #2980b9;
        }

        .book-actions .delete-btn {
            background: #e74c3c;
            color: white;
        }

        .book-actions .delete-btn:hover {
            background: #c0392b;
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
    transition: background 0.3s ease;
}

.btn-tambah:hover {
    background: #219653;
    transform: translateY(-2px);
}
    </style>
</head>
<body>
    <header>
        <a href="index2.html" class="logo">
            <i class="fas fa-book-open logo-icon"></i>
            <span class="logo-text">Perpustakaan XYZ</span>
        </a>
        <div class="auth-buttons">
            <div class="profile-container">
                <span class="profile-username">John Doe</span>
                <img src="https://2.bp.blogspot.com/-Z2f_rpbGnXs/WpKK4rFuefI/AAAAAAAAAQ0/h4Cm6zcmu_UdJrcXvS6HH3TOg3lBTWIEwCEwYBhgL/s1600/1519398909.png" alt="Profil" class="profile-picture" 
                     onclick="window.location.href='profil.html'">
            </div>
        </div>
    </header>

    <nav class="sidebar">
        <ul class="nav-menu">
        <li class="nav-item"><a href="index3.html" class="nav-link"><i class="fas fa-home"></i> Beranda</a></li>
            <li class="nav-item"><a href="bukuAdmin.php" class="nav-link"><i class="fas fa-book"></i> Koleksi Buku</a></li>
            <li class="nav-item"><a href="tentang2.php" class="nav-link"><i class="fas fa-info-circle"></i> Tentang</a></li>
            <!-- Menu Baru -->
            <li class="nav-item"><a href="tambah_pinjamSiswaAdmin.php" class="nav-link"></i> Tambah Peminjaman Siswa</a></li>
            <li class="nav-item"><a href="list_peminjamAdmin.php" class="nav-link"><i class="fas fa-list"></i> List Pinjam Buku Siswa</a></li>
            <li class="nav-item"><a href="list_petugasAdmin.php" class="nav-link"><i class="fas fa-users"></i> List Petugas Hari Ini</a></li>
        </ul>
    </nav>

    <main>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h1>Koleksi Buku</h1>
        <a href="tambah_buku.php" class="btn-tambah">
            <i class="fas fa-plus"></i> Tambah Buku
        </a>
</div>
        <div class="book-collection" id="book-collection">
            <!-- Data buku akan dimuat di sini -->
        </div>
    </main>

    <script>
        // Fungsi untuk mengambil data buku dari database
        async function fetchBooks() {
            try {
                const response = await fetch('ambil_buku.php');
                if (!response.ok) {
                    throw new Error('Gagal mengambil data buku');
                }
                const books = await response.json();
                return books;
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengambil data buku');
                return [];
            }
        }

        // Fungsi untuk menampilkan buku
        function renderBooks(books) {
            const bookCollection = document.getElementById('book-collection');
            bookCollection.innerHTML = '';

            books.forEach(book => {
                const bookCard = document.createElement('div');
                bookCard.className = 'book-card';
                bookCard.innerHTML = `
                    <img src="${book.cover}" alt="Book Cover" class="book-cover">
                    <h2 class="book-title">${book.judul}</h2>
                    <p class="book-author">Penulis: ${book.penulis}</p>
                    <p class="book-category">Kategori: ${book.kategori}</p>
                    <div class="book-actions">
                        <button class="edit-btn" data-id="${book.id}">Edit</button>
                        <button class="delete-btn" data-id="${book.id}">Hapus</button>
                    </div>
                `;
                bookCollection.appendChild(bookCard);
            });

            // Tambahkan event listener untuk tombol edit dan hapus
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', deleteBook);
            });

            document.querySelectorAll('.edit-btn').forEach(button => {
                button.addEventListener('click', editBook);
            });
        }

        // Fungsi untuk hapus buku
        async function deleteBook(event) {
            const bookId = event.target.getAttribute('data-id');
            const confirmDelete = confirm('Apakah Anda yakin ingin menghapus buku ini?');
            if (!confirmDelete) return;

            try {
                const response = await fetch('hapus_buku.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: bookId })
                });
                const result = await response.json();
                if (result.status === 'success') {
                    alert('Buku berhasil dihapus!');
                    loadBooks(); // Muat ulang data buku
                } else {
                    alert('Gagal menghapus buku: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus buku');
            }
        }

        // Fungsi untuk edit buku
        async function editBook(event) {
            const bookId = event.target.getAttribute('data-id');
            const bookCard = event.target.closest('.book-card');
            const title = bookCard.querySelector('.book-title');
            const author = bookCard.querySelector('.book-author');
            const category = bookCard.querySelector('.book-category');

            // Buat input fields
            const titleInput = document.createElement('input');
            titleInput.type = 'text';
            titleInput.value = title.textContent;
            titleInput.className = 'edit-input';

            const authorInput = document.createElement('input');
            authorInput.type = 'text';
            authorInput.value = author.textContent.replace('Penulis: ', '');
            authorInput.className = 'edit-input';

            const categoryInput = document.createElement('input');
            categoryInput.type = 'text';
            categoryInput.value = category.textContent.replace('Kategori: ', '');
            categoryInput.className = 'edit-input';

            // Ganti elemen dengan input
            title.replaceWith(titleInput);
            author.replaceWith(authorInput);
            category.replaceWith(categoryInput);

            // Ubah tombol edit jadi simpan
            const editButton = bookCard.querySelector('.edit-btn');
            editButton.textContent = 'Simpan';
            editButton.classList.add('save-btn');
            editButton.removeEventListener('click', editBook);
            editButton.addEventListener('click', () => saveBook(bookId, titleInput, authorInput, categoryInput));
        }

        // Fungsi untuk simpan perubahan
        async function saveBook(bookId, titleInput, authorInput, categoryInput) {
            try {
                const response = await fetch('edit_buku.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: bookId,
                        judul: titleInput.value,
                        penulis: authorInput.value,
                        kategori: categoryInput.value
                    })
                });
                const result = await response.json();
                if (result.status === 'success') {
                    alert('Buku berhasil diupdate!');
                    loadBooks(); // Muat ulang data buku dari server
                } else {
                    alert('Gagal mengupdate buku: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengupdate buku');
            }
        }

        // Fungsi untuk memuat buku
        async function loadBooks() {
            try {
                const books = await fetchBooks();
                renderBooks(books);
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memuat buku');
            }
        }

        // Muat buku saat halaman dimuat
        loadBooks();
    </script>
</body>
</html>