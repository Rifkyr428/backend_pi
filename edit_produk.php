<?php
// POST multipart: id + field yang ingin diubah (foto baru opsional).
// Mahasiswa hanya boleh mengubah jasa miliknya sendiri.
include 'koneksi.php';
$u = izin_tulis(['admin', 'mahasiswa']);

wajib(['id']);
$id = (int)input('id');
$lama = db_one("SELECT * FROM produk WHERE id = ?", "i", [$id]);
if (!$lama) gagal("Produk tidak ditemukan", 404);
if ($u && $u['role'] === 'mahasiswa' && (int)$lama['id_mahasiswa'] !== (int)$u['id']) gagal("Bukan jasa Anda", 403);

$set = []; $types = ""; $par = [];
$teks = ['nama_produk' => 's', 'deskripsi' => 's', 'id_kategori' => 'i', 'harga' => 'i', 'stok' => 'i',
         'waktu_pengerjaan' => 'i', 'maks_revisi' => 'i'];
foreach ($teks as $f => $t) {
    if (input($f) !== null) { $set[] = "$f = ?"; $types .= $t; $par[] = $t === 'i' ? (int)input($f) : input($f); }
}
if (in_array(input('status'), ['aktif', 'nonaktif'])) { $set[] = "status = ?"; $types .= "s"; $par[] = input('status'); }

if ($path = simpan_upload('foto')) {
    hapus_file($lama['foto']);
    $set[] = "foto = ?"; $types .= "s"; $par[] = $path;
}

if ($set) {
    $types .= "i"; $par[] = $id;
    db_exec("UPDATE produk SET " . implode(", ", $set) . " WHERE id = ?", $types, $par);
}
respon(["status" => "updated"]);
?>
