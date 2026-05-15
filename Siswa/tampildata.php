<?php

$koneksi = mysqli_connect("localhost","root","","db_smk_hilda");

$data = mysqli_query($koneksi,"SELECT * FROM siswa");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body{
            background: #dfe3e8;
            padding: 40px;
        }

        .container{
            width: 90%;
            margin: auto;
            background: #f5f5f5;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .header{
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2{
            color: #1f3b5b;
            font-size: 35px;
        }

        .btn-tambah{
            background: #3498db;
            color: white;
            padding: 12px 20px;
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
            font-size: 18px;
        }

        table td{
            padding: 14px;
            text-align: center;
            background: #ecf0f1;
            border-bottom: 1px solid #ccc;
        }

        table tr:hover td{
            background: #dfe6e9;
        }

        .edit{
            background: #f1c40f;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 6px;
            margin-right: 5px;
        }

        .hapus{
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 6px;
        }

        .edit:hover{
            background: #d4ac0d;
        }

        .hapus:hover{
            background: #c0392b;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h2> Data Siswa</h2>

    </div>

    <table>

        <thead>

            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>

        </thead>

        <tbody>

        <?php while($d = mysqli_fetch_array($data)){ ?>

            <tr>

                <td><?php echo $d['nis']; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['kelas']; ?></td>
                <td><?php echo $d['jurusan']; ?></td>
                <td><?php echo $d['alamat']; ?></td>

                <td>

                    <a class="edit"
                    href="edit.php?nis=<?php echo $d['nis']; ?>">
                    Edit
                    </a>

                    <a class="hapus"
                    href="hapus.php?nis=<?php echo $d['nis']; ?>"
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