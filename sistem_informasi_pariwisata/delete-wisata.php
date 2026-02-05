<?php
include "db/config.php";
$id= $_GET['id'];
$qw = mysqli_query($koneksi,"DELETE FROM tb_wisataa WHERE id_wisata='$id'");

if($qw){
    echo"
    
    <script>alert('berhasil menghapus data wisata'); location.href= 'data-wisata.php' </script>
    ";
}else{
    echo"
    
    <script>alert('gagal menghapus data wisata'); location.href= 'data-wisata.php' </script>
    ";
}


?>