<?php
require_once 'includes/header.php';

// Ambil kategori
$kategori = getKategori($conn);

// Filter berdasarkan kategori
$kategori_id = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
?>

<section class="menu-section">
    <div class="container">
        <h2>Menu Kami</h2>

        <div class="menu-categories">
            <a href="menu.php" class="category-btn <?php echo $kategori_id == 0 ? 'active' : ''; ?>">Semua</a>
            <?php foreach ($kategori as $kat): ?>
                <a href="menu.php?kategori=<?php echo $kat['id']; ?>" class="category-btn <?php echo $kategori_id == $kat['id'] ? 'active' : ''; ?>">
                    <?php echo $kat['nama']; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="menu-grid">
            <?php
            // Ambil menu berdasarkan kategori
            if ($kategori_id > 0) {
                $menu = getMenu($conn, $kategori_id);
            } else {
                $menu = getMenu($conn);
            }

            if (count($menu) > 0) {
                foreach ($menu as $item) {
            ?>
                    <div class="menu-item">
                        <img src="assets/img/menu/<?php echo $item['gambar']; ?>" alt="<?php echo $item['nama']; ?>">
                        <div class="menu-item-content">
                            <h3><?php echo $item['nama']; ?></h3>
                            <p><?php echo $item['deskripsi']; ?></p>
                            <div class="price">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></div>
                            <form action="add_to_cart.php" method="post">
                                <input type="hidden" name="menu_id" value="<?php echo $item['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn">Tambah ke Keranjang</button>
                            </form>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo '<p>Tidak ada menu yang tersedia.</p>';
            }
            ?>
        </div>
    </div>
</section>

<style>
    .category-btn {
        display: inline-block;
        background-color: #f8f8f8;
        border: 1px solid #ddd;
        padding: 8px 15px;
        margin: 0 5px 10px;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        color: #333;
    }

    .category-btn:hover,
    .category-btn.active {
        background-color: #FFC72C;
        border-color: #FFC72C;
        color: #333;
    }
</style>

<?php
require_once 'includes/footer.php';
?>