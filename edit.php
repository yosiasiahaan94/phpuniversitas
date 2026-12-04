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
    $kelas = $_POST['kelas'];
    $npm = $_POST['npm'];

    // Query update dengan nama kolom 'jurusan'
    $query = "UPDATE maahsiswa SET nama = '$nama', juurusan = '$jurusan', gambar = '$gambar', kelas = '$kelas', npm = '$npm' WHERE id = $id";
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
    <title>Tambah Data Mahasiswa</title>
    <style>
        /* ==========================================================
   STYLE.CSS - Halaman Data Mahasiswa
   ========================================================== */

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: #f4f6f9;
    color: #333;
    margin: 0;
    padding: 20px;
}

/* Tombol Tambah Data */
button {
    background-color: #4CAF50;
    border: none;
    border-radius: 5px;
    padding: 0;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button a {
    display: inline-block;
    padding: 10px 18px;
    color: #fff;
    text-decoration: none;
    font-weight: bold;
}

button:hover {
    background-color: #45a049;
}

/* Form Pencarian */
form {
    margin-bottom: 20px;
    display: flex;
    gap: 8px;
    align-items: center;
}

form input[type="text"] {
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s;
}

form input[type="text"]:focus {
    border-color: #4CAF50;
}

form button[type="submit"] {
    background-color: #2196F3;
    color: #fff;
    border: none;
    padding: 9px 16px;
    border-radius: 5px;
    font-weight: bold;
}

form button[type="submit"]:hover {
    background-color: #1976D2;
}

/* Tabel Data */
table {
    width: 100%;
    border-collapse: collapse;
    background-color: #fff;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    overflow: hidden;
}

table, th, td {
    border: 1px solid #e0e0e0;
}

table tr:first-child td {
    background-color: #333;
    color: #fff;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 13px;
    text-align: center;
}

table td {
    padding: 10px 12px;
    text-align: center;
    font-size: 14px;
}

table tr:nth-child(even) {
    background-color: #f9f9f9;
}

table tr:hover:not(:first-child) {
    background-color: #eef7ee;
}

table img {
    border-radius: 6px;
    object-fit: cover;
    border: 1px solid #ddd;
}

/* Link Aksi (Edit / Hapus) */
td a {
    text-decoration: none;
    font-weight: 500;
}

td a[href*="edit.php"] {
    color: #2196F3;
}

td a[href*="hapus.php"] {
    color: #e53935;
}

td a:hover {
    text-decoration: underline;
}

/* Link Logout */
a[href="logout.php"] {
    display: inline-block;
    margin-top: 15px;
    padding: 8px 14px;
    background-color: #e53935;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
}

a[href="logout.php"]:hover {
    background-color: #c62828;
}

/* Pagination */
a.page-link,
a.current,
a.next,
a[href^="?halaman"] {
    display: inline-block;
    padding: 6px 12px;
    margin: 15px 3px 0 0;
    border-radius: 5px;
    background-color: #fff;
    border: 1px solid #ccc;
    color: #333;
    text-decoration: none;
    font-size: 14px;
    transition: background-color 0.2s, color 0.2s;
}

a.page-link:hover,
a.next:hover,
a[href^="?halaman"]:hover {
    background-color: #4CAF50;
    color: #fff;
    border-color: #4CAF50;
}

a.current {
    background-color: #4CAF50;
    color: #fff;
    border-color: #4CAF50;
    font-weight: bold;
}

/* Container Umum */
.container {
    max-width: 1000px;
    margin: 0 auto;
}

h1, h2 {
    color: #222;
}

/* ==========================================================
   HALAMAN FORM (Tambah / Edit Data Mahasiswa)
   ========================================================== */

.form-container {
    max-width: 500px;
    margin: 40px auto;
    background-color: #fff;
    padding: 30px 35px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.form-container h1 {
    margin-top: 0;
    margin-bottom: 25px;
    font-size: 22px;
    text-align: center;
}

.form-container form ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: block;
}

.form-container form {
    display: block;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 14px;
    color: #444;
}

.form-container input[type="text"] {
    width: 100%;
    padding: 9px 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    box-sizing: border-box;
    outline: none;
    transition: border-color 0.3s;
}
,
.form-container input[type="file"] {
    width: 100%;
    padding: 6px 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    box-sizing: border-box;
    outline: none;
    transition: border-color 0.3s;
}
.form-container input[type="text"]:focus {
    border-color: #4CAF50;
}

.form-container input[type="file"] {
    padding: 6px 8px;
    background-color: #fafafa;
}

.btn-submit {
    width: 100%;
    background-color: #4CAF50;
    color: #fff;
    border: none;
    padding: 11px 0;
    border-radius: 5px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.btn-submit:hover {
    background-color: #45a049;
}

.btn-back {
    display: inline-block;
    margin-top: 15px;
    color: #2196F3;
    text-decoration: none;
    font-size: 14px;
}

.btn-back:hover {
    text-decoration: underline;
}

.form-preview {
    text-align: center;
    margin-bottom: 20px;
}

.form-preview img {
    border-radius: 6px;
    border: 1px solid #ddd;
    object-fit: cover;
}

.form-group small {
    display: block;
    margin-top: 4px;
    color: #888;
    font-size: 12px;
}
    </style>
</head>
<body>

    <div class="form-container">
        <h1>Tambah Data Mahasiswa</h1>

        <form action="" method="post" enctype="multipart/form-data">
             <div class="form-group">
                <label for="npm">NPM</label>
                <input type="text" name="npm" id="npm" required value="<?php echo htmlspecialchars($row['npm']); ?>">
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" id="nama" required value="<?php echo htmlspecialchars($row['nama']); ?>">
            </div>

   
            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <select name="jurusan" id="jurusan" required placeholder="Pilih jurusan" class="form-select">
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="sistem informasi">Sistem Informasi</option>
                    <option value="sistem komputer">Sistem Komputer</option>
                </select>
            </div>

            <div class="form-group">
                <label for="kelas">Kelas</label>
                <select name="kelas" id="kelas" required class="form-select" disabled>
                    <option value="">-- Pilih Kelas --</option>
                </select>
            </div>

            <div class="form-group">
                <label for="gambar">Gambar</label>
                <input type="file" name="gambar" id="gambar">
            </div>

            <button type="submit" name="submit" class="btn-submit">Ubah Data</button>
        </form>

        <a href="main.php" class="btn-back">&laquo; Kembali ke Data Mahasiswa</a>
    </div>
    <script>
    // Ganti daftar kelas sesuai kelas yang sebenarnya
    const dataKelas = {
        "sistem informasi": ["3KA01", "3KA02", "3KA03", "3KA04"],
        "sistem komputer": ["3DB01", "3DB02"]
    };

    const selectJurusan = document.getElementById("jurusan");
    const selectKelas = document.getElementById("kelas");

    selectJurusan.addEventListener("change", function () {
        // Reset opsi kelas
        selectKelas.innerHTML = '<option value="">-- Pilih Kelas --</option>';

        const daftar = dataKelas[this.value];

        if (daftar) {
            daftar.forEach(function (kelas) {
                const option = document.createElement("option");
                option.value = kelas;
                option.textContent = kelas;
                selectKelas.appendChild(option);
            });
            selectKelas.disabled = false;
        } else {
            selectKelas.disabled = true;
        }
    });
    </script>
</body>
</html>