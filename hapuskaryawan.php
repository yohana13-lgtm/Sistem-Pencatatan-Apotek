<?php
if (isset($_SESSION["user"]) && $_SESSION["user"]["jabatan"] !== "Admin") {
    header("Location: index.php?halaman=unauthorized");
    exit;
}

$id = $_GET["id"];

    if(hapuskaryawan($id)>0){
        echo"<script> alert('data berhasil dihapus');
        document.location.href = 'index.php?halaman=datakaryawan';
        </script>";
    }
    else{
        echo"<script> alert('data gagal dihapus');
        document.location.href = 'index.php?halaman=datakaryawan';
        </script>";
    }

?>