<?php
require 'config/db.php';

$tabel = $_GET['tabel'] ?? '';
$id    = $_GET['id'] ?? 0;

// biar aman, filter dulu nama tabel
$allowedTables = ['m_tanaman_hias', 'm_tanaman_pangan', 'm_tanaman_endemik', 'm_tanaman_obat', 'm_tanaman_kayu', 'm_tanaman_langka']; 
if (!in_array($tabel, $allowedTables)) {
    die("Tabel tidak valid");
}

// query data
$stmt = $pdo->prepare("SELECT * FROM $tabel WHERE id = :id");
$stmt->execute(['id' => $id]);
$tanaman = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tanaman) {
    die("Data tidak ditemukan");
}
// detail.php (tepat setelah query)
if (isset($_GET['debug'])) {
  var_dump($_GET);
  var_dump($tanaman);
  exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <link rel="website icon" type="png" href="gambar/logoFloraIndo.png">
  <title><?= htmlspecialchars($tanaman['nama_tanaman']) ?></title>
  <link rel="stylesheet" href="detail.css">
</head>
<body>
  <div class="detail-container">
    <h1><?= htmlspecialchars($tanaman['nama_tanaman']) ?></h1>
      <div class="position-detail">
        <div class="img-detail">
          <img src="<?= htmlspecialchars($tanaman['gambar']) ?>" 
              alt="<?= htmlspecialchars($tanaman['nama_tanaman']) ?>">
        </div>

        <div class="p-detail">
          <p><b>Nama Ilmiah:</b> <?= htmlspecialchars($tanaman['nama_ilmiah']) ?></p>
          <p><b>Asal/Habitat:</b> <?= htmlspecialchars($tanaman['asal_habitat']) ?></p>
          <p><b>Manfaat:</b> <?= htmlspecialchars($tanaman['manfaat']) ?></p>
          <p><b>Ciri Fisik:</b> <?= htmlspecialchars($tanaman['ciri_fisik']) ?></p>
          <p><b>Status Konservasi:</b> <?= htmlspecialchars($tanaman['status_konservasi']) ?></p>
          <p><b>Deskripsi Singkat:</b> <?= htmlspecialchars($tanaman['deskripsi_singkat']) ?></p>
        </div>
      </div>

    <div class="a-background">
      <a href="home.php">⬅ Kembali</a>
    </div>

  </div>
</body>
</html>
