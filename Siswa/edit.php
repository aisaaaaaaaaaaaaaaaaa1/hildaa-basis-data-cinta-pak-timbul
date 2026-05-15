<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$nis = $_GET['nis'];

$data = mysqli_query($koneksi,
"SELECT * FROM siswa WHERE nis='$nis'");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>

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
            font-size: 30px;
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

<div class="box">

<h2>📘 Edit Data Siswa</h2>

<form action="update.php" method="POST">

<input type="hidden" name="nis"
value="<?php echo $d['nis']; ?>">

<label>Nama Siswa</label>
<input type="text" name="nama"
value="<?php echo $d['nama']; ?>">

<label>Kelas</label>
<input type="text" name="kelas"
value="<?php echo $d['kelas']; ?>">

<label>Jurusan</label>
<input type="text" name="jurusan"
value="<?php echo $d['jurusan']; ?>">

<label>Alamat</label>
<textarea name="alamat"><?php echo $d['alamat']; ?></textarea>

<button type="submit" class="btn">
Update Data
</button>

</form>

</div>

</body>
</html>