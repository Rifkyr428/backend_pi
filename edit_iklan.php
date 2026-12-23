<?php
// Admin: POST {id, aktif?, judul?, link?, tanggal_mulai?, tanggal_selesai?}
include 'koneksi.php';
user_login(['admin']);
wajib(['id']);

$set = []; $types = ""; $par = [];
foreach (['judul' => 's', 'link' => 's', 'tanggal_mulai' => 's', 'tanggal_selesai' => 's', 'aktif' => 'i'] as $f => $t) {
    if (input($f) !== null) { $set[] = "$f = ?"; $types .= $t; $par[] = $t === 'i' ? (int)input($f) : (input($f) ?: null); }
}
if ($g = simpan_upload('gambar', 'upload/iklan/')) { $set[] = "gambar = ?"; $types .= "s"; $par[] = $g; }
if ($set) { $types .= "i"; $par[] = (int)input('id'); db_exec("UPDATE iklan SET " . implode(", ", $set) . " WHERE id = ?", $types, $par); }
respon(["status" => "updated"]);
?>
