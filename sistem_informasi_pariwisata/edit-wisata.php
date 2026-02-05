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
             $id = $_GET['id_wisata'];
             $pehape = mysqli_query($koneksi,"SELECT * FROM tb_wisataa WHERE id_wisata = '$id'");
             
             if($bubebube = mysqli_fetch_assoc($pehape)):
             ?>
             <input type="text" name="nama_wisata" value="<?= $bubebube['nama_wisata'] ?>" placeholder="Nama Wisata">
             <br>
             <input type="text" name="keterangan" value="<?= $bubebube['keterangan'] ?>" placeholder="Keterangan">
             <br>
              <img src="image/<?= $bubebube['gambar']?>" width="200px" alt="">
             <label for="foto">
                 <input type="file" name="foto">
             </label>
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

$id = $_GET['id_wisata'];
if(isset($_POST['update'])){
    $nama_wisata = $_POST['nama_wisata'];
    $keterangan = $_POST['keterangan'];
    $gambarr = $_FILES['foto'];

    $nama_gambar_sementara = $gambarr['tmp_name'];
    $nama_gambar_asli = $gambarr['name'];
    $target = "image/" . $nama_gambar_asli;

    if(!empty($nama_gambar_asli)){
        move_uploaded_file($nama_gambar_sementara,$target);

        $upp = mysqli_query($koneksi, "UPDATE tb_wisataa SET nama_wisata='$nama_wisata', keterangan= '$keterangan', gambar = '$nama_gambar_asli' where id_wisata='$id'");
    }else{
        $upp = mysqli_query($koneksi, "UPDATE tb_wisataa SET nama_wisata='$nama_wisata', keterangan= '$keterangan' where id_wisata='$id'");
    }

    if($upp){
        echo "<script>alert('Data berhasil diupdate');location.href='data-wisata.php';</script>";
    } else {
        echo "<script>alert('Gagal update data');</script>";
    }
}


?>