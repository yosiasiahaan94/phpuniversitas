
<html>
<head>
    <title>Dashboard</title>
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

        /* ===== NAVBAR (sesuai tampilan awal) ===== */
        .container2 {
            background: linear-gradient(90deg, #933ed9, #7c3aed);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
            margin-bottom: 0;
            margin-top: 0;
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
            backgrounfnd-color: #e74c3c;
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

        /* garis bawah muncul saat hover */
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
        a:hover::after {
            width: 100%;
        }

        /* ===== KARTU SAMBUTAN ===== */
        .pemisah {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 60px;
            padding: 60px 24px;
        }

        .salampembuka {
            text-align: center;
            max-width: 420px;
            padding: 32px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        h1, h3, p {
            color: #fdfdfd;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 32px;
            line-height: 1.25;
            background: linear-gradient(90deg, #ffffff, #f9a8d4, #fde68a);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        h3 {
            font-size: 16px;
            font-weight: 500;
            color: #e9d5ff;
        }

        p {
            font-size: 14px;
            line-height: 1.8;
            color: #f3e8ff;
            margin-bottom: 0;
        }

        /* ===== LOGO ===== */
        .img {
            display: block;
            width: 300px;
            max-width: 100%;
            height: auto;
            padding: 12px;
           
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            animation: melayang 4s ease-in-out infinite;
          
        }

        @keyframes melayang {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-12px); }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 800px) {
            ul {
                flex-wrap: wrap;
                justify-content: center;
                margin-right: 0;
            }
            .pemisah {
                flex-direction: column;
                gap: 30px;
            }
        }

        .profil {
            width: 40px;
            height: 40px;
            border-radius: 50%;
           
        }
    </style>
</head>
<body>
<div class="container">
    <div class="container2">
        <ul>
            <li style="margin-right: auto;" >
                <a href = "profile.php">
                    <img src = "img/7ef8c9b44cd3b7843caeb6507a1db462.jpg" class = "profil">
                </a>
            </li>
            <li><a href="dashboard.php" class="aktif">home</a></li>
            <li><a href="tentang.php">tentang</a></li>
            <li><a href="mahasiswa.php">mahasiswa</a></li>
            <li><a href="jadwal.php">jadwal</a></li>
            <li class = "logout"><a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')">logout</a></li>
        </ul>
    </div>
</div>

<div class = "pemisah">
<div class = "salampembuka">
    <h1>Selamat Datang di website kami</h1>
    <h3>website ini adalah halaman untuk mahasiswa</h3>
    <p>gunadarma adalah universitas swasta ternama yang memiliki reputasi yang baik dalam bidang pendidikan.gunadarma juga memiliki
        berbagai program studi yang berkualitas dan memiliki fasilitas yang memadai untuk mendukung kegiatan belajar mengajar.dan tentunya
        gunadarma juga memiliki banyak gedung dan sudah tersebar luas du pulau jawa
    </p>
</div>

<div>
    <img src ="img/7ef8c9b44cd3b7843caeb6507a1db462.jpg" alt = "Gambar Login" class = "img">
</div>
</div>
</body>
</html>