<?php
require_once 'includes/header.php';

// Redirect jika sudah login sebagai user
if (isLoggedIn()) {
    redirect('index.php');
}

// Redirect jika sudah login sebagai admin
if (isAdminLoggedIn()) {
    redirect('admin/index.php');
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean($conn, $_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $errorMessage = ['message' => 'Semua field harus diisi.', 'type' => 'error'];
    } else {
        // Cek login admin dulu
        $sql_admin = "SELECT * FROM admin WHERE username = '$username'";
        $result_admin = mysqli_query($conn, $sql_admin);

        if (mysqli_num_rows($result_admin) == 1) {
            $admin = mysqli_fetch_assoc($result_admin);
            if (password_verify($password, $admin['password'])) {
                // Login admin berhasil
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_nama'] = $admin['nama_lengkap'];
                $_SESSION['admin_level'] = $admin['level'];

                showMessage('Login admin berhasil. Selamat datang, ' . $admin['nama_lengkap'] . '!', 'success');
                redirect('admin/index.php');
            } else {
                $errorMessage = ['message' => 'Password salah.', 'type' => 'error'];
            }
        } else {
            // Cek login user biasa
            $sql_user = "SELECT * FROM users WHERE username = '$username'";
            $result_user = mysqli_query($conn, $sql_user);

            if (mysqli_num_rows($result_user) == 1) {
                $user = mysqli_fetch_assoc($result_user);
                if (password_verify($password, $user['password'])) {
                    // Login user berhasil
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

                    showMessage('Login berhasil. Selamat datang, ' . $user['nama_lengkap'] . '!', 'success');

                    if (isset($_GET['redirect'])) {
                        redirect($_GET['redirect']);
                    } else {
                        redirect('index.php');
                    }
                } else {
                    $errorMessage = ['message' => 'Password salah.', 'type' => 'error'];
                }
            } else {
                $errorMessage = ['message' => 'Username tidak ditemukan.', 'type' => 'error'];
            }
        }
    }
}
?>

<div class="form-container">
    <h2>Login</h2>

    <?php if (!empty($errorMessage)): ?>
        <div class="message <?= $errorMessage['type']; ?>">
            <?= htmlspecialchars($errorMessage['message']); ?>
        </div>
    <?php endif; ?>

    <form action="" method="post">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <button type="submit" class="form-btn">Login</button>
    </form>

    <div class="form-footer">
        <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
    </div>
</div>

<style>
    .admin-info {
        margin-top: 10px;
        font-size: 14px;
        color: var(--text-light-color);
        font-style: italic;
    }
</style>

<?php require_once 'includes/footer.php'; ?>