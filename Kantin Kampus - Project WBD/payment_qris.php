<?php
require_once 'includes/header.php';

// Redirect jika tidak login
if (!isLoggedIn()) {
    showMessage('Silakan login terlebih dahulu.', 'error');
    redirect('login.php');
}

if (isAdminLoggedIn()) {
    showMessage('Anda adalah admin, tidak bisa mengakses halaman pembayaran user!', 'error');
    redirect('./index.php');
}

// Ambil ID pesanan
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Validasi pesanan
if ($order_id <= 0) {
    showMessage('ID pesanan tidak valid.', 'error');
    redirect('orders.php');
}

// Ambil data pesanan
$order = getOrder($conn, $order_id);

// Validasi kepemilikan pesanan
if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    showMessage('Pesanan tidak ditemukan atau Anda tidak memiliki akses.', 'error');
    redirect('orders.php');
}

// Validasi metode pembayaran
if ($order['metode_pembayaran'] != 'qris') {
    showMessage('Metode pembayaran bukan QRIS.', 'error');
    redirect('orders.php');
}

// Proses konfirmasi pembayaran
if (isset($_POST['confirm_payment'])) {
    // Dalam implementasi nyata, di sini akan ada verifikasi pembayaran
    // Untuk contoh ini, kita langsung update status pembayaran
    $sql = "UPDATE pesanan SET status_pembayaran = 'sudah_dibayar' WHERE id = $order_id";

    if (mysqli_query($conn, $sql)) {
        showMessage('Pembayaran berhasil dikonfirmasi. Terima kasih!', 'success');
        redirect('orders.php');
    } else {
        showMessage('Terjadi kesalahan saat mengkonfirmasi pembayaran.', 'error');
    }
}
?>

<div class="container">
    <div class="qris-container">
        <h2>Pembayaran QRIS</h2>

        <div class="order-info">
            <p><strong>Nomor Pesanan:</strong> #<?php echo $order_id; ?></p>
            <p><strong>Total Pembayaran:</strong> Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></p>
            <p><strong>Status:</strong>
                <?php if ($order['status_pembayaran'] == 'belum_dibayar'): ?>
                    <span class="badge badge-warning">Menunggu Pembayaran</span>
                <?php else: ?>
                    <span class="badge badge-success">Sudah Dibayar</span>
                <?php endif; ?>
            </p>
        </div>

        <?php if ($order['status_pembayaran'] == 'belum_dibayar'): ?>
            <div class="qris-image-container">
                <h3>Scan QR Code untuk Membayar</h3>
                <img src="assets/img/qris-sample.png" alt="QRIS Code" class="qris-image">
            </div>

            <div class="qris-instructions">
                <h4>Cara Pembayaran:</h4>
                <ol>
                    <li>Buka aplikasi e-wallet atau mobile banking yang mendukung QRIS</li>
                    <li>Pilih menu Scan QR atau QRIS</li>
                    <li>Scan QR Code di atas</li>
                    <li>Periksa detail transaksi</li>
                    <li>Masukkan PIN atau password</li>
                    <li>Selesaikan pembayaran</li>
                    <li>Klik tombol "Konfirmasi Pembayaran" di bawah setelah pembayaran berhasil</li>
                </ol>
            </div>

            <form action="" method="post" class="payment-confirmation">
                <input type="hidden" name="confirm_payment" value="1">
                <button type="submit" class="btn">Konfirmasi Pembayaran</button>
            </form>

            <div class="back-link">
                <a href="orders.php">Kembali ke Daftar Pesanan</a>
            </div>
        <?php else: ?>
            <div class="payment-success">
                <h3>Pembayaran Berhasil!</h3>
                <p>Terima kasih atas pembayaran Anda. Pesanan Anda sedang diproses.</p>
                <a href="orders.php" class="btn">Lihat Pesanan Saya</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .qris-container {
        background-color: var(--white-color);
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 30px;
        margin: 30px 0;
        text-align: center;
    }

    .qris-container h2 {
        color: var(--primary-color);
        margin-bottom: 20px;
    }

    .order-info {
        background-color: var(--background-color);
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 30px;
        text-align: left;
    }

    .qris-image-container {
        margin: 30px 0;
    }

    .qris-image {
        max-width: 300px;
        border: 1px solid var(--border-color);
        padding: 10px;
        border-radius: 4px;
    }

    .qris-instructions {
        text-align: left;
        margin: 30px auto;
        max-width: 600px;
        padding: 20px;
        background-color: var(--info-bg);
        color: var(--info-text);
        border-radius: 4px;
    }

    .qris-instructions h4 {
        margin-bottom: 15px;
    }

    .qris-instructions ol {
        padding-left: 20px;
    }

    .qris-instructions li {
        margin-bottom: 10px;
    }

    .payment-confirmation {
        margin: 30px 0;
    }

    .back-link {
        margin-top: 20px;
    }

    .back-link a {
        color: var(--primary-color);
        text-decoration: none;
    }

    .back-link a:hover {
        text-decoration: underline;
    }

    .payment-success {
        padding: 30px;
        background-color: var(--success-bg);
        color: var(--success-text);
        border-radius: 4px;
        margin: 30px 0;
    }

    .badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 14px;
    }

    .badge-warning {
        background-color: var(--warning-bg);
        color: var(--warning-text);
    }

    .badge-success {
        background-color: var(--success-bg);
        color: var(--success-text);
    }
</style>

<?php
require_once 'includes/footer.php';
?>