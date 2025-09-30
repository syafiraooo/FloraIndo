<?php 
require 'config/db.php';

// ambil input
$q = isset($_GET['gsearch']) ? trim($_GET['gsearch']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

// base query
$sql = "SELECT * FROM m_tanaman_endemik WHERE 1";
$params = [];

// filter pencarian
if ($q !== '') {
    $sql .= " AND (
        nama_tanaman LIKE ? OR
        nama_ilmiah LIKE ? OR
        asal_habitat LIKE ? OR
        manfaat LIKE ? OR
        status_konservasi LIKE ? OR
        ciri_fisik LIKE ?
    )";
    $kw = "%$q%";
    $params = [$kw, $kw, $kw, $kw, $kw, $kw];
}


// sorting
switch ($sort) {
    case "latest": $sql .= " ORDER BY id DESC"; break;
    case "oldest": $sql .= " ORDER BY id ASC"; break;
    case "az":     $sql .= " ORDER BY nama_tanaman ASC"; break;
    case "za":     $sql .= " ORDER BY nama_tanaman DESC"; break;
}

// eksekusi
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tanaman = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <link rel="stylesheet" href="tanaman.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>

    <div class="search-and-back">
        <a href="information.php" class="back-button"><svg xmlns="http://www.w3.org/2000/svg" height="25px" viewBox="0 -960 960 960" width="25px" fill="#e3e3e3"><path d="m313-440 224 224-57 56-320-320 320-320 57 56-224 224h487v80H313Z"/></svg></a>
        <span class="judul">TUMBUHAN ENDEMIK</span>

        <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <input type="search" id="gsearch" name="gsearch" placeholder="Cari" class="search" value="<?php echo htmlspecialchars($q); ?>">
        </form>

        <div class="filter-wrapped">
        <a href="#" id="filterBtn" class="filter-button">
            <svg xmlns="http://www.w3.org/2000/svg" height="25px" viewBox="0 -960 960 960" width="25px" fill="#e3e3e3"><path d="M400-240v-80h160v80H400ZM240-440v-80h480v80H240ZM120-640v-80h720v80H120Z"/></svg>
        </a>
            <div class="filter-box" id="filterBox">
                <form method="get" action="">
                <input type="hidden" name="gsearch" value="<?php echo htmlspecialchars($q); ?>">
                <select name="sort">
                    <option value="" <?= !isset($_GET['sort']) ? 'selected' : '' ?>>Urutkan</option>
                    <option value="latest" <?= (isset($_GET['sort']) && $_GET['sort'] == 'latest') ? 'selected' : '' ?>>Terbaru</option>
                    <option value="oldest" <?= (isset($_GET['sort']) && $_GET['sort'] == 'oldest') ? 'selected' : '' ?>>Terlama</option>
                    <option value="az" <?= (isset($_GET['sort']) && $_GET['sort'] == 'az') ? 'selected' : '' ?>>A → Z</option>
                    <option value="za" <?= (isset($_GET['sort']) && $_GET['sort'] == 'za') ? 'selected' : '' ?>>Z → A</option>
                </select>
                    <button type="submit" class="apply-btn">Terapkan</button>
                </form>
            </div> 
        </div>
    </div>

    <div class="rectangle"></div>
        <div class="menu-content">
            <?php if (count($tanaman) === 0): ?>
                <h1 class="no-data">Data tidak ditemukan untuk "<?php echo htmlspecialchars($q); ?>"</h1>
            <?php else: ?>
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

    <div class="container">
        <div class="rectangle1"></div>
        <img src="gambar/shiyan-shirani-ZaD-QrtJehE-unsplash.jpg" class="img-contain">
        <div class="rectangle2"></div>
    </div>

    <script>
        document.querySelectorAll('.text-menu').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            const isiMenu = link.nextElementSibling;
            isiMenu.classList.toggle('show');
            });
        });

        const filterBtn = document.getElementById("filterBtn");
        const filterBox = document.getElementById("filterBox");

        filterBtn.addEventListener("click", (e) => {
        e.preventDefault();
        filterBox.style.display = 
            filterBox.style.display === "block" ? "none" : "block";
        });
    </script>

</body>
</html>