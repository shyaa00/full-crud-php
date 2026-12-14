<?php

function select($query)
{
    global $db;

    $result = mysqli_query($db, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

function create_barang($data)
{
    global $db;

    $nama = strip_tags($data['nama']);
    $jumlah = strip_tags($data['jumlah']);
    $harga = strip_tags($data['harga']);
    $barcode = rand(100000, 999999);

    $query = "INSERT INTO barang (nama, jumlah, harga,barcode, tanggal) VALUES ('$nama', '$jumlah', '$harga','$barcode', NOW())";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi mengubah data barang
function update_barang($post)
{
    global $db;

    $id_barang = strip_tags($post ['id_barang']);
    $nama = strip_tags($post['nama']);
    $jumlah = strip_tags($post['jumlah']);
    $harga = strip_tags($post['harga']);

    $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', harga = '$harga' WHERE id_barang = '$id_barang'";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi menghapus data barang
function delete_barang($id_barang)
{
    global $db;

    $query = "DELETE FROM barang WHERE id_barang = '$id_barang'";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

//fungsi menambahkan data mahasiswa
function create_mahasiswa($post)
{
    global $db;

    $nama = strip_tags($post['nama']);
    $prodi = strip_tags($post['prodi']);
    $jk = strip_tags($post['jk']);
    $telepon = strip_tags($post['telepon']);
    $alamat = $post['alamat'];
    $email = strip_tags($post['email']);
    $foto = uplooad_file();

    if (!$foto) {
        return false;
    }

    $query = "INSERT INTO mahasiswa (nama, prodi, jk, telepon, alamat, email, foto) VALUES ('$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}


//fungsi menambahkan data mahasiswa
function update_mahasiswa($post)
{
    global $db;

    $id_mahasiswa = strip_tags($post['id_mahasiswa']);
    $nama = strip_tags($post['nama']);
    $prodi = strip_tags($post['prodi']);
    $jk = strip_tags($post['jk']);
    $telepon = strip_tags($post['telepon']);
    $alamat = $post('alamat');
    $email = strip_tags($post['email']);
    $fotoLama = strip_tags($post['fotoLama']);

    if ($_FILES['foto']['error'] === 4) {
        $foto = $fotoLama;
    } else {
        $foto = uplooad_file();
    }

    $query = "UPDATE mahasiswa SET nama = '$nama', prodi = '$prodi', jk = '$jk', telepon = '$telepon', 'alamat' = '$alamat', email = '$email', foto = '$foto' WHERE id_mahasiswa = '$id_mahasiswa'";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function uplooad_file()
{
    $namaFile = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error = $_FILES['foto']['error'];
    $tmpName = $_FILES['foto']['tmp_name'];

    //cek apakah yang diupload adalah gambar
    $ekstensiFileValid = ['jpg', 'jpeg', 'png'];
    $ekstensiFile = explode('.', $namaFile);
    $ekstensiFile = strtolower(end($ekstensiFile));

    if (!in_array($ekstensiFile, $ekstensiFileValid)) {
        echo "<script>
                alert('Format file tidak valid!');
                document.location.href = 'tambah-mahasiswa.php';
              </script>";
        die();
    }

    if ($ukuranFile > 2048000) {
        echo "<script>
                alert('Format file tidak valid!');
                document.location.href = 'tambah-mahasiswa.php';
              </script>";
        die();
    }

    //generate nama file baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiFile;

    move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);
    return $namaFileBaru;
}

//fungsi menghapus data barang
function delete_mahasiswa($id_mahasiswa)
{
    global $db;

    //ambil foto sesuai data yang dipilih
    $foto = select("SELECT foto FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0]; 
    unlink('assets/img/' . $foto['foto']);

    $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = '$id_mahasiswa'";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

//fungsi tambah akun
function create_akun($post)
{
    global $db;

    $nama = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level = strip_tags($post['level']);

    //enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO akun VALUES(null, '$nama', '$username', '$email', '$password', '$level')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi menghapus data barang
function delete_akun($id_akun)
{
    global $db;

    $query = "DELETE FROM akun WHERE id_akun = '$id_akun'";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi ubah akun
function update_akun($post)
{
    global $db;

    $id_akun = strip_tags($post['id_akun']);
    $nama = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level = strip_tags($post['level']);

    //enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', password = '$password', level = '$level' WHERE id_akun = '$id_akun'";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}