<?php
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST["tambahsupplier"])) {
    // var_dump($_POST["tambahsupplier"]); // Opsional, untuk debugging
    if (tambahsupplier($_POST) > 0) {
        echo "<script>
        alert('Supplier berhasil ditambahkan');
        window.location.href='index.php?halaman=datasupplier';
        </script>";
        exit;
    } else {
        echo mysqli_error($conn);
    }
}
?>
<div class="halaman">
    <h1>Tambah Data Supplier</h1>
</div>
<div class="data">
    <form action="" method="POST">
        <input type="hidden" name="id" />
        <p>
            <label for="nama">Nama :</label>
            <input type="text" name="nama" placeholder="Nama Supplier..." required autocomplete="off" />
        </p>
        <p>
            <label for="kode">ID :</label>
            <input type="text" name="kode" placeholder="ID Supplier..." required autocomplete="off" />
        </p>
        <p>
            <label for="email">Email :</label>
            <input type="email" name="email" placeholder="Email Supplier..." required autocomplete="off" />
        </p>
        <p>
            <label for="kontak">Kontak :</label>
            <input type="text" name="kontak" placeholder="Kontak Supplier..." required autocomplete="off" />
        </p>
        <p>
            <label for="alamat">Alamat :</label>
            <textarea name="alamat" rows="4" placeholder="Alamat Supplier..." required autocomplete="off"></textarea>
        </p>
        <button type="submit" name="tambahsupplier">Tambah data</button>
        <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php?halaman=datasupplier'">Batal</button>
    </form>
</div>
