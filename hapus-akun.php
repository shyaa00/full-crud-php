<?php

session_start();
//membatasi akses halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Anda Harus Login Terlebih Dahulu!');
            document.location.href = 'login.php';
          </script>";
    exit;
}

include 'config/app.php';

//menerima id barang yang dipilih pengguna
$id_akun = (int)$_GET['id_akun'];

if (delete_akun($id_akun) > 0) {
    echo "<script>
            alert('Data akun berhasil dihapus!');
            document.location.href = 'index.php';
          </script>";
}   else {
    echo "<script>
            alert('Data akun gagal dihapus!');
            document.location.href = 'index.php';
          </script>";
}