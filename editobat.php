<?php

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
$id = $_GET["id"];
$result = mysqli_query($conn, "SELECT * FROM dataobat WHERE id = $id");
$row = mysqli_fetch_assoc($result);
if (isset($_POST["ubahdataobat"])) {
    if (ubahobat($_POST) > 0) {
        echo "<script>
        alert('Data berhasil diubah');
        </script>";
        header("Location: index.php?halaman=dataobat");
    } else {
        echo mysqli_error($conn);
    }
}

$daftarSupplier = getDaftarSupplier();

?>

<div class="halaman">
    <h1>Ubah Data Obat</h1>
</div>
<div class="data">
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo $row["id"] ?>" />
        <p>
            <label>Nama Obat :</label>
            <input type="text" name="nama" placeholder="Nama Obat..." value="<?php echo $row["nama"]; ?>" required />
        </p>
        <p>
            <label>Kode Obat :</label>
            <input disabled type="text" name="kode" placeholder="Kode Obat..." value="<?php echo $row["kode"]; ?>" required />
        </p>
        <p>
            <label for="kategori">Kategori :</label>
            <select name="kategori" id="kategori" required>
                <option value="<?php echo $row["kategori"]; ?>"><?php echo $row["kategori"]; ?></option>
                <option value="">-</option>
                <option value="Tablet Bebas" required>Tablet Bebas</option>
                <option value="Sirup" required>Sirup</option>
                <option value="C" required>C</option>
                <option value="D" required>D</option>
            </select>
        </p>
        <p>
            <label for="supplier">Supplier :</label>
            <select name="supplier" required autocomplete="off">
                <option value="">Pilih Supplier</option>
                <?php foreach ($daftarSupplier as $supplier) : ?>
            <option value="<?php echo $supplier; ?>"><?php echo $supplier; ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="stok" min="0">Stok :</label>
            <input type="number" name="stok" placeholder="Stok..." min="0" value="<?php echo $row["stok"]; ?>" required />
        </p>
        <p>
            <label for="harga_beli">Harga Beli :</label>
            <input type="number" name="harga_beli" placeholder="Harga Beli..." min="0"  value="<?php echo $row["harga_beli"]; ?>" required />
        </p>
        <p>
            <label for="harga_jual">Harga Jual :</label>
            <input type="number" name="harga_jual" placeholder="Harga Jual..." min="0" value="<?php echo $row["harga_jual"]; ?>" required />
        </p>
        <button type="submit" name="ubahdataobat">Ubah data</style=></button>
        <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php?halaman=dataobat'">Kembali</button>

    </form>
</div>