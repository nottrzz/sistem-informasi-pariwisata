<?php
session_start();

if(!isset($_SESSION['level']) && $_SESSION['level'] != 1):
    header("location: login.php?pesan=error");
endif;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin page</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .container-ds{
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            max-width: 1200px;
            width: 100%;
            height:80vh;
        }
        .box{
            width:300px;
            background-color: #fff;
             display: flex;
            align-items: center;
            justify-content: center;
            flex-direction:column;
            padding:50px 10px;
            border-radius:30px;
            box-shadow:0px 5px 15px rgba(0, 0, 0, 0.39);
            gap:20px;
            cursor:pointer;
        }

        .box:hover{
            box-shadow:0px 5px 25px rgb(0, 0, 0);
            transition:all .5s ease;
        }

        label{
            font-size:3.5rem;
        }

        .box-2{
            background-color: rgba(0, 200, 255, 0.04);
            font-weight: 700;
        }

        .box-3{
            background-color: rgb(255, 132, 0);
            font-weight: 700;
            color:white;
        }
        .box-1{
            background-color: crimson;
            color:white;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <!-- MINIMAL TERIMAKASIH KEK ANJ  -->
     <header>
        <div class="container">
            <nav>
                <div class="navbrand">
                    <h1>Admin Page </h1>
                </div>
                <ul class="navlink">
                    <li>
                        <a href="admin.php">Dashboard</a>
                    </li>
                    <li>
                        <a href="data-user.php">Data User</a>
                    </li>
                     <li>
                        <a href="data-wisata.php">Data Wisata</a>
                    </li>
                    <li>
                        <a class="btn" href="logout.php" style="background-color:red;" onclick="return confirm('apa anda yakin ingin log out?')">Logout</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="hero-dashboard">
        <div class="container-ds">
            <div class="box box-1">
                <h1>Jumlah Wisata</h1>
                <?php
                include "db/config.php";
                $qw = mysqli_query($koneksi,"SELECT (SELECT COUNT(*) FROM tb_wisataa) AS mwku , (SELECT COUNT(*) FROM tb_userr) AS mwkuh ");
                $weloweloawokawokotewekayamaindollarpehapeanj = 1;
                $mau_maugwehhh = mysqli_fetch_assoc($qw);
                    ?>
                
                <label for="jumlah"><?php echo $mau_maugwehhh['mwku']?></label>
                <a href="data-wisata.php">Lihat Detail --</a>
            </div>
            <div class="box box-2">
                <h1>Jumlah Pengguna</h1>
                <label for="jumlah"><?php echo $mau_maugwehhh['mwkuh']?></label>
                <?php ?>
                <a href="data-user.php">Lihat Detail --</a>
            </div>
            <div class="box box-3">
                <h1>Website</h1>
                <label for="jumlah">1</label>
                <?php ?>
                <a href="index.php">Lihat Website....</a>
            </div>
        </div>
    </div>
</body>
</html>