<?php
$id = $_GET['id'];

$conn = mysqli_connect("localhost", "root", "", "universitas");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$query = "DELETE FROM maahsiswa WHERE id = $id";
mysqli_query($conn, $query);

if (mysqli_affected_rows($conn) > 0) {
    echo "<script>
            alert('Data berhasil dihapus!');
            document.location.href = 'main.php';
          </script>";
} else {
    echo "<script>
            alert('Data gagal dihapus!');
            document.location.href = 'main.php';
          </script>";
}
?>

