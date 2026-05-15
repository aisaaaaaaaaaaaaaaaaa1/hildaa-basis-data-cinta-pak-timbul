<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$nis = $_POST['nis'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi,
"UPDATE siswa SET
nama='$nama',
kelas='$kelas',
jurusan='$jurusan',
alamat='$alamat'
WHERE nis='$nis'");

header("Location: tampildata.php");

?>