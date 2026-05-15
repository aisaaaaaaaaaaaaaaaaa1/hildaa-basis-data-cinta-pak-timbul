<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$nip = $_GET['nip'];

$data = mysqli_query($koneksi,
"SELECT * FROM guru WHERE nip='$nip'");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Guru</title>

    <style>

        body{
            font-family: Arial;
            background: #eef2f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box{
            background: white;
            width: 400px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
            margin-bottom: 20px;
        }

        input, textarea{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea{
            height: 80px;
        }

        .btn{
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover{
            background: #2980b9;
        }

    </style>

</head>

<body>

<div class="box">

<h2>Edit Data Guru</h2>

<form action="update.php" method="POST">

<input type="hidden" name="nip"
value="<?php echo $d['nip']; ?>">

Nama Guru
<input type="text" name="nama"
value="<?php echo $d['nama']; ?>">

Keterangan
<textarea name="keterangan"><?php echo $d['keterangan']; ?></textarea>

<button type="submit" class="btn">
Update Data
</button>

</form>

</div>

</body>
</html>