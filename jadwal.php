<?php
$conn = mysqli_connect("localhost", "root", "", "universitas");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$kelas = "3KA01"; // default

if (isset($_POST['submit'])) {
    $search = trim($_POST['search']);

    if ($search !== "") {
        // Cek apakah tabel ada di database (aman dari SQL injection)
        $stmt = mysqli_prepare($conn,
            "SELECT TABLE_NAME FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = 'universitas' AND TABLE_NAME = ?");
        mysqli_stmt_bind_param($stmt, "s", $search);
        mysqli_stmt_execute($stmt);
        $cek = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($cek)) {
            $kelas = $row['TABLE_NAME']; // pakai nama asli dari database
        }
        // kalau tidak ketemu, $kelas tetap 3KA01
    }
}

$query = "SELECT * FROM `$kelas`
          ORDER BY FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'),
                   CAST(SUBSTRING_INDEX(jam, '/', 1) AS UNSIGNED)";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kuliah</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="jadwal.css">
</head>
<body>

<!-- NAVBAR -->
<div class="container2">
    <ul>
        <li style="margin-right: auto;">
            <a href="profile.php">
                <img src="img/images.png" class="profil" alt="Profil">
            </a>
        </li>
        <li><a href="dashboard.php">home</a></li>
        <li><a href="tentang.php">tentang</a></li>
        <li><a href="mahasiswa.php">mahasiswa</a></li>
        <li><a href="jadwal.php" class="aktif">jadwal</a></li>
        <li class="logout"><a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')">logout</a></li>
    </ul>
</div>

<!-- KARTU JADWAL -->
<div class="wrapper">
    <div class="kartu">
        <h1>Jadwal Kuliah</h1>
        <h3>Kelas 3KA01</h3>

        <form action="" method="post" enctype="multipart/form-data">
        <input type="text" name="search" placeholder="Cari kelas..." size="30" id="search" autocomplete="off" class="search-input">
        <button type="submit" name="submit" id="search-button" class = "btn-cari">Cari</button>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                    
                        <th>Hari</th>
                        <th>Mata Kuliah</th>
                        <th>Waktu</th>
                        <th>Ruang</th>
                        <th>Dosen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0) : ?>
                        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                        <tr>
                            <td><span class="badge-hari"><?= htmlspecialchars($row["hari"]); ?></span></td>
                            <td class="kiri"><?= htmlspecialchars($row["matkul"]); ?></td>
                            <td><?= htmlspecialchars($row["jam"]); ?></td>
                            <td><?= htmlspecialchars($row["ruang"]); ?></td>
                            <td class="kiri"><?= htmlspecialchars($row["dosen"]); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6">Belum ada data jadwal.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jam Kuliah</title>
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

        .container2 ul {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
            list-style-type: none;
            margin-right: 20px;
        }

        .container2 li {
            margin: 10px 0 10px 20px;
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

        .logout {
            background-color: #e74c3c;
            padding: 6px 12px;
            border-radius: 4px;
        }

        .profil {
            display: block;
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        /* ===== KARTU ===== */
        .wrapper {
            padding: 50px 24px;
        }

        .kartu {
            max-width: 700px;
            margin: 0 auto;
            padding: 32px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .kartu h1 {
            margin-bottom: 8px;
            text-align: center;
            font-size: 28px;
            line-height: 1.25;
            background: linear-gradient(90deg, #ffffff, #f9a8d4, #fde68a);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .kartu h3 {
            margin-bottom: 24px;
            text-align: center;
            font-size: 15px;
            font-weight: 500;
            color: #e9d5ff;
        }

        /* ===== TABEL ===== */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #f3e8ff;
            font-size: 15px;
        }

        th,
        td {
            padding: 16px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }

        thead th {
            background: linear-gradient(90deg, #933ed9, #7c3aed);
            color: #fff;
            font-weight: 600;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.06);
        }

        tbody tr {
            transition: background .2s ease;
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 0.18);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 800px) {
            .container2 ul {
                flex-wrap: wrap;
                justify-content: center;
                margin-right: 0;
            }

            .kartu {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<!-- KARTU TABEL -->
<div class="wrapper">
    <div class="kartu">
        <h1>Jam Kuliah</h1>
        <h3>Pembagian jam perkuliahan</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Jam ke -</th>
                        <th>Pukul</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Jam ke - 1</td><td>07.30 - 08.30</td></tr>
                    <tr><td>Jam ke - 2</td><td>08.30 - 09.30</td></tr>
                    <tr><td>Jam ke - 3</td><td>09.30 - 10.30</td></tr>
                    <tr><td>Jam ke - 4</td><td>10.30 - 11.30</td></tr>
                    <tr><td>Jam ke - 5</td><td>11.30 - 12.30</td></tr>
                    <tr><td>Jam ke - 6</td><td>12.30 - 13.30</td></tr>
                    <tr><td>Jam ke - 7</td><td>13.30 - 14.30</td></tr>
                    <tr><td>Jam ke - 8</td><td>14.30 - 15.30</td></tr>
                    <tr><td>Jam ke - 9</td><td>15.30 - 16.30</td></tr>
                    <tr><td>Jam ke - 10</td><td>16.30 - 17.30</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>

