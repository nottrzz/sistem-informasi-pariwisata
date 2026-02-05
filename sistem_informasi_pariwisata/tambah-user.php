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
    <div class="header">
        <h1>Tambah Data User Dsini!!!!</h1>
    </div>
    <div class="container-form">
        <div class="container">
            <form 
             method="post" 
             >  
             <input type="text" name="nama" placeholder="nama">
             <br>
             <input type="text" name="username" placeholder="username">
             <br>
             <input type="text" name="password" placeholder="password">
             <br>
             <select name="level" id="">
                <option value="0">operator</option>
                <option value="1">admin</option>
             </select>
             <br>
             <button type="submit" name="tambah">Tambah</button>
             <br>
             <a href="admin.php">kembali ke halaman admin...</a>
            </form>
        </div>
    </div>
</body>
</html>


<?php
include "db/config.php";

// ISSET INI FUNGSINYA BUAT NGECEK APAKAH TOMBOL TAMBAH DENGAN
// NAME TAMBAH DI KLIK
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    // QUERY INI FUNGSINYA UNTUK MENAMBAH DATA YANG KITA 
    // INPUTKAN DI FORM INPUT TADI KE DATABASE DAN TABEL YANG 
    // BERNAMA
    // tb_user, sesuai dengan nama tabel kalian di database
    $insert = mysqli_query($koneksi,"INSERT INTO
     tb_userr(nama,username,password,level)
     VALUES('$nama','$username','$password','$level')");


     if($insert){
        echo"<script>
         alert('berhasil menambahkan data');
        location.href='admin.php'
        </script>";
     }else{
        echo"<script>
         alert('gagal menambahkan data')
         </script>";
     }
}


?>