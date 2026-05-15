<html>
<head>
<title>Input Data Guru</title>
</head>

<body>

<?php

$nip = $_POST['nip'];
$nama = $_POST['nama'];
$keterangan = $_POST['keterangan'];

// koneksi database
$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

if(!$koneksi){
    die("Koneksi gagal : " . mysqli_connect_error());
}

// query simpan data
$query = mysqli_query($koneksi,
"INSERT INTO guru(nip,nama,keterangan)
VALUES('$nip','$nama','$keterangan')");

// cek berhasil atau tidak
if($query){

    header("Location: tampildata.php");

}else{

    echo "Data gagal disimpan <br>";
    echo mysqli_error($koneksi);

}

?>

</body>
</html>