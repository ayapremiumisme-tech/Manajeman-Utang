<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: /Manajeman-Utang/dashboard.php');
    exit;
}
require_once '../config/database.php';

$error = '';
$saved_username = $_COOKIE['remember_username'] ?? '';
$saved_password = $_COOKIE['remember_password'] ?? '';
$remember_checked = $saved_username ? 'checked' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            if ($remember) {
                setcookie('remember_username', $username, time() + 86400 * 30, '/');
                setcookie('remember_password', $password, time() + 86400 * 30, '/');
            } else {
                setcookie('remember_username', '', time() - 3600, '/');
                setcookie('remember_password', '', time() - 3600, '/');
            }

            header('Location: /Manajeman-Utang/dashboard.php');
            exit;
        } else {
            $error = 'Username/email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#0a0e1a">
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="manifest" href="/Manajeman-Utang/manifest.json">
    <title>Masuk - Manajemen Utang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/Manajeman-Utang/assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <h5 class="text-center mb-1 fw-bold">Selamat Datang</h5>
            <p class="text-center text-secondary small mb-4">Masuk untuk melanjutkan</p>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-1"></i> <?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success py-2 small alert-dismissible fade show">
                    <i class="bi bi-check-circle me-1"></i> Pendaftaran berhasil! Silakan masuk.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username atau Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="cth: user@email.com" value="<?= htmlspecialchars($saved_username) ?>" required autocomplete="username">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Masukkan password" value="<?= htmlspecialchars($saved_password) ?>" required autocomplete="current-password">
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="loginPassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="rememberCheck" <?= $remember_checked ?>>
                    <label class="form-check-label small" for="rememberCheck">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </button>
            </form>

            <p class="text-center mt-4 mb-0 small">
                Belum punya akun? <a href="register.php">Daftar</a>
            </p>
        </div>
    </div>
    <script src="/Manajeman-Utang/assets/js/script.js"></script>
</body>
</html>
