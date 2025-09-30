<?php 
require 'config/db.php';

// ambil data dari database
$stmt = $pdo->query("SELECT * FROM m_tanaman_endemik");
$tanaman = $stmt->fetchAll(PDO::FETCH_ASSOC);

require 'config/db.php';

// cek kalau ada input pencarian
$q = isset($_GET['gsearch']) ? $_GET['gsearch'] : '';

if ($q != '') {
    $stmt = $pdo->prepare("SELECT * FROM m_tanaman_endemik
                           WHERE nama_tanaman LIKE :q1 
                              OR nama_ilmiah LIKE :q2 
                              OR asal_habitat LIKE :q3 
                              OR manfaat LIKE :q4 
                              OR status_konservasi LIKE :q5 
                              OR ciri_fisik LIKE :q6");
    
    $stmt->execute([
        ':q1' => "%$q%",
        ':q2' => "%$q%",
        ':q3' => "%$q%",
        ':q4' => "%$q%",
        ':q5' => "%$q%",
        ':q6' => "%$q%"
    ]);
} else {
    $stmt = $pdo->query("SELECT * FROM m_tanaman_endemik");
}


$tanaman = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>FloraIndo</title>
  <link rel="website icon" type="png" href="gambar/logoFloraIndo.png">
  <link rel="stylesheet" href="style.css"> <!-- CSS kamu -->
</head>

<style>

body {
  font-family: 'Montserrat', sans-serif;
  background: #f4f7f6;
  margin: 0;
  padding: 20px;
}

h1 {
  text-align: center;
  margin-bottom: 30px;
}

.card-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
}

.card {
  background: white;
  border-radius: 15px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  overflow: hidden;
  transition: transform 0.3s;
}

.card:hover {
  transform: translateY(-5px);
}

.card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

.card-content {
  padding: 15px;
}

.card-content h2 {
  margin: 0 0 10px;
}
</style>
<body>

  <h1>🌿 Daftar Tanaman Endemik Indonesia 🌿</h1>

  <div class="card-container">
    <?php foreach ($tanaman as $t): ?>
      <div class="card">
        <img src="<?php echo $t['gambar']; ?>" alt="<?php echo $t['nama_tanaman']; ?>">
        <div class="card-content">
          <h2><?php echo $t['nama_tanaman']; ?></h2>
          <p><em><?php echo $t['nama_ilmiah']; ?></em></p>
          <p><strong>Habitat:</strong> <?php echo $t['asal_habitat']; ?></p>
          <p><strong>Manfaat:</strong> <?php echo $t['manfaat']; ?></p>
          <p><strong>Status:</strong> <?php echo $t['status_konservasi']; ?></p>
          <p><?php echo $t['ciri_fisik']; ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

</body>
</html>
