<?php
require __DIR__ . '/config/app.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/csrf.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status_akun = 'aktif'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>(int)$user['id'], 'nama'=>$user['nama'], 'email'=>$user['email'], 'role'=>$user['role']];
        $dest = ['administrator'=>'admin/dashboard.php','petugas'=>'petugas/dashboard.php','masyarakat'=>'masyarakat/dashboard.php'][$user['role']] ?? 'index.php';
        redirect('/PesisirCare/' . $dest);
    }
    $error = 'Email atau password salah.';
}
$pageTitle='Masuk';
require __DIR__ . '/includes/header.php';
?>
<main class="auth-page">
  <form class="auth-card" method="post">
    <a class="brand" href="<?= BASE_URL ?>/index.php"><img class="brand-logo" src="<?= BASE_URL ?>/assets/images/pesisircare-icon.png" alt=""><strong>PesisirCare</strong></a>
    <h1>Masuk ke akun Anda</h1>
    <p class="subtitle">Kelola laporan dan pantau penanganan pesisir.</p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if (isset($_GET['registered']) && $_GET['registered'] === '1'): ?>
      <div class="auth-toast" role="status" id="registration-success">Registrasi berhasil. Silakan masuk.<button type="button" aria-label="Tutup notifikasi">×</button></div>
    <?php endif; ?>
    <?php if (isset($_GET['registered_petugas']) && $_GET['registered_petugas'] === '1'): ?>
      <div class="auth-toast" role="status" id="registration-success">Registrasi petugas berhasil. Silakan login.<button type="button" aria-label="Tutup notifikasi">×</button></div>
    <?php endif; ?>
    <?= csrf_field() ?>
    <label>Email<input type="email" name="email" required></label>
    <label>Password<div class="password-wrap"><input id="login-password" type="password" name="password" required><button class="password-toggle" type="button" data-target="login-password" aria-label="Tampilkan password" aria-pressed="false"><svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6a15 15 0 0 1-2.1 2.8M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 6 9.5 6c1 0 2-.2 2.8-.5M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg></button></div></label>
    <button class="btn btn-primary btn-block" type="submit">Masuk</button>
    <p class="auth-switch">Belum punya akun? <a href="<?= BASE_URL ?>/register.php">Daftar masyarakat</a> · <a href="<?= BASE_URL ?>/petugas-register.php">Daftar petugas</a></p>
  </form>
</main>
</body></html>
