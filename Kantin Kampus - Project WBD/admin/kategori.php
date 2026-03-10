<?php
require_once 'includes/header.php';

// Proses tambah kategori
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_kategori'])) {
    $nama = clean($conn, $_POST['nama']);
    $deskripsi = clean($conn, $_POST['deskripsi']);
    
    // Validasi input
    if (empty($nama)) {
        showMessage('Nama kategori harus diisi.', 'error');
    } else {
        // Tambahkan kategori
        if (addKategori($conn, $nama, $deskripsi)) {
            showMessage('Kategori berhasil ditambahkan.', 'success');
            redirect('kategori.php');
        } else {
            showMessage('Terjadi kesalahan saat menambahkan kategori.', 'error');
        }
    }
}

// Proses edit kategori
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_kategori'])) {
    $id = (int)$_POST['id'];
    $nama = clean($conn, $_POST['nama']);
    $deskripsi = clean($conn, $_POST['deskripsi']);
    
    // Validasi input
    if (empty($nama)) {
        showMessage('Nama kategori harus diisi.', 'error');
    } else {
        // Update kategori
        if (updateKategori($conn, $id, $nama, $deskripsi)) {
            showMessage('Kategori berhasil diperbarui.', 'success');
            redirect('kategori.php');
        } else {
            showMessage('Terjadi kesalahan saat memperbarui kategori.', 'error');
        }
    }
}

// Proses hapus kategori
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Hapus kategori
    if (deleteKategori($conn, $id)) {
        showMessage('Kategori berhasil dihapus.', 'success');
    } else {
        showMessage('Kategori tidak dapat dihapus karena digunakan dalam menu.', 'error');
    }
    
    redirect('kategori.php');
}

// Ambil kategori untuk edit
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_kategori = null;
if ($edit_id > 0) {
    $sql = "SELECT * FROM kategori WHERE id = $edit_id";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $edit_kategori = mysqli_fetch_assoc($result);
    }
}

// Ambil semua kategori
$kategori = getKategori($conn);
?>

<div class="admin-header">
    <h2>Manajemen Kategori</h2>
</div>

<div class="kategori-container">
    <div class="kategori-form">
        <div class="form-container">
            <h3><?php echo $edit_kategori ? 'Edit Kategori' : 'Tambah Kategori Baru'; ?></h3>
            <form action="" method="post">
                <?php if ($edit_kategori): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_kategori['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="nama">Nama Kategori</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="<?php echo $edit_kategori ? $edit_kategori['nama'] : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="deskripsi">Deskripsi (Opsional)</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"><?php echo $edit_kategori ? $edit_kategori['deskripsi'] : ''; ?></textarea>
                </div>
                
                <button type="submit" name="<?php echo $edit_kategori ? 'edit_kategori' : 'add_kategori'; ?>" class="btn">
                    <?php echo $edit_kategori ? 'Simpan Perubahan' : 'Tambah Kategori'; ?>
                </button>
                
                <?php if ($edit_kategori): ?>
                    <a href="kategori.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <div class="kategori-list">
        <h3>Daftar Kategori</h3>
        
        <?php if (count($kategori) > 0): ?>
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kategori as $kat): ?>
                            <tr>
                                <td><?php echo $kat['id']; ?></td>
                                <td><?php echo $kat['nama']; ?></td>
                                <td><?php echo $kat['deskripsi'] ? $kat['deskripsi'] : '-'; ?></td>
                                <td>
                                    <a href="kategori.php?edit=<?php echo $kat['id']; ?>" class="action-btn edit-btn">Edit</a>
                                    <a href="kategori.php?action=delete&id=<?php echo $kat['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>Belum ada kategori.</p>
        <?php endif; ?>
    </div>
</div>

<style>
.kategori-container {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 30px;
}

.kategori-form, .kategori-list {
    background-color: var(--white-color);
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    padding: 20px;
}

.kategori-form h3, .kategori-list h3 {
    color: var(--primary-color);
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

@media (max-width: 768px) {
    .kategori-container {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
require_once 'includes/footer.php';
?>