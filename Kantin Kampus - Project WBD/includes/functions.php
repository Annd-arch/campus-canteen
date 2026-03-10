<?php
// Fungsi untuk mengecek apakah user sudah login
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

// Fungsi untuk mengecek apakah admin sudah login
function isAdminLoggedIn()
{
    return isset($_SESSION['admin_id']);
}

// Fungsi untuk redirect
function redirect($url)
{
    header("Location: $url");
    exit();
}

// Fungsi untuk menampilkan pesan
function showMessage($message, $type = 'info')
{
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

// Fungsi untuk mendapatkan pesan
function getMessage()
{
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'];
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

// Fungsi untuk mendapatkan data menu
function getMenu($conn, $kategori_id = null)
{
    $sql = "SELECT m.*, k.nama as kategori_nama FROM menu m 
            JOIN kategori k ON m.kategori_id = k.id";

    if ($kategori_id) {
        $sql .= " WHERE m.kategori_id = " . (int)$kategori_id . " AND m.tersedia = 1";
    } else {
        $sql .= " WHERE m.tersedia = 1";
    }

    $sql .= " ORDER BY m.kategori_id, m.nama";

    $result = mysqli_query($conn, $sql);
    $menu = [];

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $menu[] = $row;
        }
    }

    return $menu;
}

function getPopularMenu($conn, $limit = 3)
{
    $sql = "SELECT m.*, k.nama as kategori_nama, SUM(dp.jumlah) AS total_terjual
            FROM menu m
            JOIN kategori k ON m.kategori_id = k.id
            LEFT JOIN detail_pesanan dp ON m.id = dp.menu_id
            LEFT JOIN pesanan p ON dp.pesanan_id = p.id
            WHERE m.tersedia = 1 AND p.status = 'selesai'
            GROUP BY m.id
            ORDER BY total_terjual DESC
            LIMIT $limit";

    $result = mysqli_query($conn, $sql);

    $menu = [];
    $existing_ids = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $menu[] = $row;
        $existing_ids[] = $row['id'];
    }

    // Kalau kurang dari $limit, tambahkan dari random menu yang tidak duplikat
    if (count($menu) < $limit) {
        $needed = $limit - count($menu);
        $random_menu = getRandomMenu($conn, $needed, $existing_ids);
        $menu = array_merge($menu, $random_menu);
    }

    return $menu;
}

function getRandomMenu($conn, $limit = 1, $exclude_ids = [])
{
    $exclude_clause = '';
    if (!empty($exclude_ids)) {
        $escaped_ids = array_map('intval', $exclude_ids);
        $exclude_clause = 'AND m.id NOT IN (' . implode(',', $escaped_ids) . ')';
    }

    $sql = "SELECT m.*, k.nama as kategori_nama
            FROM menu m
            JOIN kategori k ON m.kategori_id = k.id
            WHERE m.tersedia = 1 $exclude_clause
            ORDER BY RAND()
            LIMIT $limit";

    $result = mysqli_query($conn, $sql);

    $menu = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $menu[] = $row;
    }

    return $menu;
}

// Fungsi untuk mendapatkan kategori
function getKategori($conn)
{
    $sql = "SELECT * FROM kategori ORDER BY nama";
    $result = mysqli_query($conn, $sql);
    $kategori = [];

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $kategori[] = $row;
        }
    }

    return $kategori;
}

// Fungsi untuk mendapatkan item menu berdasarkan ID
function getMenuItem($conn, $id)
{
    $sql = "SELECT * FROM menu WHERE id = " . (int)$id;
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }

    return null;
}

// Fungsi untuk menambahkan item ke keranjang
function addToCart($item_id, $quantity = 1, $note = '')
{
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Cek apakah item sudah ada di keranjang
    $found = false;
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $item_id) {
            $_SESSION['cart'][$key]['quantity'] += $quantity;
            $_SESSION['cart'][$key]['note'] = $note;
            $found = true;
            break;
        }
    }

    // Jika item belum ada di keranjang
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $item_id,
            'quantity' => $quantity,
            'note' => $note
        ];
    }
}

// Fungsi untuk menghapus item dari keranjang
function removeFromCart($index)
{
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
    }
}

// Fungsi untuk mengupdate keranjang
function updateCart($index, $quantity, $note = '')
{
    if (isset($_SESSION['cart'][$index])) {
        $_SESSION['cart'][$index]['quantity'] = $quantity;
        $_SESSION['cart'][$index]['note'] = $note;
    }
}

