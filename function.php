<?php
  $conn = mysqli_connect("localhost", "root", "", "universitas");
  $result = mysqli_query($conn, "SELECT * FROM maahsiswa");
    function upload() {
        $namaFile = $_FILES['gambar']['name'];
        $ukuranFile = $_FILES['gambar']['size'];
        $error = $_FILES['gambar']['error'];
        $tmpName = $_FILES['gambar']['tmp_name'];

        if ($error === 4) {
            echo "<script>
                    alert('Pilih gambar terlebih dahulu!');
                  </script>";
            return false;
        }

        $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
        $ekstensiGambar = explode('.', $namaFile);
        $ekstensiGambar = strtolower(end($ekstensiGambar));

        if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
            echo "<script>
                    alert('Yang Anda pilih bukan gambar!');
                  </script>";
            return false;
        }

        if ($ukuranFile > 10000000) {
            echo "<script>
                    alert('Ukuran gambar terlalu besar!');
                  </script>";
            return false;
        }

        $namaFileBaru = uniqid();
        $namaFileBaru .= '.';
        $namaFileBaru .= $ekstensiGambar;

        move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

        return $namaFileBaru;
    }

   
?>