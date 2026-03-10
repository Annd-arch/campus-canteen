<?php
require_once 'includes/header.php';

// Redirect jika tidak login
if (!isLoggedIn()) {
    showMessage('Silakan login terlebih dahulu.', 'error');
    redirect('login.php?redirect=checkout.php');
}

// Redirect jika login sebagai admin
if (isAdminLoggedIn()) {
    showMessage('Admin tidak dapat mengakses halaman checkout.', 'error');
    redirect('index.php');
}

// Redirect jika keranjang kosong
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    showMessage('Keranjang belanja Anda kosong.', 'info');
    redirect('menu.php');
}

// Proses checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $catatan = clean($conn, $_POST['catatan']);
    $metode_pembayaran = clean($conn, $_POST['metode_pembayaran']);
    $total = getCartTotal($conn);

    // Validasi metode pembayaran
    if (!in_array($metode_pembayaran, ['cash', 'qris'])) {
        showMessage('Metode pembayaran tidak valid.', 'error');
        redirect('checkout.php');
    }

    // Buat pesanan baru
    $order_id = createOrderWithPayment($conn, $_SESSION['user_id'], $total, $metode_pembayaran, $catatan);

    if ($order_id) {
        // Tambahkan detail pesanan
        foreach ($_SESSION['cart'] as $item) {
            $menu_item = getMenuItem($conn, $item['id']);
            if ($menu_item) {
                addOrderDetail($conn, $order_id, $item['id'], $item['quantity'], $menu_item['harga'], $item['note']);
            }
        }

        // Kosongkan keranjang
        $_SESSION['cart'] = [];

        // Redirect berdasarkan metode pembayaran
        if ($metode_pembayaran == 'qris') {
            redirect('payment_qris.php?order_id=' . $order_id);
        } else {
            showMessage('Pesanan berhasil dibuat. Terima kasih telah memesan!', 'success');
            redirect('orders.php');
        }
    } else {
        showMessage('Terjadi kesalahan saat membuat pesanan.', 'error');
    }
}

// Ambil data user
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<div class="container">
    <div class="checkout-container">
        <h2>Checkout</h2>

        <div class="checkout-info">
            <div class="checkout-section">
                <h3>Informasi Pemesan</h3>
                <p><strong>Nama:</strong> <?php echo $user['nama_lengkap']; ?></p>
                <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
                <p><strong>No. Telepon:</strong> <?php echo $user['no_telp'] ? $user['no_telp'] : '-'; ?></p>
            </div>

            <div class="checkout-section">
                <h3>Pesanan Anda</h3>
                <table class="checkout-table">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        foreach ($_SESSION['cart'] as $item):
                            $menu_item = getMenuItem($conn, $item['id']);
                            if ($menu_item):
                                $subtotal = $menu_item['harga'] * $item['quantity'];
                                $total += $subtotal;
                        ?>
                                <tr>
                                    <td>
                                        <?php echo $menu_item['nama']; ?>
                                        <?php if (!empty($item['note'])): ?>
                                            <br><small>Catatan: <?php echo $item['note']; ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>Rp <?php echo number_format($menu_item['harga'], 0, ',', '.'); ?></td>
                                    <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                                </tr>
                        <?php
                            endif;
                        endforeach;
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">Total</th>
                            <th>Rp <?php echo number_format($total, 0, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <form action="" method="post">
                <div class="checkout-section">
                    <h3>Metode Pembayaran</h3>
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="metode_pembayaran" value="cash" checked>
                            <span>Bayar di Tempat (Cash)</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="metode_pembayaran" value="qris">
                            <span>QRIS (QR Code Payment)</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="catatan">Catatan Pesanan (Opsional)</label>
                    <textarea name="catatan" id="catatan" class="form-control" rows="3"></textarea>
                </div>

                <div class="checkout-actions">
                    <a href="cart.php" class="btn btn-secondary">Kembali ke Keranjang</a>
                    <button type="submit" class="btn">Konfirmasi Pesanan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .checkout-container {
        background-color: var(--white-color);
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
        margin: 30px 0;
    }

    .checkout-section {
        margin-bottom: 30px;
    }

    .checkout-section h3 {
        color: var(--primary-color);
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }

    .checkout-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .checkout-table th,
    .checkout-table td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    .checkout-table th {
        background-color: var(--background-color);
    }

    .checkout-table tfoot th,
    .checkout-table tfoot td {
        font-weight: bold;
        color: var(--primary-color);
    }

    .checkout-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
    }

    .btn-secondary {
        background-color: #6c757d;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    .payment-options {
        margin-bottom: 20px;
    }

    .payment-option {
        display: block;
        margin-bottom: 10px;
        padding: 15px;
        border: 1px solid var(--border-color);
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .payment-option:hover {
        border-color: var(--primary-color);
    }

    .payment-option input[type="radio"] {
        margin-right: 10px;
    }

    .payment-option span {
        font-weight: bold;
    }
</style>

<?php
require_once 'includes/footer.php';
?>