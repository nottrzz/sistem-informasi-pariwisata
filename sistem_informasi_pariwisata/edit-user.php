<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data wisata</title>
    <style>
        body{
            display:flex;
            align-items:center;
            justify-content:center;
            flex-direction:column;
            background-color:blue;
            gap:30px;
        }

        .header{
            width: 100%;
            display:flex;
            align-items:center;
            justify-content:center;
            height:5rem;
            background-color:white;
        }

        .container-form{
            width: 60%;
            display:flex;
            align-items:center;
            justify-content:center;
            height: 80vh;
            background: #ffffff;
            box-shadow:0 5px 20px black;
            border-radius:24px;
        }

        form{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:5px;
            flex-direction:column;
        }
        input{
            padding:10px 30px;
        }
        button{
            padding:10px 40px;
            background-color:blue;
            color:white;
            font-weight:700;
            border:none;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Tambah Data Dsini!!!!</h1>
    </div>
    <div class="container-form">
        <div class="container">
            <form 
             method="post" 
             enctype="multipart/form-data"
             >

             <?php
             include "db/config.php";
             $id = $_GET['id'];
             $pehape = mysqli_query($koneksi,"SELECT * FROM tb_userr WHERE id_user = '$id'");
             
             if($bubebube = mysqli_fetch_assoc($pehape)):
             ?>
             <input type="text" name="nama_wisata" value="<?= $bubebube['nama'] ?>" placeholder="Nama Wisata">
             <br>
             <input type="text" name="keterangan" value="<?= $bubebube['username'] ?>" placeholder="Keterangan">
             <br>
                 <input type="text" name="foto" value="<?= $bubebube['password'] ?>">
             <br>
             <?php
             endif;
             ?>
             <button type="submit" name="update">edit</button>
             <br>
             <a href="admin.php">kembali ke halaman admin...</a>
            </form>
        </div>
    </div>
</body>
</html>

<?php

$id = $_GET['id'];
if(isset($_POST['update'])){
    $nama_wisata = $_POST['nama_wisata'];
    $keterangan = $_POST['keterangan'];
    $gambarr = $_POST['foto'];

    $upp = mysqli_query($koneksi, "UPDATE tb_userr SET nama='$nama_wisata', username= '$keterangan', password = '$gambarr' where id_user='$id'");


    if($upp){
        echo "<script>alert('Data berhasil diupdate');location.href='data-user.php';</script>";
    } else {
        echo "<script>alert('Gagal update data');</script>";
    }
}


?>