<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$nip = $_GET['nip'];

mysqli_query($koneksi,
"DELETE FROM jadwal WHERE nip='$nip'");

header("Location: tampildata.php");

?>