// Fungsi untuk mendapatkan total keranjang
function getCartTotal($conn)
{
    $total = 0;

    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
        foreach ($_SESSION['cart'] as $item) {
            $menu_item = getMenuItem($conn, $item['id']);
            if ($menu_item) {
                $total += $menu_item['harga'] * $item['quantity'];
            }
        }
    }

    return $total;
}

// Fungsi untuk mendapatkan jumlah item di keranjang
function getCartCount()
{
    $count = 0;

    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
        foreach ($_SESSION['cart'] as $item) {
            $count += $item['quantity'];
        }
    }

    return $count;
}

// Fungsi untuk membuat pesanan dengan metode pembayaran
function createOrderWithPayment($conn, $user_id, $total, $metode_pembayaran = 'cash', $note = '')
{
    $user_id = (int)$user_id;
    $total = (float)$total;
    $metode_pembayaran = clean($conn, $metode_pembayaran);
    $note = clean($conn, $note);

    // Set status pembayaran
    $status_pembayaran = ($metode_pembayaran == 'cash') ? 'sudah_dibayar' : 'belum_dibayar';

    $sql = "INSERT INTO pesanan (user_id, total, metode_pembayaran, status_pembayaran, catatan) 
            VALUES ($user_id, $total, '$metode_pembayaran', '$status_pembayaran', '$note')";

    if (mysqli_query($conn, $sql)) {
        return mysqli_insert_id($conn);
    }

    return false;
}

// Fungsi untuk membuat pesanan (backward compatibility)
function createOrder($conn, $user_id, $total, $note = '')
{
    return createOrderWithPayment($conn, $user_id, $total, 'cash', $note);
}

// Fungsi untuk menambahkan detail pesanan
function addOrderDetail($conn, $order_id, $menu_id, $quantity, $price, $note = '')
{
    $order_id = (int)$order_id;
    $menu_id = (int)$menu_id;
    $quantity = (int)$quantity;
    $price = (float)$price;
    $note = clean($conn, $note);

    $sql = "INSERT INTO detail_pesanan (pesanan_id, menu_id, jumlah, harga, catatan) 
            VALUES ($order_id, $menu_id, $quantity, $price, '$note')";

    return mysqli_query($conn, $sql);
}

// Fungsi untuk mendapatkan pesanan berdasarkan ID
function getOrder($conn, $order_id)
{
    $sql = "SELECT p.*, u.username, u.nama_lengkap 
            FROM pesanan p 
            JOIN users u ON p.user_id = u.id 
            WHERE p.id = " . (int)$order_id;

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }

    return null;
}

// Fungsi untuk mendapatkan detail pesanan
function getOrderDetails($conn, $order_id)
{
    $sql = "SELECT d.*, m.nama, m.gambar 
            FROM detail_pesanan d 
            JOIN menu m ON d.menu_id = m.id 
            WHERE d.pesanan_id = " . (int)$order_id;

    $result = mysqli_query($conn, $sql);
    $details = [];

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $details[] = $row;
        }
    }

    return $details;
}

// Fungsi untuk mendapatkan pesanan pengguna
function getUserOrders($conn, $user_id)
{
    $sql = "SELECT * FROM pesanan WHERE user_id = " . (int)$user_id . " ORDER BY tanggal DESC";
    $result = mysqli_query($conn, $sql);
    $orders = [];

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $orders[] = $row;
        }
    }

    return $orders;
}

// Fungsi untuk mengupdate status pesanan
function updateOrderStatus($conn, $order_id, $status)
{
    $order_id = (int)$order_id;
    $status = clean($conn, $status);

    $sql = "UPDATE pesanan SET status = '$status' WHERE id = $order_id";

    return mysqli_query($conn, $sql);
}

// Fungsi untuk mendapatkan semua pesanan (untuk admin)
function getAllOrders($conn, $limit = 0, $offset = 0)
{
    $sql = "SELECT p.*, u.username, u.nama_lengkap 
            FROM pesanan p 
            JOIN users u ON p.user_id = u.id 
            ORDER BY p.tanggal DESC";

    if ($limit > 0) {
        $offset = (int)$offset;
        $limit = (int)$limit;
        $sql .= " LIMIT $offset, $limit";
    }

    $result = mysqli_query($conn, $sql);
    $orders = [];

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $orders[] = $row;
        }
    }

    return $orders;
}

