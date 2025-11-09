<?php
include_once 'functions.php';

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$transaksi = query("SELECT * FROM transaksi ");
if (isset($_POST["cari"])) {
    $dataobat = caritransaksi($_POST["keyword"]);
}

?>
<div class="halaman">
    <h1>Data Transaksi</h1>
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
                <td>Tanggal Transaksi</td>
                <td>Nama Staff</td>
                <td>Nama Pembeli</td>
                <td>Obat Terjual</td>
                <td>Grand Total</td>
                <td>Aksi</td>
            </tr>
        </thead>
        <?php $no = 1; ?>
        <?php foreach ($transaksi as $row) : ?>
            <tbody>
                <tr>
                    <td><?= $no; ?></td>
                    <td><?= $row["tanggal_transaksi"]; ?></td>
                    <td><?= $row["nama_staff"]; ?></td>
                    <td><?= $row["nama_pembeli"]; ?></td>
                    <td><?= $row["obat_terjual"]; ?></td>
                    <td><?= $row["grand_total"]; ?> </td>
                    <td>
                        <form action="hapustransaksi.php" method="post">
                            <input type="hidden" name="id_transaksi" value="<?= $row["id"]; ?>">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda ingin menghapus data ini?');"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>
            <?php $no++;
        endforeach; ?>
            </tbody>
    </table>
</div>
</body>

</html>
