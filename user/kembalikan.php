<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn,
    "SELECT * FROM peminjaman
     WHERE id='$id'"
);

$data = mysqli_fetch_assoc($query);

if(!$data){
    die("Data tidak ditemukan!");
}

// Update status peminjaman
mysqli_query($conn,
    "UPDATE peminjaman
     SET status='dikembalikan',
         tanggal_kembali=CURDATE()
     WHERE id='$id'"
);

// Tambah stok buku
mysqli_query($conn,
    "UPDATE buku
     SET stok = stok + 1
     WHERE id='".$data['buku_id']."'"
);

echo "
<script>
alert('Buku berhasil dikembalikan!');
window.location='riwayat.php';
</script>
";
?>
