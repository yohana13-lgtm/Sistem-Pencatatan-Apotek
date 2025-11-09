<?php 
$conn = mysqli_connect("localhost", "root", "", "apt");

function registrasi($data){
    global $conn;

    $nama = $data["nama"] ?? "";
    $username = strtolower(stripslashes($data["username"])) ?? "";
    $email = $data["email"] ?? "";
    $password = mysqli_real_escape_string($conn, $data["password"]) ?? "";
    $copassword = mysqli_real_escape_string($conn, $data["copassword"]) ?? "";
    $handphone = $data["handphone"] ?? "";
    $jabatan = $data["jabatan"] ?? "";
    $foto = $data["foto"] ?? ""; 

    // Cek apakah username sudah ada atau belum
    $result = mysqli_query($conn, "SELECT username FROM users WHERE username ='$username'");
    if (mysqli_fetch_assoc($result)) {
        echo "<script>
        alert('Username telah terdaftar');
        </script>";
        return false;
    }

    // Validasi password dan konfirmasi password
    if ($password !== $copassword) {
        echo "<script>
        alert('Konfirmasi password tidak sesuai');
        </script>";
        return false;
    }

    mysqli_query($conn, "INSERT INTO users (nama, username, email, password, handphone, foto, jabatan) VALUES
                ('$nama', '$username', '$email', '$password', '$handphone', '$foto', '$jabatan') ");  
                
    return mysqli_affected_rows($conn);
}

function addPasswordToggleScript() {
    echo "
    <script>
        function togglePasswordVisibility() {
            const passwordField = document.getElementById('password-field');
            const toggleIcon = document.getElementById('toggle-icon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
    ";
}



function tambahkaryawan($data){
    global $conn;

    $nama = $data["nama"];
    $email = $data["email"];
    $jabatan = $data["jabatan"];
    $handphone = $data["handphone"];
    $alamat = $data["alamat"];
    $domisili = $data["domisili"];
    $jenis_kelamin = $data["jenis_kelamin"];
    $agama = $data["agama"];
    $foto = upload(); 
    
    if (!$foto){
        return false;
    }

    mysqli_query($conn, "INSERT INTO karyawan (nama, email, jabatan, handphone, alamat, domisili, jenis_kelamin, agama, foto) VALUES
                ('$nama', '$email', '$jabatan', '$handphone', '$alamat', '$domisili', '$jenis_kelamin', '$agama', '$foto') ");  
                
    return mysqli_affected_rows($conn);
}

function ubahkaryawan($data){
    global $conn;

    $id = $data["id"];
    $nama = $data ["nama"];
    $email =  $data ["email"];
    $jabatan = $data ["jabatan"];
    $handphone = $data ["handphone"];
    $alamat = $data ["alamat"];
    $domisili = $data ["domisili"];
    $jenis_kelamin = $data ["jenis_kelamin"];
    $agama = $data ["agama"];
    $foto = $data ["foto"];

    mysqli_query($conn, "UPDATE karyawan SET
                nama = '$nama',
                email = '$email',
                jabatan = '$jabatan',
                handphone = '$handphone',
                alamat = '$alamat',
                domisili ='$domisili',
                jenis_kelamin = '$jenis_kelamin',
                agama = '$agama',
                foto = '$foto'
                WHERE id = $id
    ");

    return mysqli_affected_rows($conn);
}
function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

function carikaryawan($keyword){
    $query = "SELECT * FROM karyawan WHERE
    nama LIKE '%$keyword%' OR
    jabatan LIKE '%$keyword%' OR
    email LIKE '%$keyword%' OR
    handphone LIKE '%$keyword%' OR
    alamat LIKE '%$keyword%' OR
    domisili LIKE '%$keyword%' OR
    jenis_kelamin LIKE '%$keyword%' OR
    agama LIKE '%$keyword%'";
    return query($query);
}
function hapuskaryawan($id){
    global $conn;

    mysqli_query($conn, "DELETE FROM karyawan WHERE id=$id");

    return mysqli_affected_rows($conn);
}

function tambahobat($data){
    global $conn;

    $nama = $data["nama"];
    $kode = $data["kode"];
    $kategori = $data["kategori"];
    $supplier = $data["supplier"];
    $stok = $data["stok"];
    $harga_beli = $data["harga_beli"];
    $harga_jual = $data["harga_jual"];

    // Cek apakah nama obat sudah ada atau belum
    $result = mysqli_query($conn, "SELECT nama FROM dataobat WHERE nama ='$nama'");
    if (mysqli_fetch_assoc($result)) {
        echo "<script>
        alert('Obat telah tersedia');
        </script>";
        return false;
    }

    mysqli_query($conn, "INSERT INTO dataobat (nama, kode, kategori, supplier, stok, harga_beli, harga_jual) VALUES ('$nama','$kode','$kategori','$supplier','$stok','$harga_beli','$harga_jual')");  

    return mysqli_affected_rows($conn);
}

function ubahobat($data){
    global $conn;
    $id = $data["id"];
    $nama = $data ["nama"];
    $kategori=  $data ["kategori"];
    $supplier = $data ["supplier"];
    $stok = $data["stok"];
    $harga_beli = $data ["harga_beli"];
    $harga_jual = $data ["harga_jual"];

    mysqli_query($conn, "UPDATE dataobat SET
                nama = '$nama',
                kategori = '$kategori',
                supplier = '$supplier',
                stok = '$stok',
                harga_beli ='$harga_beli',
                harga_jual = '$harga_jual'
                WHERE id = $id
    ");

    return mysqli_affected_rows($conn);
}

function hapusobat ($id){
    global $conn;

    mysqli_query($conn, "DELETE FROM dataobat WHERE id=$id");

    return mysqli_affected_rows($conn);
}

function cariobat($keyword){
    $query = "SELECT * FROM dataobat WHERE
    nama LIKE '%$keyword%' OR
    kategori LIKE '%$keyword%' OR
    supplier LIKE '%$keyword%' OR
    stok LIKE '%$keyword%' OR
    harga_beli LIKE '%$keyword%' OR
    harga_jual LIKE '%$keyword%'";
    return query($query);
}


function tambahsupplier($data){
    global $conn;
    $nama = $data ["nama"];
    $kode = $data["kode"];
    $email=  $data ["email"];
    $kontak = $data ["kontak"];
    $alamat = $data["alamat"];

    $result = mysqli_query($conn, "SELECT nama FROM supplier WHERE nama ='$nama'");
    if (mysqli_fetch_assoc($result)) {
        echo "<script>
        alert('Supplier telah ditambahkan');
        </script>";
        return false;
    }

    mysqli_query($conn, "INSERT INTO supplier (nama, kode, email, kontak, alamat) VALUES ('$nama', '$kode', '$email', '$kontak', '$alamat')");

    return mysqli_affected_rows($conn);
}

function ubahsupplier($data){
    global $conn;
    $id = $data["id"];
    $nama = $data ["nama"];
    $kode = $data["kode"];
    $email=  $data ["email"];
    $kontak = $data ["kontak"];
    $alamat = $data["alamat"];

    mysqli_query($conn, "UPDATE supplier SET
                nama = '$nama',
                kode = '$kode',
                email = '$email',
                kontak = '$kontak',
                alamat ='$alamat'
                WHERE id = $id
    ");

    return mysqli_affected_rows($conn);
}

function hapussupplier ($id){
    global $conn;

    mysqli_query($conn, "DELETE FROM supplier WHERE id=$id");

    return mysqli_affected_rows($conn);
}

function carisupplier($keyword){
    $query = "SELECT * FROM supplier WHERE
    nama LIKE '%$keyword%' OR
    kode LIKE '%$keyword%' OR
    email LIKE '%$keyword%' OR
    kontak LIKE '%$keyword%' OR
    alamat LIKE '%$keyword%'";
    return query($query);
}

function getDaftarSupplier() {
    global $conn;
    $query = "SELECT nama FROM supplier";
    $result = mysqli_query($conn, $query);
    $daftarSupplier = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $daftarSupplier[] = $row['nama'];
    }
    return $daftarSupplier;
}

function upload(){
    $namaFile = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error = $_FILES['foto']['error'];
    $tmpName = $_FILES['foto']['tmp_name'];

    if($error === 4){
        echo "<script>
        alert('pilih gambar terlebih dahulu!');
        </script>";
        return false;
    }
    $ekstensiValid = ['jpg','jpeg','png'];
    $ekstensiGambar = explode('.',$namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if(!in_array($ekstensiGambar, $ekstensiValid)){
        echo "<script>alert('Upload Gambar!!');</script>";
    }
    if($ukuranFile > 1000000){
        echo "<script>Maksimal ukuran gambar yaitu 1 MB</script>";
    }
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;
    move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);
    
    return $namaFileBaru;
}

function ubahprofil($data){
    global $conn;

    $id = $data["id"];
    $nama = $data ["nama"];
    $email =  $data ["email"];
    $jabatan = $data ["jabatan"];
    $handphone = $data ["handphone"];
    $foto = $data ["foto"];

    mysqli_query($conn, "UPDATE users SET
                nama = '$nama',
                email = '$email',
                jabatan = '$jabatan',
                handphone = '$handphone',
                foto = '$foto'
                WHERE id = $id
    ");

    return mysqli_affected_rows($conn);
}


function printGrandTotalScript() {
    echo '<script>
    let grandTotal = 0;

    function tambahObat() {
        const obatSelect = document.getElementById(\'obat\');
        const selectedObat = obatSelect.options[obatSelect.selectedIndex];
        const kodeObat = selectedObat.value;
        const namaObat = selectedObat.text.split(\' - \')[1];
        const hargaJual = parseFloat(selectedObat.text.split(\' - \')[2]);

        const jumlahInput = document.createElement(\'input\');
        jumlahInput.type = \'number\';
        jumlahInput.className = \'jumlah_obat\';
        jumlahInput.name = \'jumlah[]\';
        jumlahInput.value = 1; // Nilai default
        jumlahInput.addEventListener(\'change\', function() {
            hitungTotalHarga(this);
        });

        const tabelTransaksi = document.getElementById(\'tabel_transaksi\').getElementsByTagName(\'tbody\')[0];
        const newRow = tabelTransaksi.insertRow();

        const cellKodeObat = newRow.insertCell(0);
        const cellNamaObat = newRow.insertCell(1);
        const cellHargaJual = newRow.insertCell(2);
        const cellJumlah = newRow.insertCell(3);
        const cellTotalHarga = newRow.insertCell(4);
        const cellAksi = newRow.insertCell(5);

        const inputObat = document.createElement(\'input\');
        inputObat.type = \'hidden\';
        inputObat.name = \'obat_kode[]\';
        inputObat.value = kodeObat;
        newRow.appendChild(inputObat);

        cellKodeObat.innerHTML = kodeObat;
        cellNamaObat.innerHTML = namaObat;
        cellHargaJual.innerHTML = hargaJual;
        cellJumlah.appendChild(jumlahInput);
        cellTotalHarga.innerHTML = hargaJual; // Total harga awal adalah harga jual
        cellAksi.innerHTML = `<button type="button" onclick="hapusObat(this)"><i class="fas fa-trash-alt" style="color: red;"></i></button>`;
        grandTotal += hargaJual;
        document.getElementById(\'grand_total\').textContent = grandTotal.toFixed(2);
    }

    function hitungTotalHarga(inputJumlah) {
        const row = inputJumlah.parentNode.parentNode;
        const hargaJual = parseFloat(row.cells[2].textContent);
        const jumlah = parseFloat(inputJumlah.value);
        const totalHarga = hargaJual * jumlah;
        row.cells[4].textContent = totalHarga;

        // Hitung ulang grand total
        grandTotal = 0;
        const tabelTransaksi = document.getElementById(\'tabel_transaksi\').getElementsByTagName(\'tbody\')[0];
        for (let i = 0; i < tabelTransaksi.rows.length; i++) {
            const rowJumlah = parseFloat(tabelTransaksi.rows[i].cells[3].getElementsByTagName(\'input\')[0].value);
            const rowHarga = parseFloat(tabelTransaksi.rows[i].cells[2].textContent);
            grandTotal += rowJumlah * rowHarga;
        }
        document.getElementById(\'grand_total\').textContent = grandTotal.toFixed(2);
    }

    function hapusObat(button) {
        const row = button.parentNode.parentNode;
        const totalHarga = parseFloat(row.cells[4].textContent);
        grandTotal -= totalHarga;
        document.getElementById("grand_total").textContent = grandTotal.toFixed(2);
        row.remove();
    }
</script>';
}


function printUpdateTimeScript() {
    echo '<script>
        function updateTime() {
            var currentTime = new Date();
            var hours = currentTime.getHours();
            var minutes = currentTime.getMinutes();
            var seconds = currentTime.getSeconds();

            hours = (hours < 10 ? "0" : "") + hours;
            minutes = (minutes < 10 ? "0" : "") + minutes;
            seconds = (seconds < 10 ? "0" : "") + seconds;

            document.getElementById("current_time").innerHTML = "Tanggal Transaksi: " + currentTime.getFullYear() + "-" + (currentTime.getMonth() + 1) + "-" + currentTime.getDate() + " " + hours + ":" + minutes + ":" + seconds;

            setTimeout(updateTime, 1000);
        }

        updateTime(); // Panggil fungsi untuk pertama kali saat halaman dimuat
    </script>';
}

function caritransaksi($keyword){
    $query = "SELECT * FROM transaksi WHERE
    tanggal_transaksi LIKE '%$keyword%' OR
    nama_staff LIKE '%$keyword%' OR
    nama_pembeli LIKE '%$keyword%' OR
    obat_terjual LIKE '%$keyword%' OR
    grand_total LIKE '%$keyword%'";
    return query($query);
}

?>

