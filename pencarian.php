<?php
$conn = mysqli_connect("localhost", "root", "", "universitas");

$id = isset($_GET['search']) ? $_GET['search'] : '';
$id = mysqli_real_escape_string($conn, $id);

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

$query = "SELECT * FROM maahsiswa WHERE nama LIKE '%$id%' LIMIT $awaldata, $jumlahperhalaman";
$result = mysqli_query($conn, $query);
?>
<div class="container">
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
        if (mysqli_num_rows($result) == 0) {
            echo "<tr><td colspan='5' style='text-align:center'>Data tidak ditemukan</td></tr>";
        }
        ?>
    </table>
</div>

