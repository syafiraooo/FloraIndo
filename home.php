<?php
require 'config/db.php';               // pastikan $pdo = new PDO(...) di file ini
date_default_timezone_set('Asia/Jakarta'); // set timezone sesuai kebutuhan

// whitelist tabel supaya aman (hindari SQL injection)
$allowedTables = [
  'm_tanaman_hias',
  'm_tanaman_pangan',
  'm_tanaman_endemik',
  'm_tanaman_obat',
  'm_tanaman_kayu',
  'm_tanaman_langka'
];


// fungsi untuk ambil 1 sorotan berdasarkan hari (pakai id langsung)
function getDailySorotan(PDO $pdo, string $table, array $allowedTables) {
    if (!in_array($table, $allowedTables)) return null;

    // hitung total rows
    $countSql = "SELECT COUNT(*) FROM `$table`";
    $total = (int) $pdo->query($countSql)->fetchColumn();
    if ($total === 0) return null;

    // index berdasarkan hari
    $dayIndex = (int) floor(time() / 86400);

    // tentukan id sesuai hari (1 sampai total, lalu muter lagi)
    $idHariIni = ($dayIndex % $total) + 1;

    // ambil baris berdasarkan id
    $sql = "SELECT * FROM `$table` WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $idHariIni, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ? $row : null;
}

