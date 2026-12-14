<?php

session_start();

// membatasi halaman login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Harap login terlebih dahulu');
            document.location.href = 'login.php';
        </script>";
    exit;
}

// membatasi halaman sesuai user login
if ($_SESSION['level'] != 1 and $_SESSION['level'] != 3) {
    echo "<script>
            alert('Anda tidak punya hak akses');
            document.location.href = 'crud-modal.php';
        </script>";
    exit;
}

require __DIR__ . '/vendor/autoload.php';
require 'config/app.php';

use Spipu\Html2Pdf\Html2Pdf;

$data_barang = select("SELECT * FROM mahasiswa");

// PERBAIKAN 1: Inisialisasi variabel $content
$content = '';

$content .= '<style type="text/css">
                .gambar {
                    width: 50px;
                }
            </style>';

$content .= '
<page>
    <table border="1" align="center">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Jenis Kelamin</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Foto</th>
        </tr>';

$no=1;
foreach ($data_barang as $barang) {
    $content .= '
        <tr>
            <td>'.$no++.'</td>
            <td>'.$barang['nama'].'</td>
            <td>'.$barang['prodi'].'</td>
            <td>'.$barang['jk'].'</td>
            <td>'.$barang['telepon'].'</td>
            <td>'.$barang['email'].'</td>';

    // PERBAIKAN 2: Cek apakah file foto ada sebelum menampilkan tag <img>
    // Asumsi: folder gambar berada di 'assets/img/' relatif terhadap file PHP ini
    $path_foto = 'assets/img/' . $barang['foto'];
    
    if (!empty($barang['foto']) && file_exists($path_foto)) {
        $content .= '<td><img src="'.$path_foto.'" class="gambar"></td>';
    } else {
        // Jika foto kosong atau file tidak ditemukan, tampilkan teks "-" atau biarkan kosong
        $content .= '<td align="center">-</td>';
    }

    $content .= '</tr>';
}

$content .= '
    </table>
</page>';

$html2pdf = new Html2Pdf();
$html2pdf->writeHTML($content);
ob_start();
$html2pdf->output('Laporan-mahasiswa.pdf');