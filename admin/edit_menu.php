<?php
require_once 'includes/header.php';

// Ambil ID menu
$menu_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Validasi menu
if ($menu_id <= 0) {
    showMessage('ID menu tidak valid.', 'error');
    redirect('menu.php');
}

// Ambil data menu
$menu = getMenuItem($conn, $menu_id);
if (!$menu) {
    showMessage('Menu tidak ditemukan.', 'error');
    redirect('menu.php');
}

// Ambil kategori
$kategori = getKategori($conn);

// Proses edit menu
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = clean($conn, $_POST['nama']);
    $deskripsi = clean($conn, $_POST['deskripsi']);
    $harga = (float)$_POST['harga'];
    $kategori_id = (int)$_POST['kategori_id'];
    $tersedia = isset($_POST['tersedia']) ? 1 : 0;
    
    // Validasi input
    if (empty($nama) || empty($deskripsi) || $harga <= 0 || $kategori_id <= 0) {
        showMessage('Semua field harus diisi dengan benar.', 'error');
    } else {
        // Upload gambar jika ada
        $gambar = '';
        
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['gambar']['name'];
            $ext = pathinfo($filename, PATHINFO_EXTENSION);
            
            if (in_array(strtolower($ext), $allowed)) {
                $new_filename = uniqid() . '.' . $ext;
                $upload_dir = '../assets/img/menu/';
                
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $new_filename)) {
                    $gambar = $new_filename;
                    
                    // Hapus gambar lama jika bukan default
                    if ($menu['gambar'] != 'default.jpg') {
                        @unlink($upload_dir . $menu['gambar']);
                    }
                } else {
                    showMessage('Gagal mengupload gambar.', 'error');
                }
            } else {
                showMessage('Format file tidak didukung. Gunakan JPG, JPEG, PNG, atau GIF.', 'error');
            }
        }
        
        // Update menu
        if (updateMenu($conn, $menu_id, $nama, $deskripsi, $harga, $kategori_id, $gambar, $tersedia)) {
            showMessage('Menu berhasil diperbarui.', 'success');
            redirect('menu.php');
        } else {
            showMessage('Terjadi kesalahan saat memperbarui menu.', 'error');
        }
    }
}
?>

<div class="admin-header">
    <h2>Edit Menu</h2>
    <div class="admin-header-actions">
        <a href="menu.php" class="btn btn-secondary">Kembali ke Daftar Menu</a>
    </div>
</div>

<div class="form-container admin-form">
    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nama">Nama Menu</label>
            <input type="text" name="nama" id="nama" class="form-control" value="<?php echo $menu['nama']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required><?php echo $menu['deskripsi']; ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="number" name="harga" id="harga" class="form-control" min="0" step="1000" value="<?php echo $menu['harga']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="kategori_id">Kategori</label>
            <select name="kategori_id" id="kategori_id" class="form-control" required>
                <option value="">Pilih Kategori</option>
                <?php foreach ($kategori as $kat): ?>
                    <option value="<?php echo $kat['id']; ?>" <?php echo $menu['kategori_id'] == $kat['id'] ? 'selected' : ''; ?>>
                        <?php echo $kat['nama']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Gambar Saat Ini</label>
            <div class="current-image">
                <img src="../assets/img/menu/<?php echo $menu['gambar']; ?>" alt="<?php echo $menu['nama']; ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="gambar">Ganti Gambar (Opsional)</label>
            <input type="file" name="gambar" id="gambar" class="form-control">
            <small>Format yang didukung: JPG, JPEG, PNG, GIF. Ukuran maksimal: 2MB.</small>
        </div>
        
        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="tersedia" <?php echo $menu['tersedia'] ? 'checked' : ''; ?>>
                <span>Tersedia</span>
            </label>
        </div>
        
        <button type="submit" class="btn">Simpan Perubahan</button>
    </form>
</div>

<style>
.admin-form {
    max-width: 800px;
    margin: 0 auto;
}

.checkbox-label {
    display: flex;
    align-items: center;
    cursor: pointer;
}

.checkbox-label input {
    margin-right: 10px;
}

.current-image {
    margin-top: 10px;
}

.current-image img {
    max-width: 200px;
    max-height: 200px;
    border-radius: 4px;
    border: 1px solid var(--border-color);
}
</style>

<?php
require_once 'includes/footer.php';
?>