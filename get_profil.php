<?php
// GET (token) → profil user yang sedang login
include 'koneksi.php';
$u = user_login();
respon(profil_lengkap($u['id']));
?>
