<?php
require_once "functions.php";

$data = $_SESSION["user"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $data["id"];
    $username = $_POST["username"];
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $jabatan = $_POST["jabatan"];
    $handphone = $_POST["handphone"];
    $password = $_POST["password"];
    // Menggunakan foto yang sudah ada sebelumnya jika tidak ada foto baru diupload
    $foto = $data["foto"];
    
    // Cek apakah ada file foto yang diupload
    if (!empty($_FILES["foto"]["name"])) {
        $foto = $_FILES["foto"]["name"];
        $tmp_foto = $_FILES["foto"]["tmp_name"];
        move_uploaded_file($tmp_foto, "assets/img/$foto");
    }

    $data_update = [
        "id" => $id,
        "username" => $username,
        "nama" => $nama,
        "email" => $email,
        "jabatan" => $jabatan,
        "handphone" => $handphone,
        "password" => $password,
        "foto" => $foto
    ];

    if (ubahprofil($data_update)) {
        $_SESSION["user"] = $data_update;
        header("Location: profil.php");
        exit;
    } else {
        echo "Gagal mengubah profil.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
</head>
<body>
    <div class="container">
        <div class="img-container">
            <img src="assets/img/<?php echo $data['foto']; ?>" alt="Foto Profil" class="rounded-circle">
        </div>
        <form action="" method="POST" enctype="multipart/form-data">
            <div>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo $data['username']; ?>">
            </div>
            <div>
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?php echo $data['nama']; ?>">
            </div>
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo $data['email']; ?>">
            </div>
            <div>
                <label for="jabatan">Jabatan</label>
                <select name="jabatan" id="jabatan" required>
                    <option value="">-</option>
                    <option value="Kasir" <?php if ($data['jabatan'] == 'Kasir') echo 'selected'; ?>>Kasir</option>
                    <option value="Admin" <?php if ($data['jabatan'] == 'Admin') echo 'selected'; ?>>Admin</option>
                    <option value="IT Maintenance" <?php if ($data['jabatan'] == 'IT Maintenance') echo 'selected'; ?>>IT Maintenance</option>
                    <option value="Apoteker" <?php if ($data['jabatan'] == 'Apoteker') echo 'selected'; ?>>Apoteker</option>
                </select>
            </div>
            <div>
                <label for="handphone">No Handphone</label>
                <input type="text" id="handphone" name="handphone" value="<?php echo $data['handphone']; ?>">
            </div>
            <div>
                <label for="password">Password</label>
                <span class="password-container">
                    <input type="password" id="password-field" name="password" value="<?php echo $data['password']; ?>">
                    <i id="toggle-icon" class="fas fa-eye toggle-icon" onclick="togglePasswordVisibility()"></i>
                </span>
            </div>
            <div>
                <label for="foto">Foto Profil</label>
                <?php if (!empty($data['foto'])) : ?>
                    <img src="assets/img/<?php echo $data['foto']; ?>" alt="Foto Profil" style="width: 100px;">
                <?php else : ?>
                    <p>Belum ada foto profil.</p>
                <?php endif; ?>
                <input type="file" id="foto" name="foto">
            </div>
            <div class="button-container">
                <button type="submit">Simpan Perubahan</button>
                <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php?halaman=profil'">Kembali</button>
            </div>
        </form>
    </div>
    <?php addPasswordToggleScript(); ?>
</body>
</html>
