<?php
    $conn = mysqli_connect("localhost", "root", "", "universitas");
    $query = "SELECT * FROM maahsiswa where juurusan = 'sistem informasi'";

    $result = mysqli_query($conn, $query);

    if(isset($_POST['submit'])) {
        $search = $_POST['search'];
        $query = "SELECT * FROM maahsiswa WHERE juurusan = 'sistem informasi' AND nama LIKE '%$search%'";
        $result = mysqli_query($conn, $query);

        if ($search == "") {
            $query = "SELECT * FROM maahsiswa where juurusan = 'sistem informasi'";
    }
    }
    
    
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="mahasiswa.css">
</head>
<body>


<!-- NAVBAR (sama dengan dashboard) -->
<div class="container2">
    <ul>
        <li style="margin-right: auto;">
            <a href="profile.php">
                <img src="img/images.png" class="profil" alt="Profil">
            </a>
        </li>
        <li><a href="dashboard.php">home</a></li>
        <li><a href="tentang.php">tentang</a></li>
        <li><a href="mahasiswa.php" class="aktif">mahasiswa</a></li>
        <li><a href="jadwal.php">jadwal</a></li>
        <li class="logout"><a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')">logout</a></li>
    </ul>
</div>


<!-- KARTU TABEL -->
<div class="wrapper">
    <div class="kartu">
        <h1>Daftar Mahasiswa Sistem Informasi</h1>
        <h3>Data mahasiswa yang terdaftar</h3>

        <form action="" method="post" enctype="multipart/form-data">
        <input type="text" name="search" placeholder="Cari nama mahasiswa..." size="30" id="search" autocomplete="off" class="search-input">
        <button type="submit" name="submit" id="search-button" class = "btn-cari">Cari</button>
        </form>


        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NPM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Kelas</th>
                        <th>Gambar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $i; ?></td>
                        <td><?= $row["npm"]; ?></td>
                        <td><?= $row["nama"]; ?></td>
                        <td><?= $row["juurusan"]; ?></td>
                        <td><?= $row["kelas"]; ?></td>
                        <td><img src="img/<?= $row["gambar"]; ?>" alt="Foto <?= $row["nama"]; ?>"></td>
                    </tr>
                    <?php $i++; ?>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>