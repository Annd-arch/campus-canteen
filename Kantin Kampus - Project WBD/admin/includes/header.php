<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Redirect jika tidak login
if (!isAdminLoggedIn()) {
    showMessage('Silakan login terlebih dahulu.', 'error');
    redirect('../login.php');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Kantin Kampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <header class="admin-header">
        <div class="container">
            <div class="admin-header-content">
                <div class="logo">
                    <a href="index.php">
                        <h1>Kantin Kampus - Admin</h1>
                    </a>
                </div>
                <div class="admin-user">
                    <span>Selamat datang, <?php echo $_SESSION['admin_nama']; ?></span>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="admin-container">
            <div class="admin-sidebar">
                <div class="admin-menu">
                    <ul>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                            <a href="index.php">Dashboard</a>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                            <a href="orders.php">Pesanan</a>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'menu.php' ? 'active' : ''; ?>">
                            <a href="menu.php">Menu</a>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'kategori.php' ? 'active' : ''; ?>">
                            <a href="kategori.php">Kategori</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="admin-content">
                <?php
                $message = getMessage();
                if ($message) {
                    echo '<div class="message ' . $message['type'] . '">' . $message['message'] . '</div>';
                }
                ?>