<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Logout admin
adminLogout();

showMessage('Anda telah berhasil logout.', 'info');
redirect('../login.php');
