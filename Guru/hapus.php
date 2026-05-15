<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$nip = $_GET['nip'];

mysqli_query($koneksi,
"DELETE FROM guru WHERE nip='$nip'");

header("Location: tampildata.php");

?>