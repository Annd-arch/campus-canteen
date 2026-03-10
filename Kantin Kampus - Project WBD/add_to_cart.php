<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Redirect jika tidak login
if (isAdminLoggedIn()) {
    showMessage('Anda adalah admin, tidak bisa memesan makanan!', 'error');
    redirect('./index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $menu_id = isset($_POST['menu_id']) ? (int)$_POST['menu_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $note = isset($_POST['note']) ? clean($conn, $_POST['note']) : '';

    // Validasi
    if ($menu_id <= 0 || $quantity <= 0) {
        showMessage('Data tidak valid.', 'error');
        redirect('menu.php');
    }

    // Cek apakah menu tersedia
    $menu = getMenuItem($conn, $menu_id);
    if (!$menu || !$menu['tersedia']) {
        showMessage('Menu tidak tersedia.', 'error');
        redirect('menu.php');
    }

    // Tambahkan ke keranjang
    addToCart($menu_id, $quantity, $note);

    showMessage('Menu berhasil ditambahkan ke keranjang.', 'success');
    redirect('cart.php');
} else {
    redirect('menu.php');
}
