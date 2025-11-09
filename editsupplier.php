<?php
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"];
$result = mysqli_query($conn, "SELECT * FROM supplier WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST["ubahdatasupplier"])) {
    if (ubahsupplier($_POST) > 0) {
        echo "<script>
        alert('Data berhasil diubah');
        window.location.href='index.php?halaman=datasupplier';
        </script>";
        exit;
    } else {
        echo mysqli_error($conn);
    }
}
?>

<div class="halaman">
    <h1>Ubah Data Supplier</h1>
</div>
<div class="data">
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo $row["id"] ?>" />
        <p>
            <label>Nama :</label>
            <input type="text" name="nama" placeholder="Nama Supplier..." value="<?php echo $row["nama"]; ?>" required />
        </p>
        <p>
            <label>ID :</label>
            <input type="text" name="kode" placeholder="ID Supplier..." value="<?php echo $row["kode"]; ?>" required />
        </p>
        <p>
            <label for="email">Email :</label>
            <input type="email" name="email" placeholder="Email Supplier..." value="<?php echo $row["email"]; ?>" required />
        </p>
        <p>
            <label for="kontak">Kontak :</label>
            <input type="text" name="kontak" placeholder="Kontak Supplier..." value="<?php echo $row["kontak"]; ?>" required />
        </p>
        <p>
            <label for="alamat">Alamat :</label>
            <textarea name="alamat" rows="4" placeholder="Alamat Supplier..." required><?php echo $row["alamat"]; ?></textarea>
        </p>

        <button type="submit" name="ubahdatasupplier">Ubah data</button>
        <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php?halaman=datasupplier'">Kembali</button>
    </form>
</div>
