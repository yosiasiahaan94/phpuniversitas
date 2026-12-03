<?php
session_start();

require 'function.php';
$conn = mysqli_connect("localhost", "root", "", "universitas");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$jumlahperhalaman = 3;
$resulthalaman = mysqli_query($conn, "SELECT * FROM maahsiswa");
$jumlahdata  = mysqli_num_rows($resulthalaman);
$jumlahlaman = ceil($jumlahdata / $jumlahperhalaman);

if (isset($_GET['halaman'])) {
    $halamanaktif = $_GET['halaman'];
} else {
    $halamanaktif = 1;
}
$awaldata = ($jumlahperhalaman * $halamanaktif) - $jumlahperhalaman;

$result = mysqli_query($conn, "SELECT * FROM maahsiswa LIMIT $awaldata, $jumlahperhalaman ");

if (isset($_POST['submit'])) {
    $search = $_POST['search'];
    $result = mysqli_query($conn, "SELECT * FROM maahsiswa WHERE nama LIKE '%$search%' or juurusan LIKE '%$search%' LIMIT $awaldata, $jumlahperhalaman");
    if ($search == "") {
        $result = mysqli_query($conn, "SELECT * FROM maahsiswa LIMIT $awaldata, $jumlahperhalaman");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>



    <h2>Data Mahasiswa</h2>

    <button><a href="tambah.php">Tambah Data Mahasiswa</a></button><br><br>

    <form action="" method="post" enctype="multipart/form-data">
        <input type="text" name="search" placeholder="Cari nama mahasiswa..." size="30" id="search" autocomplete="off">
        <button type="submit" name="submit" id="search-button">Cari</button>
    </form>
<div class="container" id="container-table">
    <table border="1">
        <tr>
            <td>nomor urut</td>
            <td>NPM</td>
            <td>aksi</td>
            <td>nama</td>
            <td>kelas</td>
            <td>jurusan</td>
            <td>gambar</td>
        </tr>
        <?php
        $nomor = $awaldata + 1;
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <tr>
                <td><?php echo $nomor ?></td>
                <td><?php echo htmlspecialchars($row['npm']) ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
                    <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                </td>
                <td><?php echo htmlspecialchars($row['nama']) ?></td>
                <td><?php echo htmlspecialchars($row['kelas']) ?></td>
                <td><?php echo htmlspecialchars($row['juurusan']) ?></td>
                <td><img src="img/<?php echo $row['gambar'] ?>" width="100px" height="100px"></td>
            </tr>
        <?php
            $nomor++;
        }
        ?>
    </table>
</div>

    <a href="logout.php" class="logout" onclick="return confirm('Apakah Anda yakin ingin logout?')">Logout</a>

    <div class="pagination">
        <?php if ($halamanaktif > 1) : ?>
            <a href="?halaman=<?php echo $halamanaktif - 1; ?>">&laquo;</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $jumlahlaman; $i++) : ?>
            <?php if ($i == $halamanaktif) : ?>
                <a href="?halaman=<?php echo $i; ?>" class="current"><?php echo $i; ?></a>
            <?php else : ?>
                <a href="?halaman=<?php echo $i; ?>" class="page-link"><?php echo $i; ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($halamanaktif < $jumlahlaman) : ?>
            <a href="?halaman=<?php echo $halamanaktif + 1; ?>" class="next">&raquo;</a>
        <?php endif; ?>


</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src = 'js/script.js'>
        
 </script>
</body>
</html>