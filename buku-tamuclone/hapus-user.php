<?php
include_once('function.php');

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_GET['id_user'];

if (hapus_user($id_user) > 0) {
    echo "<script>
            alert('Data berhasil dihapus!');
            document.location.href = 'user.php';
          </script>";
} else {
    echo "<script>
            alert('Data gagal dihapus!');
            document.location.href = 'user.php';
          </script>";
}
