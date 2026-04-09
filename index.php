<?php
session_start();
include "koneksi.php"; // file koneksi database

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = ($_POST['password']); // gunakan md5 sederhana

    $query = "SELECT * FROM tb_user WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Aplikasi Parkir</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-box">
    <h2>Login Parkir</h2>

    <?php if ($error != "") { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST" onsubmit="return validasiForm()">
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" id="username">
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" id="password">
        </div>

        <button type="submit" name="login" class="btn-login">Login</button>
    </form>
</div>
<script src="js/script.js"></script>
</body>
</html>