// Fungsi untuk menghitung jumlah pesanan
function countOrders($conn)
{
    $sql = "SELECT COUNT(*) as total FROM pesanan";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    return $row['total'];
}

// Fungsi untuk menambahkan menu baru
function addMenu($conn, $nama, $deskripsi, $harga, $kategori_id, $gambar, $tersedia = 1)
{
    $nama = clean($conn, $nama);
    $deskripsi = clean($conn, $deskripsi);
    $harga = (float)$harga;
    $kategori_id = (int)$kategori_id;
    $gambar = clean($conn, $gambar);
    $tersedia = (int)$tersedia;

    $sql = "INSERT INTO menu (nama, deskripsi, harga, kategori_id, gambar, tersedia) 
            VALUES ('$nama', '$deskripsi', $harga, $kategori_id, '$gambar', $tersedia)";

    return mysqli_query($conn, $sql);
}

// Fungsi untuk mengupdate menu
function updateMenu($conn, $id, $nama, $deskripsi, $harga, $kategori_id, $gambar, $tersedia = 1)
{
    $id = (int)$id;
    $nama = clean($conn, $nama);
    $deskripsi = clean($conn, $deskripsi);
    $harga = (float)$harga;
    $kategori_id = (int)$kategori_id;
    $tersedia = (int)$tersedia;

    // Jika gambar tidak diubah
    if (empty($gambar)) {
        $sql = "UPDATE menu SET nama = '$nama', deskripsi = '$deskripsi', harga = $harga, 
                kategori_id = $kategori_id, tersedia = $tersedia WHERE id = $id";
    } else {
        $gambar = clean($conn, $gambar);
        $sql = "UPDATE menu SET nama = '$nama', deskripsi = '$deskripsi', harga = $harga, 
                kategori_id = $kategori_id, gambar = '$gambar', tersedia = $tersedia WHERE id = $id";
    }

    return mysqli_query($conn, $sql);
}

// Fungsi untuk menghapus menu
function deleteMenu($conn, $id)
{
    $id = (int)$id;

    // Cek apakah menu digunakan dalam pesanan
    $sql = "SELECT COUNT(*) as total FROM detail_pesanan WHERE menu_id = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row['total'] > 0) {
        // Jika digunakan, nonaktifkan
        $sql = "UPDATE menu SET tersedia = 0 WHERE id = $id";
        $deleted = false;
    } else {
        // Jika tidak digunakan, hapus
        $sql = "DELETE FROM menu WHERE id = $id";
        $deleted = true;
    }

    $success = mysqli_query($conn, $sql);

    return ['success' => $success, 'deleted' => $deleted];
}

// Fungsi untuk menambahkan kategori
function addKategori($conn, $nama, $deskripsi = '')
{
    $nama = clean($conn, $nama);
    $deskripsi = clean($conn, $deskripsi);

    $sql = "INSERT INTO kategori (nama, deskripsi) VALUES ('$nama', '$deskripsi')";

    return mysqli_query($conn, $sql);
}

// Fungsi untuk mengupdate kategori
function updateKategori($conn, $id, $nama, $deskripsi = '')
{
    $id = (int)$id;
    $nama = clean($conn, $nama);
    $deskripsi = clean($conn, $deskripsi);

    $sql = "UPDATE kategori SET nama = '$nama', deskripsi = '$deskripsi' WHERE id = $id";

    return mysqli_query($conn, $sql);
}

// Fungsi untuk menghapus kategori
function deleteKategori($conn, $id)
{
    $id = (int)$id;

    // Cek apakah kategori digunakan dalam menu
    $sql = "SELECT COUNT(*) as total FROM menu WHERE kategori_id = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row['total'] > 0) {
        return false; // Tidak bisa dihapus karena digunakan
    } else {
        $sql = "DELETE FROM kategori WHERE id = $id";
        return mysqli_query($conn, $sql);
    }
}

// Fungsi untuk login admin
function adminLogin($conn, $username, $password)
{
    $username = clean($conn, $username);

    $sql = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_nama'] = $admin['nama_lengkap'];
            $_SESSION['admin_level'] = $admin['level'];

            return true;
        }
    }

    return false;
}

// Fungsi untuk logout admin
function adminLogout()
{
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_username']);
    unset($_SESSION['admin_nama']);
    unset($_SESSION['admin_level']);
}

// Fungsi untuk mengecek apakah admin adalah super admin
function isSuperAdmin()
{
    return isset($_SESSION['admin_level']) && $_SESSION['admin_level'] == 'super_admin';
}
