<?php
session_start();
if (isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}
require 'functions.php';

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if ($password === $row["password"]) {
            //set session login
            $_SESSION["user"] = $row;
            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Login - Ann's Apotek</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/login.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="container">
        <div class="login-container">
            <div class="login-box"> 
                <h2 class="login-title">Login Ann's Apotek</h2>
                <form action="" method="POST">
                    <?php if (isset($error)) : ?>
                        <div class="alert alert-danger" role="alert">
                            Username/password salah
                        </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" name="username" placeholder="Username ..." autocomplete="off" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Password ..." autocomplete="off" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block" name="login">Login</button>
                    <p class="mt-3">
                        <a href="registrasi.php" style="color: black;">Tidak punya akun?</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
