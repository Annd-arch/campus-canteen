<?php
require_once 'includes/header.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Filter
$status = isset($_GET['status']) ? clean($conn, $_GET['status']) : '';
$search = isset($_GET['search']) ? clean($conn, $_GET['search']) : '';

// Query dasar
$query = "SELECT p.*, u.username, u.nama_lengkap 
          FROM pesanan p 
          JOIN users u ON p.user_id = u.id";

// Tambahkan filter
$where = [];
if (!empty($status)) {
    $where[] = "p.status = '$status'";
}
if (!empty($search)) {
    $where[] = "(p.id LIKE '%$search%' OR u.nama_lengkap LIKE '%$search%' OR u.username LIKE '%$search%')";
}

if (!empty($where)) {
    $query .= " WHERE " . implode(' AND ', $where);
}

// Tambahkan ordering
$query .= " ORDER BY p.tanggal DESC";

// Query untuk total
$total_query = str_replace("p.*, u.username, u.nama_lengkap", "COUNT(*) as total", $query);
$result = mysqli_query($conn, $total_query);
$row = mysqli_fetch_assoc($result);
$total_records = $row['total'];
$total_pages = ceil($total_records / $per_page);

// Query dengan limit
$query .= " LIMIT $offset, $per_page";
$result = mysqli_query($conn, $query);
$orders = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
}
?>

<div class="admin-header">
    <h2>Manajemen Pesanan</h2>
    <p>Kelola semua pesanan dari pelanggan.</p>
</div>

<div class="filter-container">
    <form action="" method="get" class="filter-form">
        <div class="filter-group">
            <label for="status">Status:</label>
            <select name="status" id="status" class="form-control">
                <option value="">Semua</option>
                <option value="menunggu" <?php echo $status == 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                <option value="diproses" <?php echo $status == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                <option value="selesai" <?php echo $status == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                <option value="dibatalkan" <?php echo $status == 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
            </select>
        </div>
        <div class="filter-group">
            <label for="search">Cari:</label>
            <input type="text" name="search" id="search" class="form-control" value="<?php echo $search; ?>" placeholder="ID atau nama pelanggan">
        </div>
        <div class="filter-group">
            <button type="submit" class="btn">Filter</button>
            <a href="orders.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</div>

<?php if (count($orders) > 0): ?>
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
                    <th>Metode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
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
                        <td><?php echo ucfirst($order['metode_pembayaran']); ?></td>
                        <td>
                            <a href="view_order.php?id=<?php echo $order['id']; ?>" class="action-btn view-btn">Lihat</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&status=<?php echo $status; ?>&search=<?php echo $search; ?>" class="pagination-link">&laquo; Prev</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&status=<?php echo $status; ?>&search=<?php echo $search; ?>" class="pagination-link <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>&status=<?php echo $status; ?>&search=<?php echo $search; ?>" class="pagination-link">Next &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php else: ?>
    <p>Tidak ada pesanan yang ditemukan.</p>
<?php endif; ?>

<style>
.filter-container {
    margin-bottom: 20px;
    background-color: var(--background-color);
    padding: 15px;
    border-radius: 4px;
}

.filter-form {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: flex-end;
}

.filter-group {
    flex: 1;
    min-width: 200px;
}

.filter-group label {
    display: block;
    margin-bottom: 5px;
}

.pagination {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}

.pagination-link {
    display: inline-block;
    padding: 5px 10px;
    margin: 0 5px;
    border: 1px solid var(--border-color);
    border-radius: 4px;
    text-decoration: none;
    color: var(--text-color);
}

.pagination-link:hover {
    background-color: var(--background-color);
}

.pagination-link.active {
    background-color: var(--primary-color);
    color: var(--white-color);
    border-color: var(--primary-color);
}
</style>

<?php
require_once 'includes/footer.php';
?>