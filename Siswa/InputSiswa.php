<html>
<head>
<title>Input Data Siswa</title>
</head>

<body>

<?php

$nis = $_POST['nis'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$alamat = $_POST['alamat'];
$jurusan = $_POST['jurusan'];

// koneksi database
$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

if(!$koneksi){
    die("Koneksi gagal : " . mysqli_connect_error());
}

// query simpan data
$query = mysqli_query($koneksi,
"INSERT INTO siswa(nis,nama,kelas,alamat,jurusan)
VALUES('$nis','$nama','$kelas','$alamat','$jurusan')");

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