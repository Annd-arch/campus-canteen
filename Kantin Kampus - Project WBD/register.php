<?php
require_once 'includes/header.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    redirect('index.php');
}

// Redirect jika login sebagai admin
if (isAdminLoggedIn()) {
    showMessage('Admin tidak dapat mengakses halaman pendaftaran.', 'error');
    redirect('index.php');
}

// Proses registrasi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $nama_lengkap = clean($conn, $_POST['nama_lengkap']);
    $email = clean($conn, $_POST['email']);

    // Validasi input
    if (empty($username) || empty($password) || empty($confirm_password) || empty($nama_lengkap) || empty($email)) {
        $errorMessage = ['message' => 'Semua field harus diisi.', 'type' => 'error'];
    } elseif ($password != $confirm_password) {
        $errorMessage = ['message' => 'Konfirmasi password tidak sesuai.', 'type' => 'error'];
    } elseif (strlen($password) < 6) {
        $errorMessage = ['message' => 'Password minimal 6 karakter.', 'type' => 'error'];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = ['message' => 'Format email tidak valid.', 'type' => 'error'];
    } else {
        // Cek apakah username sudah digunakan
        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $errorMessage = ['message' => 'Username sudah digunakan.', 'type' => 'error'];
        } else {
            // Cek apakah email sudah digunakan
            $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                $errorMessage = ['message' => 'Email sudah digunakan.', 'type' => 'error'];
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert user baru
                $sql = "INSERT INTO users (username, password, nama_lengkap, email) VALUES ('$username', '$hashed_password', '$nama_lengkap', '$email')";

                if (mysqli_query($conn, $sql)) {
                    showMessage('Registrasi berhasil. Silakan login.', 'success');
                    redirect('login.php');
                } else {
                    $errorMessage = ['message' => 'Terjadi kesalahan saat mendaftar.', 'type' => 'error'];
                }
            }
        }
    }
}
?>

<div class="form-container">
    <h2>Daftar</h2>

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

        <div class="form-group">
            <label for="confirm_password">Konfirmasi Password</label>
            <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <button type="submit" class="form-btn">Daftar</button>
    </form>

    <div class="form-footer">
        <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>