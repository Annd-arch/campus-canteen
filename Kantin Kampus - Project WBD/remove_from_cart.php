<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isAdminLoggedIn()) {
    showMessage('Anda adalah admin, tidak bisa memesan makanan!', 'error');
    redirect('./index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $index = isset($_POST['index']) ? (int)$_POST['index'] : -1;

    // Validasi
    if ($index < 0) {
        showMessage('Data tidak valid.', 'error');
        redirect('cart.php');
    }

    // Hapus dari keranjang
    removeFromCart($index);

    showMessage('Item berhasil dihapus dari keranjang.', 'success');
    redirect('cart.php');
} else {
    redirect('cart.php');
}
