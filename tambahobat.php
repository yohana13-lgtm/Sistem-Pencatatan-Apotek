<?php
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST["tambahobat"])) {
    if (tambahobat($_POST) > 0) {
        echo "<script>
        alert('Obat berhasil ditambahkan');
        window.location.href = 'index.php?halaman=dataobat';
        </script>";
    } else {
        echo mysqli_error($conn);
    }
}

$daftarSupplier = getDaftarSupplier();
?>

<div class="halaman">
    <h1>Tambah Data Obat</h1>
</div>
<div class="data">
    <form action="" method="POST">
        <input type="hidden" name="id" />
        <p>
            <label for="nama">Nama Obat :</label>
            <input type="text" name="nama" placeholder="Nama Obat..." required autocomplete="off" />
        </p>
        <p>
            <label for="kode">Kode Obat :</label>
            <input type="text" name="kode" placeholder="Kode Obat..." required autocomplete="off" />
        </p>
        <p>
            <label for="kategori">Kategori :</label>
            <select name="kategori" id="kategori" required autocomplete="off">
                <option value="">-</option>
                <option value="Tablet Bebas">Tablet Bebas</option>
                <option value="Sirup">Sirup</option>
                <option value="C">C</option>
                <option value="D">D</option>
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
            <label for="stok">Stok :</label>
            <input type="number" name="stok" id="stok" placeholder="Stok..." min="0" required autocomplete="off" />
        </p>
        <p>
            <label for="harga_beli">Harga Beli :</label>
            <input type="number" name="harga_beli" placeholder="Harga Beli..." min="0" required autocomplete="off" />
        </p>
        <p>
            <label for="harga_jual">Harga Jual :</label>
            <input type="number" name="harga_jual" placeholder="Harga Jual..." min="0" required autocomplete="off" />
        </p>
        <button type="submit" name="tambahobat">Tambah data</button>
        <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php?halaman=dataobat'">Batal</button>
    </form>
</div>
