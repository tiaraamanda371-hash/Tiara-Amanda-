<!DOCTYPE html>
<html>
<head>
    <title>Profil Kami</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* ==== Gaya khusus untuk halaman profil ==== */
        body {
            background-color: #faf8f3;
        }

        header img {
            width: 100%;
        }

        .profil-banner {
            background: linear-gradient(135deg, #e1dfd5, #f5f2ea);
            text-align: center;
            padding: 40px 0;
            border-bottom: 3px solid #c4b98b;
        }

        .profil-banner h2 {
            color: #6d4c41;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .profil-banner p {
            color: #5c5c5c;
            font-size: 18px;
        }

        .profil-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 40px;
            padding: 40px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .profil-container img {
            width: 300px;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
        }

        .profil-text {
            flex: 1;
            font-size: 17px;
            line-height: 1.6;
            color: #333;
        }

        .profil-text h3 {
            color: #5a4633;
            margin-bottom: 10px;
        }

        .profil-text p {
            margin-bottom: 10px;
            text-align: justify;
        }

        /* Tombol kembali */
        .bottom-center {
            text-align: center;
            margin: 30px 0;
        }

        .bottom-center a {
            background-color: #d4b483;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.3s;
        }

        .bottom-center a:hover {
            background-color: #a17b4a;
        }

        /* Footer hover */
        footer a:hover {
            color: #ffeb99;
        }
    </style>
</head>
<body>
    <div id="wrapper">
        <div id="container">
            <header><img src="assets/images/Header.jpg" alt="Header"></header>

            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="artikel.php">Artikel</a></li>
                    <li><a href="#" class="active">Profil</a>
                        <ul class="submenu">
                            <li><a href="hubungikami.php">Hub Kami</a></li>
                            <li><a href="profil.php">Tentang Kami</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <!-- Bagian banner -->
            <section class="profil-banner">
                <h2>Profil Kami</h2>
                <p>Berkenalan lebih dekat dengan tim dan visi kami.</p>
            </section>

            <!-- Isi profil -->
            <section class="profil-container">
                <img src="assets/images/Header.jpg" alt="Tim Kami">
                <div class="profil-text">
                    <h3>Tentang Kami</h3>
                    <p>
                        Website ini dikembangkan sebagai media pembelajaran dan sumber informasi
                        tentang pengembangan web, desain, serta teknologi informasi. Kami berfokus
                        untuk membantu mahasiswa, pelajar, dan masyarakat umum dalam memahami
                        dasar-dasar web development dengan pendekatan yang sederhana dan praktis.
                    </p>
                    <p>
                        Dengan semangat <strong>"Belajar Bersama Tiara"</strong>, kami ingin
                        menciptakan ruang belajar yang ramah, inspiratif, dan mudah diakses oleh semua kalangan.
                        Kami percaya bahwa berbagi ilmu adalah langkah awal menuju kemajuan bersama.
                    </p>
                    <p>
                        Terima kasih telah mengunjungi situs kami. Jangan ragu untuk menjelajahi artikel,
                        tutorial, dan layanan lain yang telah kami sediakan.
                    </p>
                </div>
            </section>

            <!-- Tombol kembali -->
            <div class="bottom-center">
                <a href="index.php">← Kembali ke Beranda</a>
            </div>

            <!-- Footer -->
            <footer>
                <div id="column">
                    <h2>LAYANAN</h2>
                    E-Mail<br>
                    E-Learning <br>
                    E-Jurnal<br>
                    Digital Library<br>
                    Portal SIA<br>
                    SI-Selma<br>
                    SI-Dahlia
                </div>

                <div id="column">
                    <h2>Business Hour</h2>
                    Silahkan hubungi pesbangnis UINSU telp 064123123 pada
                    jam kerja atau email <a href="#">pusbangnis@uinsu.ac.id</a>
                </div>

                <div id="column">
                    <h2>Head Office</h2>
                    Jl. Willem Iskandar, Pasar V, Medan Estate<br>
                    Tel : +62-61-6615683<br>
                    Email : humas@uinsu.ac.id
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
