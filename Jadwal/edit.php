<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$nip = $_GET['nip'];

$data = mysqli_query($koneksi,
"SELECT * FROM jadwal WHERE nip='$nip'");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Jadwal</title>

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

        .box{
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
        }

        label{
            font-weight: bold;
        }

        input,
        textarea{
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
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
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover{
            background: #2980b9;
        }

    </style>

</head>

<body>

<div class="box">

<h2>📘 Edit Data Jadwal</h2>

<form action="update.php" method="POST">

<input type="hidden" name="nip"
value="<?php echo $d['nip']; ?>">

<label>Nama</label>
<input type="text" name="nama"
value="<?php echo $d['nama']; ?>">

<label>Keterangan</label>
<textarea name="keterangan"><?php echo $d['keterangan']; ?></textarea>

<button type="submit" class="btn">
Update Data
</button>

</form>

</div>

</body>
</html>