<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$id = $_GET['id'];

mysqli_query($koneksi,
"DELETE FROM mapel WHERE id='$id'");

header("Location: tampildata.php");

?>