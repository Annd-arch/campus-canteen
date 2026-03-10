<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Redirect jika tidak login
if (!isAdminLoggedIn()) {
    showMessage('Silakan login terlebih dahulu.', 'error');
    redirect('login.php');
}

// Ambil ID menu
$menu_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Validasi menu
if ($menu_id <= 0) {
    showMessage('ID menu tidak valid.', 'error');
    redirect('menu.php');
}

// Ambil data menu
$menu = getMenuItem($conn, $menu_id);
if (!$menu) {
    showMessage('Menu tidak ditemukan.', 'error');
    redirect('menu.php');
}

// Hapus menu
$result = deleteMenu($conn, $menu_id);

if ($result['success']) {
    // Hanya hapus gambar jika menu dihapus dari database
    if ($result['deleted'] && $menu['gambar'] != 'default.jpg') {
        @unlink('../assets/img/menu/' . $menu['gambar']);
    }

    if ($result['deleted']) {
        showMessage('Menu berhasil dihapus.', 'success');
    } else {
        showMessage('Menu tidak dapat dihapus karena digunakan dalam pesanan. Status menu telah diubah menjadi tidak tersedia (tidak ditampilkan ke pengguna).', 'warning');
    }
} else {
    showMessage('Terjadi kesalahan saat menghapus menu.', 'error');
}

redirect('menu.php');
