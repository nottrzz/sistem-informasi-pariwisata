<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>sistem informasi pariwisata</title>
</head>
<body>

    <header>
        <div class="container">
            <nav>
                <div class="navbrand">
                    <h1>Wisata Lombok </h1>
                </div>
                <ul class="navlink">
                    <li>
                        <a href="#home">Home</a>
                    </li>
                    <li>
                        <a href="#about">About</a>
                    </li>
                    <li>
                        <a href="#wisata">Wisata</a>
                    </li>
                    <li>
                        <a class="btn" href="login.php">Login</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- INI TAMBAHAN TAG BARU YEeE -->
    <section class="hero">
        <div class="container">
            <div class="isicon">
                <h1>Jelajahi Pulau Lombok</h1>
                <p>Temukan destinasi terbaik, rekomendasi populer,
                     dan informasi wisata dalam satu platform digital.</p>
                <div class="btnclass">
                    <button id="about">About</button>
                    <button id="wisata" class="bt">Wisata</button>
                </div>
            </div>
        </div>
    </section>

    <section class="about" id="about">
        <div class="container">
            <div class="isi-ab">
                <div class="left">
                    <h1>Welcome To Wisata Lombok</h1>
                    <br>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet 
                        ipsa voluptate quos? Animi laudantium repellendus, modi sit
                         quis sunt numquam. Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perspiciatis eos enim magni ducimus libero doloremque unde, neque aperiam tempora illo ad aut nisi, quibusdam earum praesentium reprehenderit aliquam, deleniti numquam.</p>
                         <br>
                    <button>Contact Us</button>
                </div>
                <div class="right">
                    <img src="image/hero.jpeg" alt="">
                </div>
            </div>
        </div>
    </section>

    <section class="wisata-populer" id="wisata">
        <div class="container">
            <div class="isi-w">
                <div class="isi-header">
                    <h1>Wisata Terpopuler</h1>
                </div>
                <div class="box-container">
                    <?php
                    include "db/config.php";

                    $qwry=mysqli_query($koneksi,"SELECT * FROM tb_wisataa ORDER BY id_wisata DESC LIMIT 4");

                    while($fufufafa = mysqli_fetch_assoc($qwry)):
                    ?>
                    <div class="box-card">
                        <img src="image/<?= $fufufafa['gambar']?>" alt="">
                        <div class="gambar-class">
                            <h1><?= $fufufafa['nama_wisata']?></h1>
                            <p><?= $fufufafa['keterangan']?></p>
                        </div>
                        <button>Lihat Detail</button>
                    </div>
                    <?php endwhile;?>
                </div>
                <div class="box-container">
                    <?php
                    include "db/config.php";

                    $qwry=mysqli_query($koneksi,"SELECT * FROM tb_wisataa LIMIT 2");

                    while($fufufafa = mysqli_fetch_assoc($qwry)):
                    ?>
                    <div class="box-card">
                        <img src="image/<?= $fufufafa['gambar']?>" alt="">
                        <div class="gambar-class">
                            <h1><?= $fufufafa['nama_wisata']?></h1>
                            <p><?= $fufufafa['keterangan']?></p>
                        </div>
                        <button>Lihat Detail</button>
                    </div>
                    <?php endwhile;?>
                </div>
               
                </div>
            </div>
        </div>
    </section>

    <footer>
        <center>copyright 2025 rosizamhari </center>
    </footer>
    
</body>
</html>