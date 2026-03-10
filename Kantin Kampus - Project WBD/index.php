<?php
require_once 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <h2>Selamat Datang di Kantin Kampus</h2>
        <p>Pesan makanan favorit Anda dengan mudah dan cepat. Nikmati berbagai pilihan menu lezat dari kantin kampus kami.</p>
        <a href="menu.php" class="btn">Lihat Menu</a>
    </div>
</section>

<section class="menu-section">
    <div class="container">
        <h2>Menu Favorit</h2>
        <div class="menu-grid">
            <?php
            // Ambil 4 menu teratas berdasarkan popularitas
            $popular_menu = getPopularMenu($conn, 4);

            if (count($popular_menu) > 0) {
                foreach ($popular_menu as $row) {
            ?>
                    <div class="menu-item">
                        <img src="assets/img/menu/<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama']; ?>">
                        <div class="menu-item-content">
                            <h3><?php echo $row['nama']; ?></h3>
                            <p><?php echo $row['deskripsi']; ?></p>
                            <div class="price">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></div>
                            <form action="add_to_cart.php" method="post">
                                <input type="hidden" name="menu_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn">Tambah ke Keranjang</button>
                            </form>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo '<p>Tidak ada menu yang tersedia.</p>';
            } ?>
        </div>
        <div style="text-align: center; margin-top: 30px;">
            <a href="menu.php" class="btn">Lihat Semua Menu</a>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2>Mengapa Memilih Kami?</h2>
        <div class="features-grid">
            <div class="feature">
                <h3>Cepat & Mudah</h3>
                <p>Pesan makanan dengan cepat dan mudah melalui platform online kami.</p>
            </div>
            <div class="feature">
                <h3>Menu Beragam</h3>
                <p>Nikmati berbagai pilihan menu lezat yang tersedia di kantin kampus.</p>
            </div>
            <div class="feature">
                <h3>Pembayaran Aman</h3>
                <p>Proses pembayaran yang aman dan terpercaya.</p>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>