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

//membatasi user seuai login
if ($_SESSION['level'] != 1 and $_SESSION['level'] != 3) {
    echo "<script>
            alert('Anda Tidak Memiliki Akses Ke Halaman Ini!');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

$title = "Daftar Mahasiswa";

include 'layout/header.php';

$title = "Daftar Mahasiswa";

$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa ASC");
?>
    <div class="container mt-5">
    <h1><i class = "fas fa-users"></i>Data Mahasiswa</h1>
    <hr>

    <a href="tambah-mahasiswa.php" class="btn btn-primary mb-1"><i class= "fas fa-plus-circle"></i> Tambah</a>

    <a href="download-excel-mahasiswa.php" class="btn btn-success mb-1"><i class= "fas fa-file-excel"></i> Download Excel</a>

    <a href="download-pdf-mahasiswa.php" class="btn btn-danger mb-1"><i class= "fas fa-file-pdf"></i> Download PDF</a>

    <table id="example" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($data_mahasiswa as $mahasiswa) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $mahasiswa['nama']; ?></td>
                    <td><?= $mahasiswa['prodi']; ?></td>
                    <td><?= $mahasiswa['jk']; ?></td>
                    <td><?= $mahasiswa['telepon']; ?></td>
                    <td class="text-center" width="15%">
                        <a href="detail-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-success btn-sm">Detail</a>

                        <a href="ubah-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-primary btn-sm">Ubah</a>
                        
                        <a href="hapus-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-secondary btn-sm" onclick="return confirm('Yakin Data Mahasiswa Ingin Dihapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'layout/footer.php'; ?>