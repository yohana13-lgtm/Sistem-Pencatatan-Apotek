<?php
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
$data = $_SESSION["user"];
require_once 'functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="img-container">
            <img src="assets/img/<?php echo $data['foto']; ?>" alt="Foto Profil" class="rounded-circle">
        </div>
        <div class="profil-info">
            <h2><?php echo $data["username"]; ?></h2>
            <p><b>Nama Lengkap:</b> <?php echo $data["nama"]; ?></p>
            <p><b>Jabatan:</b> <?php echo $data["jabatan"]; ?></p>
            <p><b>No Handphone:</b> <?php echo $data["handphone"]; ?></p>
            <p><b>Email:</b> <?php echo $data["email"]; ?></p>
            <p><b>Password:</b> 
                <span class="password-container">
                    <input type="password" id="password-field" value="<?php echo $data['password']; ?>" readonly>
                    <i id="toggle-icon" class="fas fa-eye toggle-icon" onclick="togglePasswordVisibility()"></i>
                </span>
            </p>
            <div class="button-container">
                <button><a href="index.php?halaman=editprofil" style="text-decoration: none; color: inherit;">Edit Profil</a></button>
            </div>
        </div>
    </div>
    <?php addPasswordToggleScript(); ?>
</body>
</html>
