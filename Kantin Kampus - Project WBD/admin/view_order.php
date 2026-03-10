<?php
require_once 'includes/header.php';

// Ambil ID pesanan
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Validasi pesanan
if ($order_id <= 0) {
    showMessage('ID pesanan tidak valid.', 'error');
    redirect('orders.php');
}

// Ambil data pesanan
$order = getOrder($conn, $order_id);
if (!$order) {
    showMessage('Pesanan tidak ditemukan.', 'error');
    redirect('orders.php');
}

// Ambil detail pesanan
$order_details = getOrderDetails($conn, $order_id);

// Proses update status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $new_status = clean($conn, $_POST['status']);
    
    // Validasi status
    if (!in_array($new_status, ['menunggu', 'diproses', 'selesai', 'dibatalkan'])) {
        showMessage('Status tidak valid.', 'error');
    } else {
        // Update status
        if (updateOrderStatus($conn, $order_id, $new_status)) {
            showMessage('Status pesanan berhasil diperbarui.', 'success');
            // Refresh data
            $order = getOrder($conn, $order_id);
        } else {
            showMessage('Terjadi kesalahan saat memperbarui status.', 'error');
        }
    }
}

// Proses update status pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_payment'])) {
    $new_payment_status = clean($conn, $_POST['payment_status']);
    
    // Validasi status pembayaran
    if (!in_array($new_payment_status, ['belum_dibayar', 'sudah_dibayar'])) {
        showMessage('Status pembayaran tidak valid.', 'error');
    } else {
        // Update status pembayaran
        $sql = "UPDATE pesanan SET status_pembayaran = '$new_payment_status' WHERE id = $order_id";
        
        if (mysqli_query($conn, $sql)) {
            showMessage('Status pembayaran berhasil diperbarui.', 'success');
            // Refresh data
            $order = getOrder($conn, $order_id);
        } else {
            showMessage('Terjadi kesalahan saat memperbarui status pembayaran.', 'error');
        }
    }
}
?>

<div class="admin-header">
    <h2>Detail Pesanan #<?php echo $order_id; ?></h2>
    <div class="admin-header-actions">
        <a href="orders.php" class="btn btn-secondary">Kembali ke Daftar Pesanan</a>
    </div>
</div>

<div class="order-detail-container">
    <div class="order-info-section">
        <h3>Informasi Pesanan</h3>
        <div class="order-info-grid">
            <div class="order-info-item">
                <span class="label">ID Pesanan:</span>
                <span class="value">#<?php echo $order['id']; ?></span>
            </div>
            <div class="order-info-item">
                <span class="label">Tanggal:</span>
                <span class="value"><?php echo date('d/m/Y H:i', strtotime($order['tanggal'])); ?></span>
            </div>
            <div class="order-info-item">
                <span class="label">Status:</span>
                <span class="value">
                    <span class="order-status <?php echo $order['status']; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </span>
            </div>
            <div class="order-info-item">
                <span class="label">Pembayaran:</span>
                <span class="value">
                    <span class="payment-status <?php echo $order['status_pembayaran']; ?>">
                        <?php echo $order['status_pembayaran'] == 'sudah_dibayar' ? 'Sudah Dibayar' : 'Belum Dibayar'; ?>
                    </span>
                </span>
            </div>
            <div class="order-info-item">
                <span class="label">Metode Pembayaran:</span>
                <span class="value"><?php echo ucfirst($order['metode_pembayaran']); ?></span>
            </div>
            <div class="order-info-item">
                <span class="label">Total:</span>
                <span class="value">Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></span>
            </div>
        </div>
        
        <?php if (!empty($order['catatan'])): ?>
            <div class="order-note">
                <h4>Catatan Pesanan:</h4>
                <p><?php echo $order['catatan']; ?></p>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="order-customer-section">
        <h3>Informasi Pelanggan</h3>
        <div class="customer-info">
            <p><strong>Nama:</strong> <?php echo $order['nama_lengkap']; ?></p>
            <p><strong>Username:</strong> <?php echo $order['username']; ?></p>
        </div>
    </div>
    
    <div class="order-items-section">
        <h3>Item Pesanan</h3>
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_details as $item): ?>
                        <tr>
                            <td>
                                <?php echo $item['nama']; ?>
                                <?php if (!empty($item['catatan'])): ?>
                                    <br><small>Catatan: <?php echo $item['catatan']; ?></small>
                                <?php endif; ?>
                            </td>
                            <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $item['jumlah']; ?></td>
                            <td>Rp <?php echo number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Total</th>
                        <th>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    
    <div class="order-actions-section">
        <h3>Aksi</h3>
        <div class="action-forms">
            <form action="" method="post" class="action-form">
                <div class="form-group">
                    <label for="status">Update Status Pesanan:</label>
                    <select name="status" id="status" class="form-control">
                        <option value="menunggu" <?php echo $order['status'] == 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                        <option value="diproses" <?php echo $order['status'] == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                        <option value="selesai" <?php echo $order['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                        <option value="dibatalkan" <?php echo $order['status'] == 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                    </select>
                </div>
                <button type="submit" name="update_status" class="btn">Update Status</button>
            </form>
            
            <form action="" method="post" class="action-form">
                <div class="form-group">
                    <label for="payment_status">Update Status Pembayaran:</label>
                    <select name="payment_status" id="payment_status" class="form-control">
                        <option value="belum_dibayar" <?php echo $order['status_pembayaran'] == 'belum_dibayar' ? 'selected' : ''; ?>>Belum Dibayar</option>
                        <option value="sudah_dibayar" <?php echo $order['status_pembayaran'] == 'sudah_dibayar' ? 'selected' : ''; ?>>Sudah Dibayar</option>
                    </select>
                </div>
                <button type="submit" name="update_payment" class="btn">Update Pembayaran</button>
            </form>
        </div>
    </div>
</div>

<style>
.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.order-detail-container {
    background-color: var(--white-color);
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin-bottom: 30px;
}

.order-info-section, .order-customer-section, .order-items-section, .order-actions-section {
    margin-bottom: 30px;
}

.order-info-section h3, .order-customer-section h3, .order-items-section h3, .order-actions-section h3 {
    color: var(--primary-color);
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.order-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 15px;
}

.order-info-item {
    display: flex;
    flex-direction: column;
}

.order-info-item .label {
    font-weight: bold;
    margin-bottom: 5px;
    color: var(--text-light-color);
}

.order-info-item .value {
    font-size: 16px;
}

.order-note {
    margin-top: 20px;
    padding: 15px;
    background-color: var(--background-color);
    border-radius: 4px;
}

.order-note h4 {
    margin-bottom: 10px;
    color: var(--text-color);
}

.action-forms {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.action-form {
    flex: 1;
    min-width: 250px;
}
</style>

<?php
require_once 'includes/footer.php';
?>