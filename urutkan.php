<?php
require 'config/db.php';

// ambil tabel dari parameter GET
$tabel = isset($_GET['tabel']) ? $_GET['tabel'] : '';
$sort  = isset($_GET['sort']) ? $_GET['sort'] : '';

// validasi biar aman, hanya tabel yang diperbolehkan
$allowed_tables = [
    'tanaman_pangan',
    'tanaman_obat',
    'tanaman_kayu',
    'tanaman_hias',
    'tanaman_langka',
    'tanaman_endemik'
];

if (!in_array($tabel, $allowed_tables)) {
    die("Tabel tidak valid.");
}

$sql = "SELECT * FROM $tabel";

switch ($sort) {
    case "terbaru":
        $sql .= " ORDER BY id DESC";
        break;
    case "terlama":
        $sql .= " ORDER BY id ASC";
        break;
    case "az":
        $sql .= " ORDER BY nama_tanaman ASC";
        break;
    case "za":
        $sql .= " ORDER BY nama_tanaman DESC";
        break;
}

$stmt = $pdo->query($sql);
$tanaman = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Urutkan Tanaman</title>
  <link rel="website icon" type="png" href="gambar/logoFloraIndo.png">
  <link rel="stylesheet" href="information.css">
</head>
<body>
  <h2>Data <?= ucfirst(str_replace("_"," ",$tabel)) ?></h2>

  <!-- Dropdown urutkan -->
  <form method="get" action="">
      <!-- simpan tabel tetap -->
      <input type="hidden" name="tabel" value="<?= $tabel ?>">
      
      <select name="sort">
          <option value="">Urutkan</option>
          <option value="terbaru" <?= $sort=="terbaru"?"selected":"" ?>>Terbaru</option>
          <option value="terlama" <?= $sort=="terlama"?"selected":"" ?>>Terlama</option>
          <option value="az" <?= $sort=="az"?"selected":"" ?>>A → Z</option>
          <option value="za" <?= $sort=="za"?"selected":"" ?>>Z → A</option>
      </select>
      <button type="submit">Terapkan</button>
  </form>

  <!-- Hasil data -->
  <div class="data-list">
      <?php if (count($tanaman) > 0): ?>
          <?php foreach ($tanaman as $row): ?>
              <p><?= $row['nama_tanaman'] ?> (<?= $row['nama_ilmiah'] ?>)</p>
          <?php endforeach; ?>
      <?php else: ?>
          <p>Tidak ada data tanaman.</p>
      <?php endif; ?>
  </div>
</body>
</html>
