<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
</head>
<body>

<?php
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
$dataobat = query("SELECT * FROM dataobat ");

if (isset($_POST["cari"])) {
    $dataobat = cariobat($_POST["keyword"]);
}
?>

<div class="halaman">
    <h1>Data Obat</h1>
</div>
<li>
    <form action="" method="post">
        <input class="label-cari" type="text" name="keyword" placeholder="Masukkan pencarian anda" autocomplete="off">
        <button class="btncari" type="submit" name="cari">Cari</button>
    </form>
</li>
<div class="data">
    <table border="1" style="text-align : center;">
        <thead>
            <tr>
                <td>No</td>
                <td>Nama Obat</td>
                <td>Kode Obat</td>
                <td>Kategori</td>
                <td>Supplier</td>
                <td>Stok</td>
                <td>Harga Beli</td>
                <td>Harga Jual</td>
                <td>Aksi</td>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($dataobat as $row) : ?>
                <tr>
                    <td><?= $no; ?></td>
                    <td><?= $row["nama"]; ?></td>
                    <td><?= $row["kode"]; ?></td>
                    <td><?= $row["kategori"]; ?></td>
                    <td><?= $row["supplier"]; ?></td>
                    <td><?= $row["stok"]; ?> </td>
                    <td><?= $row["harga_beli"]; ?></td>
                    <td><?= $row["harga_jual"]; ?></td>
                    <td>
                        <a href="index.php?halaman=editobat&id=<?php echo $row["id"]; ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                        <a href="index.php?halaman=hapusobat&id=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda ingin menghapus data ini?');"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <?php $no++; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
    <button class="btn btn-primary"><a href="index.php?halaman=tambahobat" style="color: white; text-decoration: none;">Tambah data</a></button>
</div>
</body>
</html>
