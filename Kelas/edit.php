<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM kelas WHERE id='$id'");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kelas</title>

    <style>

        body{
            background: #dfe3e8;
            font-family: Arial;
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
            margin-bottom: 20px;
            color: #1f3b5b;
        }

        input,
        textarea{
            width: 100%;
            padding: 12px;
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
            cursor: pointer;
        }

    </style>

</head>

<body>

<div class="box">

<h2>📘 Edit Data Kelas</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id"
value="<?php echo $d['id']; ?>">

<input type="text" name="nama"
value="<?php echo $d['nama']; ?>">

<input type="text" name="kapasitas"
value="<?php echo $d['kapasitas']; ?>">

<textarea name="keterangan"><?php echo $d['keterangan']; ?></textarea>

<button type="submit" class="btn">
Update Data
</button>

</form>

</div>

</body>
</html>