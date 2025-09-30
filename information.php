<?php
require 'config/db.php';

$q = isset($_GET['gsearch']) ? $_GET['gsearch'] : '';
$tanaman = [];

if ($q != '') {
    // daftar tabel
    $tables = [
        'm_tanaman_obat',
        'm_tanaman_pangan',
        'm_tanaman_endemik',
        'm_tanaman_langka',
        'm_tanaman_kayu',
        'm_tanaman_hias'
    ];

    // kolom yang mau dicari
    $cols = [
        'nama_tanaman', 
        'nama_ilmiah', 
        'asal_habitat', 

        'manfaat', 
        'status_konservasi', 
        'ciri_fisik'
    ];

    // bikin query per tabel
    $unionQueries = [];
    foreach ($tables as $t) {
        $whereParts = [];
        foreach ($cols as $c) {
            $whereParts[] = "$c LIKE ?";
        }
        $whereSql = implode(" OR ", $whereParts);

        $unionQueries[] = "
            SELECT nama_tanaman, nama_ilmiah, asal_habitat, manfaat, status_konservasi, ciri_fisik, gambar
            FROM $t
            WHERE $whereSql
        ";
    }

    // gabung jadi satu query
    $sql = "
        SELECT nama_tanaman,
               MIN(nama_ilmiah) AS nama_ilmiah,
               MIN(asal_habitat) AS asal_habitat,
               MIN(manfaat) AS manfaat,
               MIN(status_konservasi) AS status_konservasi,
               MIN(ciri_fisik) AS ciri_fisik,
               MIN(gambar) AS gambar
        FROM (
            " . implode(" UNION ", $unionQueries) . "
        ) AS hasil
        GROUP BY nama_tanaman
    ";

    $stmt = $pdo->prepare($sql);

    // total parameter = jumlah tabel × jumlah kolom
    $params = array_fill(0, count($tables) * count($cols), "%$q%");
    $stmt->execute($params);

    $tanaman = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FloraIndo</title>
    <link rel="website icon" type="png" href="gambar/logoFloraIndo.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300;400;500&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mea+Culpa:wght@400&display=swap" />
    <link rel="stylesheet" href="information.css" />  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <!-- navbar start -->
        <nav>
            <ul class="sidebar">
            <li onclick=hideSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></a></li>
            <li><a href="home.php" class="nav-list">HOME</a></li>
            <li><a href="about.html" class="nav-list">ABOUT</a></li>
            <li><a href="information.php" class="nav-list">INFORMATION</a></li>
            <li><a href="contact.html" class="nav-list">CONTACT</a></li>
            </ul>
            <ul class="navbar">
            <li class="hideOnMobile"><a href="home.php" class="nav-list">HOME</a></li>
            <li class="hideOnMobile"><a href="about.html" class="nav-list">ABOUT</a></li>
            <li class="hideOnMobile"><a href="information.php" class="nav-list active">INFORMATION</a></li>
            <li class="hideOnMobile"><a href="contact.html" class="nav-list">CONTACT</a></li>
            </ul>
            <div class="navmenu-bg">
            <li class="menu-button"onclick=showSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="25px" viewBox="0 -960 960 960" width="25px" fill="#e3e3e3"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg></a></li>
            </div>
        </nav> 
        <!-- navbar end -->

        <script>
            function showSidebar(){
                const sidebar = document.querySelector('.sidebar')
                sidebar.style.display = 'flex'
            }
            function hideSidebar(){
                const sidebar = document.querySelector('.sidebar')
                sidebar.style.display = 'none'
            }
        </script>
        


       

        <!-- tampilan awal kategori -->
        <?php if ($q == ''): ?>
        <div class="contain">
        <!-- search star -->
            <div class="search-and-back">
                <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>" class="search-box">
                    <span class="search-icon"><i class="fa fa-search"></i></span>
                    <!-- input search -->
                    <input type="search" id="gsearch" name="gsearch" placeholder="Cari tanaman..." class="search" value="<?php echo htmlspecialchars($q); ?>">
                </form>
            </div>
        <!-- search end -->   
        <div class="menu-content-jenis">         
            <div class="menu-background">
                <a href="tanaman_pangan.php" class="text-menu">TUMBUHAN PANGAN</a>
            </div>
            <div class="menu-background">
                <a href="tanaman_obat.php" class="text-menu">TUMBUHAN OBAT & REMPAH</a>
            </div>
            <div class="menu-background">
                <a href="tanaman_kayu.php" class="text-menu">TUMBUHAN KAYU KERAS</a>
            </div>
            <div class="menu-background">
                <a href="tanaman_hias.php" class="text-menu">TUMBUHAN HIAS</a>
            </div>
            <div class="menu-background">
                <a href="tanaman_langka.php" class="text-menu">TUMBUHAN LANGKA</a>
            </div>
            <div class="menu-background">
                <a href="tanaman_endemik.php" class="text-menu">TUMBUHAN ENDEMIK</a>
            </div>
        </div>    
        
        <?php else: ?>
        <!-- end kategori -->

        <!-- after search  -->
            <!-- Search box untuk hasil pencarian -->
            <div class="search-and-back">
                <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>" class="search-box">
                    <span class="search-icon"><i class="fa fa-search"></i></span>
                    <input type="search" id="gsearch" name="gsearch" placeholder="Cari tanaman..." class="search" value="<?php echo htmlspecialchars($q); ?>">
                </form>
            </div>
            
            <div class="menu-content">
                <?php if (count($tanaman) === 0): ?>
                    <h1 class="no-data">Data tidak ditemukan untuk "<?php echo htmlspecialchars($q); ?>"</h1>
                    <div class="a-background">
                        <a href="information.php">⬅ Kembali</a>
                    </div>
                <?php else: ?>
                    <!-- Tombol Kembali -->
                    <div class="a-background">
                    <a href="information.php">⬅ Kembali</a>
                    </div>
                    <?php foreach ($tanaman as $t): ?>
                    <div class="menu-background">
                    <a href="#" class="text-menu"><?php echo htmlspecialchars($t['nama_tanaman']); ?></a>
                    <div class="isi-menu">
                        <div class="daftar-isi">
                            <ul class="daftar-data">
                                <li><span class="tanya">NAMA TANAMAN</span></li>
                                <li><span class="tanya">NAMA ILMIAH</span></li>
                                <li><span class="tanya">ASAL HABITAT</span></li>
                                <li><span class="tanya">MANFAAT</span></li>
                                <li><span class="tanya">STATUS KONSERVASI</span></li>
                                <li><span class="tanya">CIRI FISIK</span></li>
                            </ul>
                            <ul class="daftar-titik">
                                <li><span class="titik">:</span></li>
                                <li><span class="titik">:</span></li>
                                <li><span class="titik">:</span></li>
                                <li><span class="titik">:</span></li>
                                <li><span class="titik">:</span></li>
                                <li><span class="titik">:</span></li>
                            </ul>
                            <ul class="daftar-data2">
                                <li><span class="jawab"><?php echo htmlspecialchars($t['nama_tanaman']); ?></span></li>
                                <li><span class="jawab"><?php echo htmlspecialchars($t['nama_ilmiah']); ?></span></li>
                                <li><span class="jawab"><?php echo htmlspecialchars($t['asal_habitat']); ?></span></li>
                                <li><span class="jawab"><?php echo htmlspecialchars($t['manfaat']); ?></span></li>
                                <li><span class="jawab"><?php echo htmlspecialchars($t['status_konservasi']); ?></span></li>
                                <li><span class="jawab"><?php echo htmlspecialchars($t['ciri_fisik']); ?></span></li>
                            </ul>
                        </div>
                        <div class="menu-gambar">
                            <img src="<?php echo htmlspecialchars($t['gambar']); ?>" 
                            alt="<?php echo htmlspecialchars($t['nama_tanaman']); ?>">
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        </div>

        <script>
            document.querySelectorAll('.text-menu').forEach(link => {
            link.addEventListener('click', e => {
                // e.preventDefault();
                const isiMenu = link.nextElementSibling;
                isiMenu.classList.toggle('show');
                });
            });

            const filterBtn = document.getElementById("filterBtn");
            const filterBox = document.getElementById("filterBox");

            filterBtn.addEventListener("click", (e) => {
            // e.preventDefault();
            filterBox.style.display = 
                filterBox.style.display === "block" ? "none" : "block";
            });
        </script>
        
        <!-- after search end  -->

         <!-- background start -->
        <div class="container">
            <div class="rectangle1"></div>
            <img src="gambar/shiyan-shirani-ZaD-QrtJehE-unsplash.jpg" class="img-contain">
            <div class="rectangle2"></div>
        </div>
        <!-- end -->
    </div>

    <!-- Footer -->
    <footer class="footer">
            <div class="footer-container">
                <div class="footer-column">
                    <h3>About FloraIndo</h3>
                    <p>Platform terdepan untuk melestarikan dan mempromosikan keanekaragaman flora Indonesia. Kami berkomitmen memberikan informasi lengkap tentang tanaman endemik, obat, hias, dan pangan Indonesia.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <div class="footer-links">
                        <a href="home.php">Home</a>
                        <a href="about.html">About</a>
                        <a href="information.php">Information</a>
                        <a href="contact.html">Contact</a>
                        <a href="tanaman_endemik.php">Tanaman Endemik</a>
                        <a href="tanaman_obat.php">Tanaman Obat</a>
                        <a href="tanaman_hias.php">Tanaman Hias</a>
                        <a href="tanaman_pangan.php">Tanaman Pangan</a>
                        <a href="tanaman_kayu.php">Tanaman Kayu</a>
                        <a href="tanaman_langka.php">Tanaman Langka</a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fa-brands fa-whatsapp"></i>
                            <span>+62 8820929339</span>
                        </div>
                        <div class="contact-item">
                            <i class="fa-solid fa-envelope"></i>
                            <span>floraindo@email.com</span>
                        </div>
                        <div class="contact-item">
                            <i class="fa-solid fa-globe"></i>
                            <span>www.floraindo.co.id</span>
                        </div>
                        <div class="contact-item">
                            <i class="fa-brands fa-instagram"></i>
                            <span>@floraindo_ofc</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 FloraIndo. All rights reserved. | Designed with ❤️ for Indonesia's Flora</p>
            </div>
        </footer>
        <!-- Footer End -->
    </div>

</body>
</html>