<?php
// Koneksi ke database
$host = "localhost";
$user = "root"; // ganti sesuai setting MySQL kamu
$pass = "";
$db   = "db_floraindo";

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$success = false;
$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    $sql = "INSERT INTO contact (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";

    if (mysqli_query($conn, $sql)) {
        $success = true;
    } else {
        $errorMsg = mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>FloraIndo</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
<?php if ($success): ?>
    Swal.fire({
        title: 'Terimakasih!',
        text: 'Pesan kamu sudah terkirim',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = 'contact.html';
    });
<?php else: ?>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Terjadi kesalahan: <?= $errorMsg ?>'
    }).then(() => {
        window.location.href = 'contact.html';
    });
<?php endif; ?>
</script>

</body>
</html>
