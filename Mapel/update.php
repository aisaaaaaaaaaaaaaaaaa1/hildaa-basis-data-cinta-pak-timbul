<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$id = $_POST['id'];
$nama = $_POST['nama'];
$pengampu = $_POST['pengampu'];
$keterangan = $_POST['keterangan'];

mysqli_query($koneksi,
"UPDATE mapel SET
nama='$nama',
pengampu='$pengampu',
keterangan='$keterangan'
WHERE id='$id'");

header("Location: tampildata.php");

?>