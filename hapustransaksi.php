<?php
include_once 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_transaksi'])) {
    $id_transaksi = $_POST['id_transaksi'];

    // Ambil data transaksi untuk mendapatkan informasi obat yang dibeli beserta jumlahnya
    $query = "SELECT obat_terjual FROM transaksi WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_bind_result($stmt, $obat_terjual);
        mysqli_stmt_fetch($stmt);

        // Ubah string obat_terjual menjadi array untuk mendapatkan kode obat dan jumlahnya
        $obat_terjual_array = explode(', ', $obat_terjual);
        
        // Perbarui stok obat untuk setiap obat yang dibeli
        foreach ($obat_terjual_array as $obat) {
            $obat_info = explode(' (', $obat);
            $kode_obat = substr($obat_info[0], 0, strpos($obat_info[0], ' - '));
            $jumlah = intval(substr($obat_info[1], 0, -1));

            // Mengembalikan jumlah obat dan menambahkan stok obat
            $query_update_stok = "UPDATE dataobat SET stok = stok + ? WHERE kode = ?";
            $stmt_update_stok = mysqli_prepare($conn, $query_update_stok);
            mysqli_stmt_bind_param($stmt_update_stok, "is", $jumlah, $kode_obat);
            mysqli_stmt_execute($stmt_update_stok);
            mysqli_stmt_close($stmt_update_stok);
        }

        // Hapus transaksi dari database
        $query_delete_transaksi = "DELETE FROM transaksi WHERE id = ?";
        $stmt_delete_transaksi = mysqli_prepare($conn, $query_delete_transaksi);
        mysqli_stmt_bind_param($stmt_delete_transaksi, "i", $id_transaksi);
        mysqli_stmt_execute($stmt_delete_transaksi);
        mysqli_stmt_close($stmt_delete_transaksi);

        header("Location: index.php?halaman=datatransaksi");
        exit();
    } else {
        echo "Transaksi tidak ditemukan.";
    }
    mysqli_stmt_close($stmt);
}
?>
