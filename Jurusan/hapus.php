<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$id = $_GET['id'];

mysqli_query($koneksi,
"DELETE FROM jurusan WHERE id='$id'");

header("Location: tampildata.php");

?>