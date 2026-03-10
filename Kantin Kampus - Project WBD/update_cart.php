<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isAdminLoggedIn()) {
    showMessage('Anda adalah admin, tidak bisa memesan makanan!', 'error');
    redirect('./index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $index = isset($_POST['index']) ? (int)$_POST['index'] : -1;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $note = isset($_POST['note']) ? clean($conn, $_POST['note']) : '';

    // Validasi
    if ($index < 0 || $quantity <= 0) {
        showMessage('Data tidak valid.', 'error');
        redirect('cart.php');
    }

    // Update keranjang
    updateCart($index, $quantity, $note);

    showMessage('Keranjang berhasil diperbarui.', 'success');
    redirect('cart.php');
} else {
    redirect('cart.php');
}
