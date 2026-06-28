<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role'] != 'user'){
    die("Akses ditolak!");
}

if(!isset($_GET['id'])){
    header("Location: daftar_buku.php");
    exit;
}

$userId = $_SESSION['id'];
$bukuId = $_GET['id'];

// Cek buku
$buku = mysqli_query($conn,
    "SELECT * FROM buku WHERE id='$bukuId'"
);

$dataBuku = mysqli_fetch_assoc($buku);

if(!$dataBuku){
    die("Buku tidak ditemukan!");
}

if($dataBuku['stok'] <= 0){
    die("Stok buku habis!");
}

// Simpan peminjaman
mysqli_query($conn,
    "INSERT INTO peminjaman(
        user_id,
        buku_id,
        tanggal_pinjam,
        status
    )
    VALUES(
        '$userId',
        '$bukuId',
        CURDATE(),
        'dipinjam'
    )"
);

// Kurangi stok
mysqli_query($conn,
    "UPDATE buku
     SET stok = stok - 1
     WHERE id='$bukuId'"
);

echo "
<script>
alert('Buku berhasil dipinjam!');
window.location='daftar_buku.php';
</script>
";
?>
