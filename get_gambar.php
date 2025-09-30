<?php
require 'config/db.php';

$kategori = $_GET['kategori'] ?? '';

switch ($kategori) {
  case 'hias':
    $table = 'm_tanaman_hias';
    break;
  case 'endemik':
    $table = 'm_tanaman_endemik';
    break;
  case 'pangan':
    $table = 'm_tanaman_pangan';
    break;
  case 'kayu':
    $table = 'm_tanaman_kayu';
    break;
  case 'obat':
    $table = 'm_tanaman_obat';
    break;
  case 'langka':
    $table = 'm_tanaman_langka';
    break;
  default:
    $table = '';
}

$gambar = [];
if ($table != '') {
  $stmt = $pdo->query("SELECT gambar FROM $table LIMIT 10");
  $gambar = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

header('Content-Type: application/json');
echo json_encode($gambar);
