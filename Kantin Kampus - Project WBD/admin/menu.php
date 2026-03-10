<?php
require_once 'includes/header.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Filter
$kategori_id = isset($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : 0;
$search = isset($_GET['search']) ? clean($conn, $_GET['search']) : '';

// Query dasar
$query = "SELECT m.*, k.nama as kategori_nama FROM menu m 
          JOIN kategori k ON m.kategori_id = k.id";

// Tambahkan filter
$where = [];
if ($kategori_id > 0) {
    $where[] = "m.kategori_id = $kategori_id";
}
if (!empty($search)) {
    $where[] = "(m.nama LIKE '%$search%' OR m.deskripsi LIKE '%$search%')";
}

if (!empty($where)) {
    $query .= " WHERE " . implode(' AND ', $where);
}

// Tambahkan ordering
$query .= " ORDER BY m.kategori_id, m.nama";

// Query untuk total
$total_query = str_replace("m.*, k.nama as kategori_nama", "COUNT(*) as total", $query);
$result = mysqli_query($conn, $total_query);
$row = mysqli_fetch_assoc($result);
$total_records = $row['total'];
$total_pages = ceil($total_records / $per_page);

// Query dengan limit
$query .= " LIMIT $offset, $per_page";
$result = mysqli_query($conn, $query);
$menu_items = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $menu_items[] = $row;
    }
}

// Ambil kategori untuk filter
$kategori = getKategori($conn);
?>

<div class="admin-header">
    <h2>Manajemen Menu</h2>
    <div class="admin-header-actions">
        <a href="add_menu.php" class="btn">Tambah Menu Baru</a>
    </div>
</div>

<div class="filter-container">
    <form action="" method="get" class="filter-form">
        <div class="filter-group">
            <label for="kategori_id">Kategori:</label>
            <select name="kategori_id" id="kategori_id" class="form-control">
                <option value="0">Semua Kategori</option>
                <?php foreach ($kategori as $kat): ?>
                    <option value="<?php echo $kat['id']; ?>" <?php echo $kategori_id == $kat['id'] ? 'selected' : ''; ?>>
                        <?php echo $kat['nama']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <label for="search">Cari:</label>
            <input type="text" name="search" id="search" class="form-control" value="<?php echo $search; ?>" placeholder="Nama atau deskripsi">
        </div>
        <div class="filter-group">
            <button type="submit" class="btn">Filter</button>
            <a href="menu.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</div>

<?php if (count($menu_items) > 0): ?>
    <div class="table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($menu_items as $item): ?>
                    <tr>
                        <td><?php echo $item['id']; ?></td>
                        <td>
                            <img src="../assets/img/menu/<?php echo $item['gambar']; ?>" alt="<?php echo $item['nama']; ?>" class="menu-thumbnail">
                        </td>
                        <td><?php echo $item['nama']; ?></td>
                        <td><?php echo $item['kategori_nama']; ?></td>
                        <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                        <td>
                            <?php if ($item['tersedia']): ?>
                                <span class="status-badge available">Tersedia</span>
                            <?php else: ?>
                                <span class="status-badge unavailable">Tidak Tersedia</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit_menu.php?id=<?php echo $item['id']; ?>" class="action-btn edit-btn">Edit</a>
                            <a href="delete_menu.php?id=<?php echo $item['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&kategori_id=<?php echo $kategori_id; ?>&search=<?php echo $search; ?>" class="pagination-link">&laquo; Prev</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&kategori_id=<?php echo $kategori_id; ?>&search=<?php echo $search; ?>" class="pagination-link <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>&kategori_id=<?php echo $kategori_id; ?>&search=<?php echo $search; ?>" class="pagination-link">Next &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php else: ?>
    <p>Tidak ada menu yang ditemukan.</p>
<?php endif; ?>

<style>
    .menu-thumbnail {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 4px;
    }

    .status-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 14px;
    }

    .status-badge.available {
        background-color: var(--success-bg);
        color: var(--success-text);
    }

    .status-badge.unavailable {
        background-color: var(--error-bg);
        color: var(--error-text);
    }

    .filter-group {
        margin-top: 10px;
    }
</style>

<?php
require_once 'includes/footer.php';
?>