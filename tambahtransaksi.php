<?php
include_once 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_pembeli = $_POST['nama_pembeli'];

    // Inisialisasi obat_terjual dan grand total
    $obat_terjual_array = [];
    $grand_total = 0;

    // Loop melalui baris tabel transaksi untuk mengambil data obat_terjual dan menghitung grand total
    if (isset($_POST['obat_kode'])) {
        $obat_kode = $_POST['obat_kode'];
        $jumlah = $_POST['jumlah'];
        for ($i = 0; $i < count($obat_kode); $i++) {
            // Mengambil nama obat dan harga jual dari kode obat
            $query_nama_obat = "SELECT nama, harga_jual, stok FROM dataobat WHERE kode = ?";
            $stmt_nama_obat = mysqli_prepare($conn, $query_nama_obat);
            mysqli_stmt_bind_param($stmt_nama_obat, "s", $obat_kode[$i]);
            mysqli_stmt_execute($stmt_nama_obat);
            mysqli_stmt_store_result($stmt_nama_obat);
            mysqli_stmt_bind_result($stmt_nama_obat, $nama_obat, $harga_jual, $stok);
            mysqli_stmt_fetch($stmt_nama_obat);
            mysqli_stmt_close($stmt_nama_obat);

            // Cek stok obat
            if ($jumlah[$i] > $stok) {
                echo "Stok obat '$nama_obat' tidak mencukupi.";
                exit(); // Stop eksekusi jika stok tidak mencukupi
            }

            // Simpan data obat yang terjual ke dalam array
            $obat_terjual_array[] = [
                'nama_obat' => $nama_obat,
                'jumlah' => $jumlah[$i]
            ];

            // Menghitung total harga per obat dan menambahkannya ke grand total
            $total_harga_obat = $harga_jual * $jumlah[$i];
            $grand_total += $total_harga_obat;
        }
    }

    // Mengonversi array obat_terjual ke dalam format string
    $obat_terjual = '';
    foreach ($obat_terjual_array as $obat) {
        $obat_terjual .= $obat['nama_obat'] . ' (' . $obat['jumlah'] . ')';
        $obat_terjual .= ', ';
    }
    // Menghapus koma dan spasi terakhir dari string obat_terjual
    $obat_terjual = rtrim($obat_terjual, ', ');

    // Memasukkan data transaksi ke dalam database
    $query = "INSERT INTO transaksi (tanggal_transaksi, nama_staff, nama_pembeli, obat_terjual, grand_total) VALUES (NOW(), ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssd", $_SESSION['user']['username'], $nama_pembeli, $obat_terjual, $grand_total);
    mysqli_stmt_execute($stmt);

    // Kurangi Stok Setelah Transaksi Ditambahkan
    if ($stmt) {
        for ($i = 0; $i < count($obat_kode); $i++) {
            $query_update_stok = "UPDATE dataobat SET stok = stok - ? WHERE kode = ?";
            $stmt_update_stok = mysqli_prepare($conn, $query_update_stok);
            mysqli_stmt_bind_param($stmt_update_stok, "is", $jumlah[$i], $obat_kode[$i]);
            mysqli_stmt_execute($stmt_update_stok);
        }
    }

    if ($stmt) {
        header("Location: index.php?halaman=datatransaksi");
        exit();
    } else {
        echo "Gagal menambahkan transaksi.";
    }
    mysqli_stmt_close($stmt);
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <?php include_once 'functions.php'; ?>
</head>
<body>

<div class="container">
    <h1>Tambah Transaksi</h1>
    <p>Nama Staff: <?php echo isset($_SESSION['user']) ? $_SESSION['user']['username'] : ''; ?></p>
    <p id="current_time">Tanggal Transaksi: </p>
    <form action="#" method="post">
        <label for="nama_pembeli">Nama Pembeli:</label>
        <input type="text" id="nama_pembeli" name="nama_pembeli" required><br><br>
        <label for="obat">Obat:</label>
        <select name="obat" id="obat">
            <option value="">Pilih Obat</option>
            <?php
            $query = "SELECT * FROM dataobat";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row['kode'] . "'>" . $row['kode'] . " - " . $row['nama'] . " - " . $row['harga_jual'] . "</option>";
            }
            ?>
        </select>

        <button type="button" onclick="tambahObat()">Tambah</button><br><br>
        
        <!-- Tabel transaksi -->
        <table id="tabel_transaksi">
            <thead>
                <tr>
                    <th>Kode Obat</th>
                    <th>Nama Obat</th>
                    <th>Harga Jual</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- Baris data transaksi akan ditambahkan dinamis -->
            </tbody>
        </table>
        
        <!-- Grand Total -->
        <div class="grand-total">
            <strong>Grand Total: </strong> <span id="grand_total">0</span>
        </div>
        
        <button type="submit">Simpan Transaksi</button>
    </form>
</div>
<?php printUpdateTimeScript(); ?>
<?php printGrandTotalScript(); ?>

</body>
</html>