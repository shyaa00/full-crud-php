<?php

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'crud-php';

$db = mysqli_connect($host, $user, $pass, $dbname);

if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}