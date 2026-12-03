
<?php

  if(isset($_COOKIE['id']) && isset($_COOKIE['key'])) {
        $id = $_COOKIE['id'];
        $key = $_COOKIE['key'];

        $conn = mysqli_connect("localhost", "root", "", "universitas");
        $result = mysqli_query($conn, "SELECT user FROM user WHERE id = $id");
        $row = mysqli_fetch_assoc($result);

        if($key === hash('sha256', $row['user'])) {
            $_SESSION['login'] = true;
        }
    }
    session_start();

    if (isset($_SESSION['login'] )) {
        header("Location: dashboard.php");
        exit;
    }

    $conn = mysqli_connect("localhost", "root", "", "universitas");
    if(isset($_POST['login'])) {
        $username = strtolower(stripslashes($_POST['username']));
        $password = mysqli_real_escape_string($conn, $_POST['password']);

               

        if (!$conn) {
            die("Koneksi database gagal: " . mysqli_connect_error());
        }

        $query = "SELECT * FROM user WHERE user = '$username'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            if (password_verify($password, $row['password'])) {
                $_SESSION['login'] = true;

                if (isset($_POST['remember'])) {
                    setcookie('id',$row['id'], time() + 60);
                    setcookie('key', hash('sha256', $row['user']), time() + 60);
                }
                echo "<script>
                        alert('Login berhasil!');
                        document.location.href = 'dashboard.php';
                      </script>";
                exit;
            }
        }
        else {
            echo "<script>
                    alert('Username atau password salah!');
                    document.location.href = 'login.php';
                  </script>";
        }
        $error = true;
    }
?>
<html>
    <head>
        <style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.login-keseluruhan {
    display: flex;
    width: 100%;
    max-width: 900px;
    min-height: 520px;
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
   
}
.login-container {
    background-color: #ffffff;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    width: 100%;
    max-width: 400px;
    flex-direction: column;

}

h1 {
    text-align: center;
    color: #333333;
    margin-bottom: 24px;
    font-size: 24px;
}

.error-msg {
    color: #e74c3c;
    background-color: #fde8e8;
    padding: 10px;
    border-radius: 5px;
    text-align: center;
    margin-bottom: 20px;
    font-size: 14px;
}

form ul {
    list-style: none;
}

form li {
    margin-bottom: 16px;
}

label {
    display: block;
    margin-bottom: 6px;
    color: #555555;
    font-weight: 600;
    font-size: 14px;
}

input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #cccccc;
    border-radius: 5px;
    font-size: 14px;
    transition: border-color 0.3s;
}

input[type="text"]:focus,
input[type="password"]:focus {
    outline: none;
    border-color: #667eea;
}

.remember-wrapper {
    display: flex;
    align-items: center;
    gap: 8px;
}

.remember-wrapper label {
    margin-bottom: 0;
    font-weight: normal;
    cursor: pointer;
}

button[type="submit"] {
    width: 100%;
    background-color: #667eea;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 5px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
}

button[type="submit"]:hover {
    background-color: #5a67d8;
}

.register-link {
    text-align: center;
    margin-top: 16px;
    font-size: 14px;
    color: #666666;
}

.register-link a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
}

.register-link a:hover {
    text-decoration: underline;
}

.image-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 20px;
            padding: 40px;
            background: linear-gradient(160deg, #f4f1fb 0%, #e3dcf5 100%);
            text-align: center;
            display: block;
            border-radius: 0 12px 12px 0;
}


        </style>
    </head>
    
    <body>
    <div class = "login-keseluruhan">
            <div class="login-container">
                <h1>Login</h1>
                <?php if (isset($error)) : ?>
                <div class="error-msg">Username atau password salah!</div>
                <?php endif; ?>
                <form action="" method="post">
                    <ul>
                        <li>
                            <label for="username">Username :</label><br>
                            <input type="text" name="username" id="username" required><br><br>
                        </li>
                        <li>
                            <label for="password">Password :</label><br>
                            <input type="password" name="password" id="password" required><br><br>
                            <i class="fa-solid fa-eye" id="togglePassword"></i>
                        </li>

                        <li>
                            <label for = remember>Remember me :</label>
                            <input type="checkbox" name="remember" id="remember"><br><br>
                        </li>
                        <li>
                        
                            <button type="submit" name="login">Login</button>
                        </li><br>

                        <div class="register-link">
                            <p>Belum punya akun? <a href="register.php">Daftar disini</a></p>
                        </div>
                    </ul>
            
                </form>
            </div>

             <div class="image-container">
                    <img src = "img/7ef8c9b44cd3b7843caeb6507a1db462.jpg" alt = "Gambar Login" style = "width: 100%; height: auto; border-radius: 10px; margin-top: 20px;">
                </div>
        </div>
    </body>
</html>   

