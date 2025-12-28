<?php
include "db.php";
$message = "";

if (isset($_POST['register'])) {
    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Query INSERT standar
    $sql = "INSERT INTO users (nama, username, email, password) VALUES ('$nama', '$username', '$email', '$password')";

    if ($db->query($sql)) {
        $message = "Berhasil Daftar! Silakan Login.";
    } else {
        $message = "Gagal Daftar: " . $db->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Tifosi - Red & Yellow</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #FF0000, #FFCC00);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .register-box {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 380px;
            border-bottom: 8px solid #FF0000;
        }
        h2 { color: #FF0000; text-align: center; margin-bottom: 25px; font-weight: 800; }
        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #FFCC00;
            border-radius: 10px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input:focus { border-color: #FF0000; outline: none; }
        button {
            width: 100%;
            padding: 12px;
            background: #FF0000;
            color: #FFCC00;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover { background: #333; color: white; }
        .msg { color: #FF0000; text-align: center; margin-bottom: 15px; font-weight: bold; }
        .footer-link { text-align: center; margin-top: 20px; font-size: 13px; }
        .footer-link a { color: #FF0000; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>DAFTAR TIFOSI</h2>
        <?php if($message): ?>
            <div class="msg"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form action="register.php" method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">DAFTAR SEKARANG</button>
        </form>
        
        <div class="footer-link">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>
</body>
</html>