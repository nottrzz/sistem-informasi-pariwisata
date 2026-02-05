<?php
session_start();
include "db/config.php";

if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(empty($username) && empty($password)){
            echo"
            <script> alert('cailah brooo masukin dulu form inputnya tolol') </script>
            ";
    }

    $ambil = mysqli_query($koneksi,"SELECT*FROM tb_user WHERE username = '$username' AND password = '$password'");

    $cek = mysqli_num_rows($ambil);
    if($cek > 0){
        $data = mysqli_fetch_assoc($ambil);

        if($data['level'] == 1){
            $_SESSION['username'] = $data['username'];
            $_SESSION['level'] = $data['level'];
            header("Location: admin.php");
            exit();
        }else if($data['level'] == 0){
            $_SESSION['username'] = $data['username'];
            $_SESSION['level'] = $data['level'];
            header("Location: user.php");
            exit();
        }else{
            echo"
            <script> alert('username atau password salah') </script>
            ";
        }
    }else{
         $_SESSION['error'] = "error: !username dan password ga ada di database";
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | gallery foto rosizamhari</title>
    <style>
        body{
            width: 100%;
            height: 100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            background:blue;
            font-family:sans-serif;
        }

        form{
            width: 30%;
            height: 80%;
            display:flex;
            align-items:center;
            justify-content:center;
            background:white;
            border-radius:24px;
            box-shadow:0px 5px 15px grey;
            overflow-x:hidden;
        }
        .cont{
            display:flex;
            align-items:center;
            justify-content:center;
            flex-direction:column;
            gap:5px;
        }

        .is{
            display:flex;
            align-items:center;
            justify-content:center;
            flex-direction:column;
        }

        .is input{
            padding:15px 35px;
            width: 90%;
            border-radius:12px;
            border:1px solid gray;
            max-width:1200px;
        }

        input:hover{
            box-shadow:inset 0px 10px 15px black;
        }
        button{
            width: 80%;
            padding:10px 35px;
            border-radius:12px;
            background:blue;
            color:white;
            font-weight: 800;
            cursor:pointer;
            max-width:1200px;
        }

        h1{
            font-size:3rem;
            text-shadow:0 5px 5px black;
            font-weight: 900;
        }

        label{
            padding:0 20px;
        }
    </style>
</head>
<body>
    <form action="login.php" method="post">
        <div class="cont">
        <h1>Log in</h1>
        <br>
        <div class="is">
        <?php if(isset($_SESSION['error'])){?>
        <label style="color:red;" for="session login error"><?php echo $_SESSION['error'] ?></label>
        <?php }else{
            unset($_SESSION['error']);
        }?>
        <br>
        <input type="text" placeholder="username" name="username">
        <br>
        <input type="password" placeholder="password" name="password">
        <br>
        </div>
        <button type="submit" name="submit">Login</button>
        <a href="index.html">belum punya akun? register</a>
        </div>
    </form>
</body>
</html>