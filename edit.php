<?php
require 'function.php';
$id = $_GET['id'];

$conn = mysqli_connect("localhost", "root", "", "universitas");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Ambil data dari database berdasarkan ID
$data = mysqli_query($conn, "SELECT * FROM maahsiswa WHERE id = $id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan']; // Pastikan pakai 'jurusan' (u satu)
    $gambar = upload();
        if (!$gambar) {
            echo "<script>
                    alert('Gagal mengunggah gambar!');
                    document.location.href = 'edit.php?id=$id';
                  </script>";
            return false;
        }

    // Query update dengan nama kolom 'jurusan'
    $query = "UPDATE maahsiswa SET nama = '$nama', juurusan = '$jurusan', gambar = '$gambar' WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Data berhasil diubah!'); window.location='main.php';</script>";
    } else {
        echo "<script>alert('Data gagal diubah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="edit-page">
    <main class="edit-container">
        <h1>Edit Data Mahasiswa</h1>

        <form action="" method="post" enctype="multipart/form-data">
            <div class="edit-form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" id="nama" value="<?php echo htmlspecialchars($row['nama']); ?>" required>
            </div>
            <div class="edit-form-group">
                <label for="jurusan">Jurusan</label>
                <input type="text" name="jurusan" id="jurusan" value="<?php echo htmlspecialchars($row['juurusan']); ?>" required>
            </div>
            <div class="edit-form-group">
                <label for="gambar">Gambar</label>
                <input type="file" name="gambar" id="gambar">
            </div>

            <div class="edit-preview">
                <img src="img/<?php echo htmlspecialchars($row['gambar']); ?>" alt="Gambar mahasiswa saat ini">
            </div>

            <button class="edit-submit" type="submit" name="submit">Simpan Perubahan</button>
        </form>
        <a class="edit-back" href="main.php">Kembali ke Data Mahasiswa</a>
    </main>
</body>
</html>