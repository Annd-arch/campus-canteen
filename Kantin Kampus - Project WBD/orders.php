<?php
require_once 'includes/header.php';

// Redirect jika tidak login
if (!isLoggedIn()) {
    showMessage('Silakan login terlebih dahulu.', 'error');
    redirect('login.php?redirect=orders.php');
}

// Ambil pesanan pengguna
$user_id = $_SESSION['user_id'];
$orders = getUserOrders($conn, $user_id);

// Proses konfirmasi pembayaran cash
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_cash_payment'])) {
    $order_id = (int)$_POST['order_id'];

    // Validasi pesanan
    $order = getOrder($conn, $order_id);
    if (!$order || $order['user_id'] != $user_id) {
        showMessage('Pesanan tidak valid.', 'error');
    } else if ($order['metode_pembayaran'] != 'cash') {
        showMessage('Metode pembayaran bukan cash.', 'error');
    } else {
        // Update status pembayaran
        $sql = "UPDATE pesanan SET status_pembayaran = 'sudah_dibayar' WHERE id = $order_id";
        if (mysqli_query($conn, $sql)) {
            showMessage('Pembayaran cash berhasil dikonfirmasi.', 'success');
            // Refresh data
            $orders = getUserOrders($conn, $user_id);
        } else {
            showMessage('Terjadi kesalahan saat mengkonfirmasi pembayaran.', 'error');
        }
    }
}
?>

<div class="container">
    <div class="order-container">
        <h2>Pesanan Saya</h2>

        <?php if (count($orders) > 0): ?>
            <div class="order-list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-item">
                        <div class="order-header">
                            <div class="order-id">Pesanan #<?php echo $order['id']; ?></div>
                            <div class="order-date"><?php echo date('d/m/Y H:i', strtotime($order['tanggal'])); ?></div>
                            <div class="order-status <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></div>
                        </div>

                        <!-- Tambahkan informasi pembayaran di bawah order-header -->
                        <div class="payment-info">
                            <div class="payment-method">Metode: <strong><?php echo ucfirst($order['metode_pembayaran']); ?></strong></div>
                            <div class="payment-status <?php echo $order['status_pembayaran']; ?>">
                                <?php echo $order['status_pembayaran'] == 'sudah_dibayar' ? 'Sudah Dibayar' : 'Belum Dibayar'; ?>
                            </div>
                        </div>

                        <div class="order-details">
                            <?php
                            $details = getOrderDetails($conn, $order['id']);
                            foreach ($details as $detail):
                            ?>
                                <div class="order-detail-item">
                                    <span class="order-detail-name"><?php echo $detail['nama']; ?></span>
                                    <span class="order-detail-quantity">x<?php echo $detail['jumlah']; ?></span>
                                    <span class="order-detail-price">Rp <?php echo number_format($detail['harga'] * $detail['jumlah'], 0, ',', '.'); ?></span>
                                </div>
                            <?php endforeach; ?>

                            <?php if (!empty($order['catatan'])): ?>
                                <div class="order-note">
                                    <strong>Catatan:</strong> <?php echo $order['catatan']; ?>
                                </div>
                            <?php endif; ?>

                            <div class="order-total">
                                Total: Rp <?php echo number_format($order['total'], 0, ',', '.'); ?>
                            </div>

                            <!-- Tambahkan tombol pembayaran jika belum dibayar -->
                            <?php if ($order['status_pembayaran'] == 'belum_dibayar'): ?>
                                <div class="payment-actions">
                                    <?php if ($order['metode_pembayaran'] == 'cash'): ?>
                                        <form action="" method="post">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <button type="submit" name="confirm_cash_payment" class="btn">Konfirmasi Pembayaran Cash</button>
                                        </form>
                                    <?php else: ?>
                                        <a href="payment_qris.php?order_id=<?php echo $order['id']; ?>" class="btn">Lanjutkan Pembayaran QRIS</a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="order-empty">
                <p>Anda belum memiliki pesanan.</p>
                <a href="menu.php" class="btn" style="margin-top: 15px;">Lihat Menu</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .order-detail-item {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
    }

    .order-detail-name {
        flex-grow: 1;
    }

    .order-detail-quantity {
        margin: 0 15px;
    }

    .order-detail-price {
        font-weight: bold;
    }

    .order-note {
        margin-top: 10px;
        padding: 10px;
        background-color: #f8f8f8;
        border-radius: 4px;
    }

    .order-empty {
        text-align: center;
        padding: 30px;
        color: #666;
    }

    /* Tambahan style untuk informasi pembayaran */
    .payment-info {
        display: flex;
        gap: 15px;
        margin: 10px 0;
        padding: 0 15px;
    }

    .payment-method {
        font-size: 14px;
    }

    .payment-status {
        font-size: 14px;
        padding: 2px 8px;
        border-radius: 4px;
    }

    .payment-status.sudah_dibayar {
        background-color: #d4edda;
        color: #155724;
    }

    .payment-status.belum_dibayar {
        background-color: #fff3cd;
        color: #856404;
    }

    .payment-actions {
        margin-top: 15px;
        text-align: right;
    }

    .payment-actions .btn {
        display: inline-block;
    }
</style>

<?php
require_once 'includes/footer.php';
?>