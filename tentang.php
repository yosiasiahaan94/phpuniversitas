<html>
<head>
    <title>Tentang</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #2e1065 0%, #5b21b6 45%, #933ed9 100%);
            background-attachment: fixed;
        }

        /* ===== NAVBAR ===== */
        .container2 {
            background: linear-gradient(90deg, #933ed9, #7c3aed);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
        }

        ul {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
            list-style-type: none;
            margin-right: 20px;
        }

        li {
            margin: 10px 0 10px 20px;
            color: #fdfdfd;
        }

        .logout {
            padding: 6px 12px;
            border-radius: 4px;
        }

        a {
            position: relative;
            text-decoration: none;
            color: #fdfdfd;
            font-weight: 600;
            padding: 6px 0;
        }

        a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: #fdfdfd;
            transition: width .3s ease;
        }
        a:hover::after,
        a.aktif::after {
            width: 100%;
        }

        .profil {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        /* ===== KONTEN ===== */
        .wrapper {
            max-width: 1000px;
            margin: 0 auto;
            padding: 50px 24px;
        }

        .judul-halaman {
            text-align: center;
            margin-bottom: 40px;
        }

        h1 {
            font-size: 34px;
            background: linear-gradient(90deg, #ffffff, #f9a8d4, #fde68a);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 10px;
        }

        .subjudul {
            color: #e9d5ff;
            font-size: 15px;
            font-weight: 500;
        }

        /* kartu kaca */
        .card {
            padding: 32px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            color: #f3e8ff;
        }

        .card h2 {
            color: #fdfdfd;
            font-size: 20px;
            margin-bottom: 14px;
        }

        .card p {
            font-size: 14px;
            line-height: 1.8;
            color: #f3e8ff;
        }

        .card ul {
            display: block;
            margin: 0;
            padding-left: 20px;
            list-style-type: disc;
        }

        .card li {
            margin: 8px 0;
            font-size: 14px;
            line-height: 1.7;
            color: #f3e8ff;
        }

        .card-utama {
            display: flex;
            align-items: center;
            gap: 40px;
            margin-bottom: 30px;
        }

        .card-utama img {
            width: 220px;
            max-width: 100%;
            padding: 12px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            animation: melayang 4s ease-in-out infinite;
        }

        @keyframes melayang {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-12px); }
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .card-kecil {
            transition: transform .3s ease, background .3s ease;
        }
        .card-kecil:hover {
            transform: translateY(-6px);
            background: rgba(255, 255, 255, 0.18);
        }

        .ikon {
            font-size: 32px;
            margin-bottom: 12px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 800px) {
            .container2 ul {
                flex-wrap: wrap;
                justify-content: center;
                margin-right: 0;
            }
            .card-utama {
                flex-direction: column;
                text-align: center;
            }
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="container2">
        <ul>
            <li style="margin-right: auto;">
                <a href="profile.php">
                    <img src="img/7ef8c9b44cd3b7843caeb6507a1db462.jpg" class="profil">
                </a>
            </li>
            <li><a href="dashboard.php">home</a></li>
            <li><a href="tentang.php" class="aktif">tentang</a></li>
            <li><a href="mahasiswa.php">mahasiswa</a></li>
            <li><a href="jadwal.php">jadwal</a></li>
            <li class="logout"><a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')">logout</a></li>
        </ul>
    </div>
</div>

<div class="wrapper">

    <div class="judul-halaman">
        <h1>Tentang Kami</h1>
        <p class="subjudul">Mengenal lebih dekat website dan Universitas Gunadarma</p>
    </div>

    <!-- Kartu utama -->
    <div class="card card-utama">
        <img src="img/7ef8c9b44cd3b7843caeb6507a1db462.jpg" alt="Logo Gunadarma">
        <div>
            <h2>Tentang Website</h2>
            <p>
                Website ini dibuat sebagai portal untuk mahasiswa Universitas Gunadarma.
                Melalui website ini, mahasiswa dapat melihat data mahasiswa, jadwal kuliah,
                dan informasi penting lainnya dalam satu tempat yang mudah diakses.
            </p>
        </div>
    </div>

    <!-- Tiga kartu kecil -->
    <div class="grid">
        <div class="card card-kecil">
            <div class="ikon">🎯</div>
            <h2>Visi</h2>
            <p>Menjadi website informasi mahasiswa yang mudah digunakan, rapi, dan bermanfaat.</p>
        </div>

        <div class="card card-kecil">
            <div class="ikon">🚀</div>
            <h2>Misi</h2>
            <ul>
                <li>Menyajikan informasi akademik</li>
                <li>Mempermudah akses data</li>
                <li>Tampilan yang nyaman</li>
            </ul>
        </div>

        <div class="card card-kecil">
            <div class="ikon">💡</div>
            <h2>Fitur</h2>
            <ul>
                <li>Login &amp; logout</li>
                <li>Data mahasiswa</li>
                <li>Jadwal kuliah</li>
            </ul>
        </div>
    </div>

</div>

</body>
</html>