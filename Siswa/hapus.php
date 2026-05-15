<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$nis = $_GET['nis'];

mysqli_query($koneksi,"DELETE FROM siswa WHERE nis='$nis'");

header("Location: tampildata.php");

?>