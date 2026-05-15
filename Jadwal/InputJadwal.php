<!DOCTYPE html>
<html>
<head>
    <title>Input Data Jadwal</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body{
            background: #dfe3e8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container{
            width: 420px;
            background: #f5f5f5;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
            margin-bottom: 25px;
            color: #1f3b5b;
            font-size: 32px;
        }

        label{
            font-weight: bold;
            color: #333;
        }

        input,
        textarea{
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea{
            height: 90px;
            resize: none;
        }

        .btn{
            width: 100%;
            padding: 12px;
            border: none;
            background: #3498db;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn:hover{
            background: #2980b9;
        }

    </style>

</head>

<body>

<div class="container">

<?php

$nip = $_POST['nip'];
$nama = $_POST['nama'];
$keterangan = $_POST['keterangan'];

// koneksi database
$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

if(!$koneksi){
    die("Koneksi gagal : ".mysqli_connect_error());
}

// query simpan data
$query = mysqli_query($koneksi,
"INSERT INTO jadwal (nip,nama,keterangan)
VALUES ('$nip','$nama','$keterangan')");

if($query){

    header("Location: tampildata.php");

}else{

    echo "<h2>Data Gagal Disimpan</h2>";
    echo mysqli_error($koneksi);

}

?>

</div>

</body>
</html>