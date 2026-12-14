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

$_SESSION = [];

session_unset();
session_destroy();
header("Location: login.php");