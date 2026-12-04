<?php
$conn = mysqli_connect("localhost", "root", "", "universitas");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$search   = "";
$sudahCari = false;  // sudah menekan tombol cari?
$kelas    = "";      // isi kalau tabel kelas ditemukan
$result   = null;

if (isset($_POST['submit'])) {
    $search = trim($_POST['search']);

    if ($search !== "") {
        $sudahCari = true;

        // Hanya terima nama kelas berpola angka-2 huruf-2 angka, contoh 3KA01
        if (preg_match('/^\d[A-Za-z]{2}\d{2}$/', $search)) {
            $stmt = mysqli_prepare($conn,
                "SELECT TABLE_NAME FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA = 'universitas' AND TABLE_NAME = ?");
            mysqli_stmt_bind_param($stmt, "s", $search);
            mysqli_stmt_execute($stmt);
            $cek = mysqli_stmt_get_result($stmt);

            if ($row = mysqli_fetch_assoc($cek)) {
                $kelas = $row['TABLE_NAME']; // pakai nama asli dari database
            }
        }
    }
}

// Query hanya jalan kalau kelas ketemu
if ($kelas !== "") {
    $query = "SELECT * FROM `$kelas`
              ORDER BY FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'),
                       CAST(SUBSTRING_INDEX(jam, '/', 1) AS UNSIGNED)";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query gagal: " . mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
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

<div class="wrapper">

    <!-- KARTU JADWAL -->
    <div class="kartu">
        <h1>Jadwal Kuliah</h1>
        <?php if ($kelas !== "") : ?>
            <h3>Kelas <?= htmlspecialchars($kelas); ?></h3>
        <?php else : ?>
            <h3>Cari jadwal kelas kamu</h3>
        <?php endif; ?>

        <form action="" method="post" class="form-cari">
            <input type="text" name="search" placeholder="Cari kelas... (contoh: 3KA01)"
                   id="search" autocomplete="off" class="search-input"
                   value="<?= htmlspecialchars($search); ?>">
            <button type="submit" name="submit" id="search-button" class="btn-cari">Cari</button>
        </form>

        <?php if (!$sudahCari) : ?>

            <p class="pesan">SILAHKAN CARI JADWAL TERLEBIH DAHULU</p>

        <?php elseif ($kelas === "") : ?>

            <p class="pesan">jadwal tidak ada</p>

        <?php else : ?>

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
                                <td colspan="5">Belum ada data jadwal.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>
    </div>

    <!-- KARTU JAM KULIAH (selalu tampil) -->
    <div class="kartu kartu-jam">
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