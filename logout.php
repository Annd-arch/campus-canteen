<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Hapus semua data session
session_unset();
session_destroy();

// Redirect ke halaman login
showMessage('Anda telah berhasil keluar.', 'info');
redirect('login.php');
?>