<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$id = $_POST['id'];
$nama = $_POST['nama'];
$keterangan = $_POST['keterangan'];

mysqli_query($koneksi,
"UPDATE jurusan SET
nama='$nama',
keterangan='$keterangan'
WHERE id='$id'");

header("Location: tampildata.php");

?>