// ambil sorotan semua tabel
$sorotans = [];
foreach ($allowedTables as $tbl) {
    $s = getDailySorotan($pdo, $tbl, $allowedTables);
    if ($s) {
        $sorotans[$tbl] = $s;
    } else {
        echo "<!-- DEBUG: tabel $tbl tidak ada data -->";
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FloraIndo</title>
    <link rel="website icon" type="png" href="gambar/logoFloraIndo.png">
    <link rel="website icon" type="png" href="gambar/logoFloraIndo.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300;400;500&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mea+Culpa:wght@400&display=swap" /> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="home.css" />  
    <link href="https://fonts.googleapis.com/css2?family=Mea+Culpa&family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

</head>
<body>
    <div class="main-container">
        <nav>
            <ul class="sidebar">
            <li onclick=hideSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></a></li>
            <li><a href="home.php" class="nav-list">HOME</a></li>
            <li><a href="about.html" class="nav-list">ABOUT</a></li>
            <li><a href="information.php" class="nav-list">INFORMATION</a></li>
            <li><a href="contact.html" class="nav-list">CONTACT</a></li>
            </ul> 
            <ul class="navbar">
            <li class="hideOnMobile"><a href="home.php" class="nav-list active">HOME</a></li>
            <li class="hideOnMobile"><a href="about.html" class="nav-list">ABOUT</a></li>
            <li class="hideOnMobile"><a href="information.php" class="nav-list">INFORMATION</a></li>
            <li class="hideOnMobile"><a href="contact.html" class="nav-list">CONTACT</a></li>
            </ul>
            <div class="navmenu-bg">
            <li class="menu-button"onclick=showSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="25px" viewBox="0 -960 960 960" width="25px" fill="#e3e3e3"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg></a></li>
            </div>
        </nav> 

        <div class="judul">
            <div class="box">
            <div class="F">F</div>
            <div class="text-group">
                <div class="floraindo">lora<span class="indo">Indo </span>- <span class="J">J</span><span class="jelajahi">elajahi Flora Nusantara</span></div>
            </div>
            </div>
        </div>

        <div class="text-group1">
            <div class="p2">Temukan kekayaan hayati Indonesia melalui beragam informasi flora dari sabang sampai merauke.</div>
        </div>

        <div class="container">
            <div class="rectangle1"></div>
                <img src="gambar/viktoriya-jmOjIdaFrLI-unsplash.jpg" class="img-contain">
            <div class="rectangle2"></div>
        </div>
    </div>

    <div class="data">
        <div class="d1">
            <div class="angka">
                <span data-target="200">0</span>+
            </div>
            <div class="huruf">
                <span>Tanaman Terbatas</span>
            </div>
        </div>
        <div class="d2">
            <div class="angka">
                <span data-target="3">0</span>+
            </div>
            <div class="huruf">
                <span>Kategori Tanaman</span>
            </div>
        </div>
        <div class="d3">
            <div class="angka">
                <span data-target="30">0</span>+
            </div>
            <div class="huruf">
                <span>Provinsi Indonesia</span>
            </div>
        </div>
    </div>

    <div class="k1">
        <div class="text-group2">
            <div class="tx1">KAMI PERKENALKAN TENTANG BERBAGAI</div>
            <div class="tx2"><span class="txF">F</span>LORA <span class="indo2">INDO</span>NESIA</div>
            <div CLASS="tx3">UNTUK ANDA</div>
        </div>
        <div class="img-bg">
            <img src="gambar/hh.png" class="img-bg1">
        </div>
    </div>

    <div class="box-container">
        <div class="box1">
            <img width="80" height="80" src="https://img.icons8.com/ios-glyphs/100/FFFFFF/hand-planting-1.png" alt="hand-planting-1"/>
            <h3>Status Konservasi Tanaman</h3>
        </div>
        <div class="box1">
            <img width="80" height="80" src="https://img.icons8.com/ios-glyphs/100/FFFFFF/visit.png" alt="visit"/>
            <h3>Letak Asal/Habitat Tanaman</h3>
        </div>
        <div class="box1">
            <img width="80" height="80" src="https://img.icons8.com/ios-glyphs/50/FFFFFF/leaf.png" alt="leaf"/>
            <h3>200+ Macam Tanaman Tersedia</h3>
        </div>
        <div class="box1">
            <img width="80" height="80" src="https://img.icons8.com/ios-glyphs/50/FFFFFF/herbal-medicine.png" alt="herbal-medicine"/>
            <h3>Khasiat dan Manfaat Tanaman</h3>
        </div>
        <div class="box1">
            <img width="80" height="80" src="https://img.icons8.com/ios-glyphs/100/FFFFFF/large-tree.png" alt="large-tree"/>
            <h3>Menyediakan Daftar Jenis Tanaman</h3>
        </div>
     </div>

  <div class="galeri">
    <span class="teksS">GALERI</span>
  </div>

  <div class="content-galeri">
    <div class="box-galeri" data-kategori="endemik">
        <div class="rectangle3"></div>
        <img src="" alt="tanaman endemik">
        <a>Tanaman Endemik</a>
    </div>

    <div class="box-galeri" data-kategori="hias">
        <div class="rectangle3"></div>
        <img src="" alt="tanaman hias">
        <a>Tanaman Hias</a>
    </div>

    <div class="box-galeri" data-kategori="pangan">
        <div class="rectangle3"></div>
        <img src="" alt="tanaman pangan">
        <a>Tanaman Pangan</a>
    </div>

    <div class="box-galeri" data-kategori="obat">
        <div class="rectangle3"></div>
        <img src="" alt="tanaman obat">
       <a>Tanaman Obat</a>
    </div>

    <div class="box-galeri" data-kategori="kayu">
        <div class="rectangle3"></div>
        <img src="" alt="tanaman kayu">
       <a>Tanaman Kayu</a>
    </div>

    <div class="box-galeri" data-kategori="langka">
        <div class="rectangle3"></div>
        <img src="" alt="tanaman langka">
        <a>Tanaman Langka</a>
    </div>
    </div>

    <script>
    document.querySelectorAll('.box-galeri').forEach(box => {
        const kategori = box.dataset.kategori;
        const imgTag = box.querySelector('img');

        imgTag.style.transition = "opacity 1s ease-in-out";

        fetch(`get_gambar.php?kategori=${kategori}`)
        .then(res => res.json())
        .then(gambarList => {
            if (gambarList.length > 0) {
                let index = 0;
                imgTag.src = gambarList[index];

                setInterval(() => {
                    imgTag.style.opacity = 0;
                    setTimeout(() => {
                        index = (index + 1) % gambarList.length;
                        imgTag.src = gambarList[index]; 
                        imgTag.onload = () => { imgTag.style.opacity = 1; }
                    }, 500);
                }, 3000);
            }
        })
        .catch(err => console.error(err));
    });
    </script>

<!-- sorotan start -->
<div class="sorotan">
  <div class="teks-sorot">
    <h2>SOROTAN HARI INI</h2>
  </div>

  <div class="content-sorot">
    <button class="prev-btn">◀</button>

    <!-- biarin wrapper & container tetap ada biar CSS lama kebaca -->
    <div class="slider-wrapper">
      <div class="slider-container">
        <?php foreach ($sorotans as $tbl => $s): ?>
          <div class="box-utama">
            <div class="box-sorot">
              <h3 class="judul-sorot">
                <?= htmlspecialchars($s['judul_sorotan'] ?? $s['nama_tanaman']) ?>
              </h3>
              <h4 class="subjudul">
                <?= htmlspecialchars($s['deskripsi_singkat'] ?? '') ?>
              </h4>
            </div>

            <div class="button-lihat">
                <a href="detail.php?tabel=<?= urlencode($tbl) ?>&id=<?= (int)($s['id'] ?? 0) ?>" class="lihat">
                LIHAT
                </a>
            </div>

            <img src="<?= htmlspecialchars($s['gambar'] ?: 'gambar/default.jpg') ?>"
            alt="<?= htmlspecialchars($s['nama_tanaman'] ?? '') ?>">
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <button class="next-btn">▶</button>
  </div>
</div>
<!-- sorotan end -->


        <script>
            
            function showSidebar(){
                const sidebar = document.querySelector('.sidebar')
                sidebar.style.display = 'flex'
            }
            function hideSidebar(){
                const sidebar = document.querySelector('.sidebar')
                sidebar.style.display = 'none'
            }



            const slider = document.querySelector(".slider-container");
            document.querySelector(".next-btn").addEventListener("click", () => {
                slider.scrollBy({ left: 500, behavior: "smooth" });
            });
            document.querySelector(".prev-btn").addEventListener("click", () => {
                slider.scrollBy({ left: -500, behavior: "smooth" });
            });



            
            const counters = document.querySelectorAll('.angka span');

            const runRandomCounter = (counter) => {
            const target = +counter.getAttribute('data-target');
            const duration = 1000; 
            const intervalTime = 100; 
            let elapsed = 0;
            const interval = setInterval(() => {
            
            const randomNum = Math.floor(Math.random() * target * 1.5);
            counter.innerText = randomNum;

            elapsed += intervalTime;
            if (elapsed >= duration) {
                clearInterval(interval);
                counter.innerText = target;
            }
            }, intervalTime);
            };

            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    runRandomCounter(counter);
                    observer.unobserve(counter); 
                }
                });
            }, { threshold: 0.3 });

            counters.forEach(counter => {
                observer.observe(counter);
            });

        </script>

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
                    <div class="contact-info-footer">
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
</body>
</html>