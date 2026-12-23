<?php
// Dipanggil berkala (cron / saat admin membuka dashboard): akhiri langganan prioritas yang habis
include 'koneksi.php';
db_exec("UPDATE langganan_prioritas SET status = 'berakhir' WHERE status = 'aktif' AND tanggal_selesai < CURDATE()");
db_exec("UPDATE produk SET is_prioritas = 0 WHERE is_prioritas = 1
         AND id NOT IN (SELECT id_produk FROM langganan_prioritas WHERE status = 'aktif')");
respon(["status" => "ok"]);
?>
