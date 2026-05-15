<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$data = mysqli_query($koneksi,"SELECT * FROM guru");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Guru</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body{
            background: #eef2f7;
            padding: 40px;
        }

        .container{
            width: 90%;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .header{
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2{
            color: #273c50;
        }

        .btn-tambah{
            background: #3498db;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn-tambah:hover{
            background: #2980b9;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table thead{
            background: #3498db;
            color: white;
        }

        table th{
            padding: 15px;
        }

        table td{
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover{
            background: #f5f9ff;
        }

        .edit{
            background: #f1c40f;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 6px;
        }

        .hapus{
            background: #e74c3c;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 6px;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h2>📘 Data Guru</h2>


    </div>

    <table>

        <thead>
            <tr>
                <th>NIP</th>
                <th>Nama Guru</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php while($d = mysqli_fetch_array($data)){ ?>

            <tr>

                <td><?php echo $d['nip']; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['keterangan']; ?></td>

                <td>

                    <a class="edit"
                    href="edit.php?nip=<?php echo $d['nip']; ?>">
                    Edit
                    </a>

                    <a class="hapus"
                    href="hapus.php?nip=<?php echo $d['nip']; ?>"
                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                    Hapus
                    </a>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>