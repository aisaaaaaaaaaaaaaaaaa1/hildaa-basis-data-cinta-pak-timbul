<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$id = $_POST['id'];
$nama = $_POST['nama'];
$kapasitas = $_POST['kapasitas'];
$keterangan = $_POST['keterangan'];

mysqli_query($koneksi,
"UPDATE kelas SET
nama='$nama',
kapasitas='$kapasitas',
keterangan='$keterangan'
WHERE id='$id'");

header("Location: tampildata.php");

?>