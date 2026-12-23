<?php
include 'koneksi.php';

// Ambil semua kategori, terbaru di atas
$result = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id DESC");

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
