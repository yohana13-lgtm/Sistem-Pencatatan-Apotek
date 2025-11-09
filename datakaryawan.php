<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
</head>
<body>

<?php
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
$pegawai = query("SELECT * FROM karyawan ");

if (isset($_POST["cari"])) {
    $pegawai = carikaryawan($_POST["keyword"]);
}
?>
<div class="halaman">
    <h1>Data Karyawan</h1>
</div>
<li>
    <form action="" method="post">
        <input class="label-cari" type="text" name="keyword" placeholder="Masukkan pencarian anda" autocomplete="off" autofocus>
        <button class="btncari" type="submit" name="cari">Cari</button>
    </form>
</li>
<div class="data">
    <table border="1" style="text-align : center;">
        <thead>
            <tr>
                <td>No</td>
                <td>Nama Lengkap</td>
                <td>Jabatan</td>
                <td>Email</td>
                <td>No Handphone</td>
                <td>Alamat</td>
                <td>Jenis Kelamin</td>
                <td>Agama</td>
                <td>Foto</td>
                <td>Aksi</td>
            </tr>
        </thead>
        <?php $no = 1; ?>
        <?php foreach ($pegawai as $row) : ?>
            <tr>
                <td><?= $no; ?></td>
                <td><?= $row["nama"]; ?></td>
                <td><?= $row["jabatan"]; ?></td>
                <td><?= $row["email"]; ?></td>
                <td><?= $row["handphone"]; ?></td>
                <td><?= $row["alamat"]; ?></td>
                <td><?= $row["jenis_kelamin"]; ?></td>
                <td><?= $row["agama"]; ?></td>
                <td><img src="assets/img/<?php echo $row["foto"]; ?>" style="height: 100px; width: 100px; vertical-align: middle;" alt="<?php echo $row['nama']; ?>"></td>
                <td>
                    <a href="index.php?halaman=editkaryawan&id=<?php echo $row["id"]; ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                    <a href="index.php?halaman=hapuskaryawan&id=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda ingin menghapus data ini?');"><i class="fas fa-trash-alt"></i></a>
                </td>
            </tr>
        <?php $no++; endforeach; ?>
    </table>
    <button class="btn btn-primary"><a href="index.php?halaman=tambahkaryawan" style="color: white; text-decoration: none;">Tambah data</a></button>
</div>
</body>
</html>
