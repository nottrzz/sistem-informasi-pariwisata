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
        }
    </style>
</head>
<body>
    <!-- ====================================
          MINIMAL MAKASIH KEK ANJ
    ==================================== -->
    <div class="header">
        <h1>Tambah Data Dsini!!!!</h1>
    </div>
    <div class="container-form">
        <div class="container">
            <form 
             action="tambah-wisata.php"
             method="post" 
             enctype="multipart/form-data"
             >  
             <input type="text" name="nama_wisata" placeholder="Nama Wisata">
             <br>
             <input type="text" name="keterangan" placeholder="Keterangan">
             <br>
             <label for="foto">
                 <input type="file" name="foto">
             </label>
             <br>
             <button type="submit" name="tambah">Tambah</button>
             <br>
             <a href="admin.php">kembali ke halaman admin...</a>
            </form>
        </div>
    </div>
        <!-- ====================================
          MINIMAL MAKASIH KEK ANJ
    ==================================== -->
</body>
</html>

<?php
include "db/config.php";

if(isset($_POST['tambah'])){
    $nama_wisata = $_POST['nama_wisata'];
    $kterangan = $_POST['keterangan'];
    $foto = $_FILES['foto'];

    $nama_sementara = $foto['tmp_name'];
    $nama_asli = $foto['name'];

    if($nama_sementara){
        $target_file = "image/" . $nama_asli ; 

        if(move_uploaded_file($nama_sementara, $target_file)){

            $qw = mysqli_query($koneksi,"INSERT INTO tb_wisataa(nama_wisata, keterangan, gambar) VALUES('$nama_wisata','$kterangan','$nama_asli')");
            if($qw){
                echo"
                <script> alert('berhasil menambahkan data wisata'); lcoation.href='data-wisata.php' </script>
                ";
            }else{
                  echo"
                <script>alert('gagal menambahkan data wisata') </script>
                ";
            }
        }else{
                    echo"
                <script>alert('gagal menambahkan data wisata') </script>
                ";
        }
    }
}


?>