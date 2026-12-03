<html>
<head>
    <title>Daftar Mahasiswa</title>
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

        .container2 a {
            position: relative;
            text-decoration: none;
            color: #fdfdfd;
            font-weight: 600;
            padding: 6px 0;
        }

        .container2 a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: #fdfdfd;
            transition: width .3s ease;
        }

        .container2 a:hover::after,
        .container2 a.aktif::after {
            width: 100%;
        }

        .profil {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        /* ===== KONTEN ===== */
        .wrapper {
            max-width: 900px;
            margin: 0 auto;
            padding: 50px 24px 60px;
        }

        .judul {
            text-align: center;
            margin-bottom: 36px;
        }

        .judul h1 {
            font-size: 32px;
            line-height: 1.25;
            margin-bottom: 8px;
            background: linear-gradient(90deg, #ffffff, #f9a8d4, #fde68a);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .judul p {
            font-size: 15px;
            color: #e9d5ff;
        }

        /* grid 2 x 2, otomatis jadi 1 kolom di layar kecil */
        .cont-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
        }

        .card {
            display: block;
            padding: 16px;
            border-radius: 24px;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            transition: transform .25s ease, background .25s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            background: rgba(255, 255, 255, 0.2);
        }

        .card img {
            display: block;
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 16px;
            background: #fff;
        }

        .card h2 {
            margin-top: 14px;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            text-transform: capitalize;
            color: #fdfdfd;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 700px) {
            ul {
                flex-wrap: wrap;
                justify-content: center;
                margin-right: 0;
            }
            .cont-cards {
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
            <li><a href="tentang.php">tentang</a></li>
            <li><a href="mahasiswa.php" class="aktif">mahasiswa</a></li>
            <li><a href="jadwal.php">jadwal</a></li>
            <li class="logout"><a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')">logout</a></li>
        </ul>
    </div>
</div>

<div class="wrapper">
    <div class="judul">
        <h1>Daftar Mahasiswa</h1>
        <p>Pilih program studi untuk melihat data mahasiswa</p>
    </div>

    <div class="cont-cards">
        <a href="sistemkomputer.php" class="card">
            <img src="img/image.png" alt="Sistem Komputer">
            <h2>sistem komputer</h2>
        </a>

        <a href="sisteminformasi.php" class="card">
            <img src="img/IT technologies ver_ 2.jpg" alt="Sistem Informasi">
            <h2>sistem informasi</h2>
        </a>

    </div>
</div>

</body>
</html>