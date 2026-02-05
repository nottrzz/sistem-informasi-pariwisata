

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

    <div class="hero-dashboard">
        <div class="container">
            <div class="tambah-data" style="margin-bottom:20px; background-color:white;height:3rem; width:50%;display:flex;align-items:center;border-radius:30px; padding:30px;gap:20px; border:none;">
                <button><a href="tambah-user.php" style="padding:10px 20px; border-radius:12px; background-color:blue;color:white;text-decoration:none; border:none;">Tambah Data User</a></button>
                <button><a href="" onclick="window.print()" style="padding:10px 20px; border-radius:12px; background-color:grey;color:white;text-decoration:none; border:none;">Cetak Data</a></button>
            </div>
            <table style="border:1px solid black; border-collapse:collapse; width:100%;">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>username</th>
                    <th>Password</th>
                    <th>Aksi</th>
                </tr>
                  <?php
                //   include fungsinya untuk mengambil file dari luar contoh file yang di ambil
                //  dari folder db nama file config.php
                    include "db/config.php";


                    // nah ini fungsinya untuk mengambil data dari database dari tb_user
                    $ambil = mysqli_query($koneksi,"SELECT * FROM tb_userr ");

                    // nah kalau ini fungsinya untuk membuat nomor contoh nomor 1 sampai 1000
                    $no = 1;

                    // kalau inifungsinya untuk melooping atau mengulang data di database di tabel user
                    // intinya sebanyak apapun data di tabel tersebut akan tetap di tampilkan oleh while ini
                    while($data = mysqli_fetch_assoc($ambil)):
                    ?>
                <tr>
                    <!-- kenapa ada ++? karena jika tidak dia tidak akan 
                     melooping/mengulang angka contoh 12345678910 jika tidak ada ++ maka akan jadi 1111111111111 -->
                    <td><?= $no++ ?></td>

                    <!-- nah $data['nama'] sampai password itu fungsinya untuk menampilkan data contoh data nama di kolom nama  -->
                    <td><?= $data['nama'] ?></td>
                    <td><?= $data['username'] ?></td>
                    <td><?= $data['password'] ?></td>
                    <td style="padding:20px;">
                        <a href="edit-user.php?id=<?= $data['id_user']?>" style="padding:7px 20px; text-decoration:none; border-radius:12px; background-color:blue;color:white;">edit</a>
                        <a onclick="return confirm('yakin ingin menghapus data?')" href="delete-user.php?id=<?= $data['id_user']?>" style="padding:7px 20px; text-decoration:none; border-radius:12px; background-color:red;color:white;">hapus</a>
                    </td>
                </tr>
                   <?php endwhile;?>
            </table>
        </div>
    </div>
</body>
</html>