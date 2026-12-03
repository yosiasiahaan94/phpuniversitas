<?php
session_start();
if (!isset($_SESSION['login'])) {
    http_response_code(403);
    exit;
}
require 'function.php';
$conn = mysqli_connect("localhost", "root", "", "universitas");
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$jumlahperhalaman = 3;
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$halamanaktif = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
if ($halamanaktif < 1) $halamanaktif = 1;

$where = ($search !== '') ? "WHERE nama LIKE '%$search%' OR juurusan LIKE '%$search%'" : '';

$resulthalaman = mysqli_query($conn, "SELECT * FROM maahsiswa $where");
$jumlahdata  = mysqli_num_rows($resulthalaman);
$jumlahlaman = max(1, ceil($jumlahdata / $jumlahperhalaman));
if ($halamanaktif > $jumlahlaman) $halamanaktif = $jumlahlaman;

$awaldata = ($jumlahperhalaman * $halamanaktif) - $jumlahperhalaman;
$result = mysqli_query($conn, "SELECT * FROM maahsiswa $where LIMIT $awaldata, $jumlahperhalaman");
?>
<table border="1">
    <tr>
        <td>nomor urut</td>
        <td>aksi</td>
        <td>nama</td>
        <td>jurusan</td>
        <td>gambar</td>
    </tr>
    <?php
    $nomor = $awaldata + 1;
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <tr>
            <td><?php echo $nomor ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
                <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
            </td>
            <td><?php echo htmlspecialchars($row['nama']) ?></td>
            <td><?php echo htmlspecialchars($row['juurusan']) ?></td>
            <td><img src="img/<?php echo $row['gambar'] ?>" width="100px" height="100px"></td>
        </tr>
    <?php
        $nomor++;
    }
    if ($jumlahdata == 0) {
        echo "<tr><td colspan='5' style='text-align:center'>Data tidak ditemukan</td></tr>";
    }
    ?>
</table>

<div class="pagination">
    <?php if ($halamanaktif > 1) : ?>
        <a href="#" class="page-link" data-halaman="<?php echo $halamanaktif - 1; ?>">&laquo;</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $jumlahlaman; $i++) : ?>
        <a href="#" class="page-link <?php echo ($i == $halamanaktif) ? 'current' : ''; ?>" data-halaman="<?php echo $i; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>

    <?php if ($halamanaktif < $jumlahlaman) : ?>
        <a href="#" class="page-link" data-halaman="<?php echo $halamanaktif + 1; ?>">&raquo;</a>
    <?php endif; ?>
</div>