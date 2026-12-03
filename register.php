<?php
    session_start();
   
    if(isset($_SESSION['login'])) {
        header("Location: main.php");
        exit;
    }
     $conn = mysqli_connect("localhost", "root", "", "universitas");

    if(isset($_POST['submit'])) {
        $username = strtolower(stripslashes($_POST['username']));
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $password2 = mysqli_real_escape_string($conn, $_POST['password2']);

        if ($password !== $password2) {
            echo "<script>
                    alert('Konfirmasi password tidak sesuai!');
                    document.location.href = 'register.php';
                  </script>";
            return false;
        }
        $usersama = mysqli_query($conn, "SELECT * FROM user WHERE user = '$username'");
        if (mysqli_num_rows($usersama) > 0) {
            echo "<script>
                    alert('Nama sudah ada!');
                    document.location.href = 'register.php';
                  </script>";
            return false;
        }

       
        if (!$conn) {
            die("Koneksi database gagal: " . mysqli_connect_error());
        }

        $password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO user (user, password) VALUES ('$username', '$password')";
        mysqli_query($conn, $query);

        if(mysqli_affected_rows($conn) > 0) {
            $_SESSION['regis'] = true;
            echo "<script>
                    alert('Data berhasil ditambahkan!');
                    document.location.href = 'login.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Data gagal ditambahkan!');
                    document.location.href = '#';
                  </script>";
        }
    } 

    if(isset($_POST['kembali'])) {
        header("Location: login.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Kartu dua kolom */
        .div-utama {
            display: flex;
            width: 100%;
            max-width: 900px;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        /* Kolom kiri: form */
        .container {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        h1 {
            text-align: center;
            color: #2d3436;
            margin-bottom: 30px;
            font-size: 26px;
        }

        form {
            width: 100%;
        }

        ul {
            list-style-type: none;
        }

        li {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #444;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #dfe6e9;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.4);
        }

        button[type="submit"] {
            width: 100%;
            background-color: #667eea;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button[type="submit"]:hover {
            background-color: #5568d3;
        }

        .link-login {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #636e72;
        }

        .link-login a {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
        }

        .link-login a:hover {
            text-decoration: underline;
        }

        /* Kolom kanan: logo */
        .image-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background: linear-gradient(160deg, #f4f1fb 0%, #e3dcf5 100%);
        }

        .login-image {
            width: 100%;
            max-width: 320px;
            height: auto;
            object-fit: contain;
            background: #ffffff;
            border-radius: 12px;
            padding: 10px;
        }

        /* Tampilan HP / layar kecil */
        @media (max-width: 768px) {
            .div-utama {
                flex-direction: column;
            }
            .image-container {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="div-utama">
        <div class="container">
            <h1>Registrasi Mahasiswa</h1>

            <form action="" method="post" enctype="multipart/form-data">
                <ul>
                    <li>
                        <label for="username">Nama :</label>
                        <input type="text" name="username" id="username" required>
                    </li>
                    <li>
                        <label for="password">Password :</label>
                        <input type="password" name="password" id="password" required>
                    </li>
                    <li>
                        <label for="password2">Konfirmasi Password :</label>
                        <input type="password" name="password2" id="password2" required>
                    </li>
                    <li>
                        <button type="submit" name="submit">Tambah Data</button>
                    </li>
                </ul>
            </form>

            <p class="link-login">Sudah punya akun? <a href="login.php">Kembali ke Login</a></p>
        </div>

        <div class="image-container">
            <img src="img/7ef8c9b44cd3b7843caeb6507a1db462.jpg" class="login-image" alt="Logo Universitas Gunadarma">
        </div>
    </div>
</body>
</html>