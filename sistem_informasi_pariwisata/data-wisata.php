

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin page</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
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

    <div class="hero-dashboard" style="min-height:150vh;">
        <div class="container">
            <div class="tambah-data" style="margin-bottom:20px; background-color:white;height:3rem; width:50%;display:flex;align-items:center;border-radius:30px; padding:30px;gap:20px;">
                <button><a href="tambah-wisata.php" style="padding:10px 20px; border-radius:12px; background-color:blue;color:white;">Tambah Data</a></button>
                <button><a href="" onclick="window.print()" style="padding:10px 20px; border-radius:12px; background-color:grey;color:white;border:none;">Cetak Data</a></button>
            </div>
            <table style="border:1px solid black; border-collapse:collapse; width:100%;">
                <tr>
                    <th>No</th>
                    <th>Nama Wisata</th>
                    <th>Keterangan</th>
                    <th>Gambar Wisata</th>
                    <th>Aksi</th>
                </tr>
                <?php
                include "db/config.php";
                $qw = mysqli_query($koneksi,"SELECT * FROM tb_wisataa");
                $weloweloawokawokotewekayamaindollarpehapeanj = 1;
                while($mau_maugwehhh = mysqli_fetch_assoc($qw)):
                
                ?>
                <tr>
                    <td><?= $weloweloawokawokotewekayamaindollarpehapeanj++?></td>
                    <td><?= $mau_maugwehhh['nama_wisata']?></td>
                    <td><?= $mau_maugwehhh['keterangan']?></td>
                    <td>
                        <!-- taruh nama gambar sesuai nama gambar kalean
                         dan yang warna hijau ini gausah ditulis -->
                        <img src="image/<?= $mau_maugwehhh['gambar']?>" width="200px" alt="">
                    </td>
                    <td>
                        <a href="edit-wisata.php?id_wisata=<?= $mau_maugwehhh['id_wisata']?>" style="padding:10px 20px; border-radius:12px; background-color:blue;color:white;">edit</a>
                        <br>
                        <br>
                        <br>
                        <a onclick="return confirm('yakin ingin menghapus data?')" href="delete-wisata.php?id=<?= $mau_maugwehhh['id_wisata']?>" style="padding:10px 20px; border-radius:12px; background-color:red;color:white;">hapus</a>
                    </td>
                </tr>
                <?php endwhile;?>
            </table>
        </div>
    </div>
</body>
</html>