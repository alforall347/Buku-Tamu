<?php
include_once('function.php');

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id_tamu = $_GET['id_tamu'];

if (hapus_tamu($id_tamu) > 0) {
    echo "<script>
            alert('Data berhasil dihapus!');
            document.location.href = 'buku-tamu.php';
          </script>";
} else {
    echo "<script>
            alert('Data gagal dihapus!');
            document.location.href = 'buku-tamu.php';
          </script>";
}
