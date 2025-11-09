<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
require 'functions.php';
$data = $_SESSION["user"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Ann's</title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
</head>

<body>
    <div class="main-container">
        <div class="sidebar">
            <div class="role">
                <a href="index.php">
                    <h1><?php echo $data["jabatan"]; ?></h1>
                </a>
            </div>
            <div class="fitur">
    <li class="kolom"><a class="fas fa-user-circle" href="index.php?halaman=profil"> Profil</a></li>
    <li class="kolom"><a class="fas fa-id-badge" href="index.php?halaman=datakaryawan"> Data Karyawan</a></li>
    <li class="kolom"><a class="fas fa-database" href="index.php?halaman=dataobat"> Data Obat</a></li>
    <li class="kolom"><a class="fas fa-address-book" href="index.php?halaman=datasupplier"> Data Supplier</a></li>
    <!-- Fitur Transaksi -->
    <li class="kolom dropdown" id="transaksiDropdown">
        <a class="fas fa-money-check-alt" href="#" onclick="toggleDropdown('transaksiContent')"> Transaksi <i class="fas fa-caret-down"></i></a>
        <div class="dropdown-content" id="transaksiContent">
            <a href="index.php?halaman=datatransaksi"><i class="fas fa-list"></i> Data Transaksi</a>
            <a href="index.php?halaman=tambahtransaksi"><i class="fas fa-plus"></i> Tambah Transaksi</a>
        </div>
    </li>
</div>

<script>
    function toggleDropdown(id) {
        var dropdown = document.getElementById(id);
        dropdown.classList.toggle("active");
    }
</script>

        </div>
        <div class="content">
            <div class="nav">
                <div class="dropdown">
                    <button class="ldropdown"><?php echo $data["username"];?></button>
                    <div class="dropdown-content">
                        <a href="index.php?halaman=profil" class="fas fa-user-circle"> Profil</a>
                        <a href="logout.php" class="fa fa-sign-out-alt"> Logout</a>
                    </div>
                </div>
            <div class="bodycontent">
                <?php
                if (isset($_GET['halaman'])) {
                    if ($_GET['halaman'] == "profil") {
                        include 'profil.php';
                    } else if ($_GET['halaman'] == "editprofil") {
                        include 'editprofil.php';
                    } else if ($_GET['halaman'] == "datakaryawan") {
                        include 'datakaryawan.php';
                    } else if ($_GET['halaman'] == "dataobat") {
                        include 'dataobat.php';
                    } else if ($_GET['halaman'] == "editkaryawan") {
                        include 'editkaryawan.php';
                    } else if ($_GET['halaman'] == "tambahkaryawan") {
                        include 'tambahkaryawan.php';
                    } else if ($_GET['halaman'] == "editobat") {
                        include 'editobat.php';
                    } else if ($_GET['halaman'] == "tambahobat") {
                        include 'tambahobat.php';
                    } else if ($_GET['halaman'] == "hapusobat") {
                        include 'hapusobat.php';
                    } else if ($_GET['halaman'] == "hapuskaryawan") {
                        include 'hapuskaryawan.php';
                    } else if ($_GET['halaman'] == "datatransaksi") {
                        include 'datatransaksi.php';
                    } else if ($_GET['halaman'] == "tambahtransaksi") {
                        include 'tambahtransaksi.php';
                    } else if ($_GET['halaman'] == "hapustransaksi") {
                        include 'hapustransaksi.php';
                    } else if ($_GET['halaman'] == "datasupplier") {
                        include 'datasupplier.php';
                    } else if ($_GET['halaman'] == "editsupplier") {
                        include 'editsupplier.php';
                    } else if ($_GET['halaman'] == "tambahsupplier") {
                        include 'tambahsupplier.php';
                    } else if ($_GET['halaman'] == "hapussupplier") {
                        include 'hapussupplier.php';
                    } else if ($_GET['halaman'] == "unauthorized") {
                        include 'unauthorized.php';    
                    } else {
                        include 'home.php';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>