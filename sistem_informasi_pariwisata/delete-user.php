<?php
include "db/config.php";
$id= $_GET['id'];
$qw = mysqli_query($koneksi,"DELETE FROM tb_userr WHERE id_user='$id'");

if($qw){
    echo"
    
    <script>alert('berhasil menghapus data user'); location.href= 'data-user.php' </script>
    ";
}else{
    echo"
    
    <script>alert('gagal menghapus data user'); location.href= 'data-user.php' </script>
    ";
}
?>