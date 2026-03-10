<?php
require_once 'includes/header.php';

// Ambil statistik
$total_orders = countOrders($conn);

// Jumlah pesanan hari ini
$today = date('Y-m-d');
$sql = "SELECT COUNT(*) as total FROM pesanan WHERE DATE(tanggal) = '$today'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$orders_today = $row['total'];

// Jumlah menu
$sql = "SELECT COUNT(*) as total FROM menu";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_menu = $row['total'];

// Jumlah kategori
$sql = "SELECT COUNT(*) as total FROM kategori";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_kategori = $row['total'];

// Jumlah pengguna
$sql = "SELECT COUNT(*) as total FROM users";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_users = $row['total'];

// Pesanan terbaru
$latest_orders = getAllOrders($conn, 5);
?>

<div class="admin-header">
    <h2>Dashboard</h2>
    <p>Selamat datang di panel admin Kantin Kampus.</p>
</div>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-card-header">Total Pesanan</div>
        <div class="stat-card-value"><?php echo $total_orders; ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">Pesanan Hari Ini</div>
        <div class="stat-card-value"><?php echo $orders_today; ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">Total Menu</div>
        <div class="stat-card-value"><?php echo $total_menu; ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">Total Kategori</div>
        <div class="stat-card-value"><?php echo $total_kategori; ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">Total Pengguna</div>
        <div class="stat-card-value"><?php echo $total_users; ?></div>
    </div>
</div>

<div class="dashboard-section">
    <h3>Pesanan Terbaru</h3>

    <?php if (count($latest_orders) > 0): ?>
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($latest_orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo $order['nama_lengkap']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['tanggal'])); ?></td>
                            <td>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="order-status <?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="payment-status <?php echo $order['status_pembayaran']; ?>">
                                    <?php echo $order['status_pembayaran'] == 'sudah_dibayar' ? 'Sudah Dibayar' : 'Belum Dibayar'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="view_order.php?id=<?php echo $order['id']; ?>" class="action-btn view-btn">Lihat</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="view-all">
            <a href="orders.php" class="btn">Lihat Semua Pesanan</a>
        </div>
    <?php else: ?>
        <p>Belum ada pesanan.</p>
    <?php endif; ?>
</div>

<style>
    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background-color: var(--white-color);
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .stat-card-header {
        font-size: 16px;
        color: var(--text-light-color);
        margin-bottom: 10px;
    }

    .stat-card-value {
        font-size: 28px;
        font-weight: bold;
        color: var(--primary-color);
    }

    .dashboard-section {
        margin-bottom: 30px;
    }

    .dashboard-section h3 {
        margin-bottom: 20px;
        color: var(--text-color);
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
    }

    .payment-status {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 14px;
    }

    .payment-status.sudah_dibayar {
        background-color: var(--success-bg);
        color: var(--success-text);
    }

    .payment-status.belum_dibayar {
        background-color: var(--warning-bg);
        color: var(--warning-text);
    }

    .view-all {
        text-align: center;
        margin-top: 20px;
    }
</style>

<?php
require_once 'includes/footer.php';
?>