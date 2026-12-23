<?php
include 'koneksi.php';
if ($t = bearer()) db_exec("DELETE FROM sesi WHERE token = ?", "s", [$t]);
respon(["status" => "success"]);
?>
