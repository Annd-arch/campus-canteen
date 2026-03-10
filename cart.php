<?php
require_once 'includes/header.php';

if (isAdminLoggedIn()) {
    showMessage('Anda adalah admin, tidak bisa memesan makanan!', 'error');
    redirect('./index.php');
}
?>

<div class="cart-container">
    <h2>Keranjang Belanja</h2>

    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
        <div class="cart-items">
            <?php
            $total = 0;
            foreach ($_SESSION['cart'] as $index => $item):
                $menu_item = getMenuItem($conn, $item['id']);
                if ($menu_item):
                    $subtotal = $menu_item['harga'] * $item['quantity'];
                    $total += $subtotal;
            ?>
                    <div class="cart-item">
                        <img src="assets/img/menu/<?php echo $menu_item['gambar']; ?>" alt="<?php echo $menu_item['nama']; ?>" class="cart-item-img">
                        <div class="cart-item-details">
                            <div class="cart-item-name"><?php echo $menu_item['nama']; ?></div>
                            <div class="cart-item-price">Rp <?php echo number_format($menu_item['harga'], 0, ',', '.'); ?></div>
                            <?php if (!empty($item['note'])): ?>
                                <div class="cart-item-note">Catatan: <?php echo $item['note']; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="cart-item-actions">
                            <form action="update_cart.php" method="post" class="cart-item-quantity">
                                <input type="hidden" name="index" value="<?php echo $index; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input">
                                <input type="hidden" name="note" value="<?php echo $item['note']; ?>">
                                <button type="submit" class="btn">Update</button>
                            </form>
                            <form action="remove_from_cart.php" method="post">
                                <input type="hidden" name="index" value="<?php echo $index; ?>">
                                <button type="submit" class="remove-btn">Hapus</button>
                            </form>
                        </div>
                    </div>
            <?php
                endif;
            endforeach;
            ?>
        </div>

        <div class="cart-summary">
            <div class="cart-total">
                <span>Total:</span>
                <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
            </div>
            <a href="checkout.php" class="btn checkout-btn">Checkout</a>
        </div>
    <?php else: ?>
        <div class="cart-empty">
            <p style="margin-bottom: 20px;">Keranjang belanja Anda kosong.</p>
            <a href="menu.php" class="btn">Lihat Menu</a>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>