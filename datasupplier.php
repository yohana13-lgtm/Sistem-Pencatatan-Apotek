<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Supplier</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
</head>
<body>

<?php
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
$supplier = query("SELECT * FROM supplier ");

if (isset($_POST["cari"])) {
    $dataobat = carisupplier($_POST["keyword"]);
}
?>
<div class="halaman">
    <h1>Data Supplier</h1>
</div>
<li>
    <form action="" method="post">
        <input class="label-cari" type="text" name="keyword" placeholder="masukan pencarian anda" autocomplete="off">
        <button class="btncari" type="submit" name="cari">Cari</button>
    </form>
</li>
<div class="data">
    <table border="1" style="text-align:center;">
        <thead>
            <tr>
                <td>No</td>
                <td>Nama</td>
                <td>ID</td>
                <td>Email</td>
                <td>Kontak</td>
                <td>Alamat</td>
                <td>Aksi</td>
            </tr>
        </thead>
        <?php $no = 1; ?>
        <?php foreach ($supplier as $row) : ?>
            <tbody>
                <tr>
                    <td><?= $no; ?></td>
                    <td><?= $row["nama"]; ?></td>
                    <td><?= $row["kode"]; ?></td>
                    <td><?= $row["email"]; ?></td>
                    <td><?= $row["kontak"]; ?></td>
                    <td><?= $row["alamat"]; ?> </td>
                    <td>
                    <a href="index.php?halaman=editsupplier&id=<?php echo $row["id"]; ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                    <a href="index.php?halaman=hapussupplier&id=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda ingin menghapus data ini?');"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
            <?php $no++;
        endforeach; ?>
            </tbody>
    </table>
    <button><a href="index.php?halaman=tambahsupplier">Tambah data</a></button>
</div>
</body>
</html>
