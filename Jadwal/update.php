<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$nip = $_POST['nip'];
$nama = $_POST['nama'];
$keterangan = $_POST['keterangan'];

mysqli_query($koneksi,
"UPDATE jadwal SET
nama='$nama',
keterangan='$keterangan'
WHERE nip='$nip'");

header("Location: tampildata.php");

?>