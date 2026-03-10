<?php
require_once 'config.php';
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Kampus</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <a href="index.php">
                        <h1>Kantin Kampus</h1>
                    </a>
                </div>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="menu.php">Menu</a></li>
                    <?php if (isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])): ?>
                        <li><a href="orders.php">Pesanan</a></li>
                        <li><a href="profile.php">Profil</a></li>
                        <li><a href="logout.php">Logout</a></li>
                        <li class="cart">
                            <a href="cart.php">
                                <span class="cart-icon">🛒</span>
                                <span class="cart-count"><?php echo getCartCount(); ?></span>
                            </a>
                        </li>
                    <?php elseif (isset($_SESSION['admin_id'])): ?>
                        <li><a href="admin/index.php">Dashboard Admin</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Masuk</a></li>
                        <li><a href="register.php">Daftar</a></li>
                        <li class="cart">
                            <a href="cart.php">
                                <span class="cart-icon">🛒</span>
                                <span class="cart-count"><?php echo getCartCount(); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <?php
        $message = getMessage();
        if ($message) {
            echo '<div class="message ' . $message['type'] . '">' . $message['message'] . '</div>';
        }
        ?>