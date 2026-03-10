<?php
require_once 'includes/header.php';

// Redirect jika tidak login
if (!isLoggedIn()) {
    showMessage('Silakan login terlebih dahulu.', 'error');
    redirect('login.php?redirect=profile.php');
}

if (isAdminLoggedIn()) {
    showMessage('Anda adalah admin, tidak bisa mengakses halaman user!', 'error');
    redirect('./index.php');
}

// Ambil data user
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = clean($conn, $_POST['nama_lengkap']);
    $email = clean($conn, $_POST['email']);
    $no_telp = clean($conn, $_POST['no_telp']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi input
    if (empty($nama_lengkap) || empty($email)) {
        showMessage('Nama lengkap dan email harus diisi.', 'error');
    } else {
        // Cek apakah email sudah digunakan oleh user lain
        $sql = "SELECT * FROM users WHERE email = '$email' AND id != $user_id";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            showMessage('Email sudah digunakan oleh pengguna lain.', 'error');
        } else {
            // Update data user
            $sql = "UPDATE users SET nama_lengkap = '$nama_lengkap', email = '$email', no_telp = '$no_telp' WHERE id = $user_id";

            if (mysqli_query($conn, $sql)) {
                // Update session
                $_SESSION['nama_lengkap'] = $nama_lengkap;

                // Jika ingin mengubah password
                if (!empty($current_password)) {
                    // Verifikasi password lama
                    if (password_verify($current_password, $user['password'])) {
                        if (empty($new_password) || empty($confirm_password)) {
                            showMessage('Password baru dan konfirmasi password harus diisi.', 'error');
                        } elseif ($new_password != $confirm_password) {
                            showMessage('Password baru tidak cocok.', 'error');
                        } elseif (strlen($new_password) < 6) {
                            showMessage('Password minimal 6 karakter.', 'error');
                        } else {
                            // Hash password baru
                            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                            // Update password
                            $sql = "UPDATE users SET password = '$hashed_password' WHERE id = $user_id";

                            if (mysqli_query($conn, $sql)) {
                                showMessage('Profil dan password berhasil diperbarui.', 'success');
                                redirect('profile.php');
                            } else {
                                showMessage('Terjadi kesalahan saat memperbarui password: ' . mysqli_error($conn), 'error');
                            }
                        }
                    } else {
                        showMessage('Password lama salah.', 'error');
                    }
                } else {
                    showMessage('Profil berhasil diperbarui.', 'success');
                    redirect('profile.php');
                }
            } else {
                showMessage('Terjadi kesalahan: ' . mysqli_error($conn), 'error');
            }
        }
    }
}
?>

<div class="container">
    <div class="profile-container">
        <div class="profile-sidebar">
            <div class="profile-header">
                <h3>Akun Saya</h3>
            </div>
            <div class="profile-menu">
                <ul>
                    <li class="active"><a href="profile.php">Profil</a></li>
                    <li><a href="orders.php">Pesanan Saya</a></li>
                    <li><a href="logout.php">Keluar</a></li>
                </ul>
            </div>
        </div>

        <div class="profile-content">
            <div class="profile-header">
                <h2>Profil Saya</h2>
                <p>Kelola informasi profil Anda.</p>
            </div>

            <form action="" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" class="form-control" value="<?php echo $user['username']; ?>" disabled>
                    <small>Username tidak dapat diubah.</small>
                </div>

                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" value="<?php echo $user['nama_lengkap']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?php echo $user['email']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="no_telp">Nomor Telepon (Opsional)</label>
                    <input type="text" name="no_telp" id="no_telp" class="form-control" value="<?php echo $user['no_telp']; ?>">
                </div>

                <div class="password-section">
                    <h3>Ubah Password</h3>
                    <p>Biarkan kosong jika tidak ingin mengubah password.</p>

                    <div class="form-group">
                        <label for="current_password">Password Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="new_password">Password Baru</label>
                        <input type="password" name="new_password" id="new_password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>

<style>
    .profile-menu ul {
        list-style: none;
        padding: 0;
    }

    .profile-menu ul li {
        margin-bottom: 10px;
    }

    .profile-menu ul li a {
        display: block;
        padding: 10px;
        color: #333;
        text-decoration: none;
        border-radius: 4px;
        transition: all 0.3s;
    }

    .profile-menu ul li a:hover,
    .profile-menu ul li.active a {
        background-color: #FFC72C;
        color: #333;
    }

    .password-section {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .password-section h3 {
        color: #D13639;
        margin-bottom: 10px;
    }

    .password-section p {
        color: #666;
        margin-bottom: 15px;
    }
</style>

<?php
require_once 'includes/footer.php';
?>