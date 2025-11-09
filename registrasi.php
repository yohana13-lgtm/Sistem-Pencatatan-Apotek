<?php
require_once 'functions.php';

if (isset($_POST["register"])) {
    $namaFileBaru = upload();

    if ($namaFileBaru) {
        $_POST['foto'] = $namaFileBaru;

        if (registrasi($_POST) > 0) {
            echo "<script>alert('User baru berhasil ditambahkan');</script>";
            header("Location: login.php");
        } else {
            echo mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi - Ann's Apotek</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <h2 class="text-center mt-5">Registrasi Ann's Apotek</h2>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap:</label>
                        <input type="text" class="form-control" name="nama" placeholder="Nama lengkap..." required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" class="form-control" name="username" placeholder="Username..." required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" class="form-control" name="email" placeholder="Email..." required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" class="form-control" name="password" placeholder="Password..." required>
                    </div>
                    <div class="form-group">
                        <label for="copassword">Konfirmasi Password:</label>
                        <input type="password" class="form-control" name="copassword" placeholder="Konfirmasi Password..." required>
                    </div>
                    <div class="form-group">
                        <label for="handphone">No Handphone:</label>
                        <input type="number" class="form-control" name="handphone" placeholder="Handphone..." required>
                    </div>
                    <div class="form-group">
                        <label for="jabatan">Jabatan:</label>
                        <select class="form-control" name="jabatan" id="jabatan" required>
                            <option value="">-</option>
                            <option value="Kasir">Kasir</option>
                            <option value="Admin">Admin</option>
                            <option value="IT Maintenance">IT Maintenance</option>
                            <option value="Apoteker">Apoteker</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="foto">Foto:</label>
                        <input type="file" class="form-control-file" name="foto" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-primary" name="register">Daftar</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
