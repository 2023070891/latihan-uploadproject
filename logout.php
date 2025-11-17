<?php
session_start();

// ambil tujuan redirect sebelum session di-destroy
$redirect = isset($_SESSION['return_to']) && !empty($_SESSION['return_to'])
    ? $_SESSION['return_to']
    : 'index.php';

// bersihkan session lalu redirect
session_unset();
session_destroy();

header('Location: ' . $redirect);
exit;
?>