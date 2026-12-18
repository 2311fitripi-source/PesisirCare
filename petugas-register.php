<?php
require __DIR__.'/config/app.php';
require __DIR__.'/config/database.php';
require __DIR__.'/includes/functions.php';
require __DIR__.'/includes/csrf.php';

$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  $nama=trim($_POST['nama']??'');
  $email=strtolower(trim($_POST['email']??''));
  $telepon=trim($_POST['telepon']??'');
  $alamat=trim($_POST['alamat']??'');
  $password=(string)($_POST['password']??'');
  $confirmation=(string)($_POST['password_confirmation']??'');
  if(!$nama || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<6){
    $error='Nama, email valid, dan password minimal 6 karakter wajib diisi.';
  } elseif($password!==$confirmation){
    $error='Konfirmasi password tidak cocok.';
  } else {
    $check=$pdo->prepare("SELECT id FROM users WHERE email=?");
    $check->execute([$email]);
    if($check->fetch()){
      $error='Email sudah digunakan.';
    } else {
      $stmt=$pdo->prepare("INSERT INTO users (nama,email,telepon,alamat,password,role,status_akun) VALUES (?,?,?,?,?, 'petugas', 'aktif')");
      $stmt->execute([$nama,$email,$telepon,$alamat,password_hash($password,PASSWORD_DEFAULT)]);
      header('Location: '.BASE_URL.'/login.php?registered_petugas=1');
      exit;
    }
  }
}
$pageTitle='Registrasi Petugas';
require __DIR__.'/includes/header.php';
?>
<main class="auth-page">
  <form class="auth-card auth-card-wide" method="post">
    <a class="brand" href="<?=BASE_URL?>/index.php"><img class="brand-logo" src="<?=BASE_URL?>/assets/images/pesisircare-icon.png" alt=""><strong>PesisirCare</strong></a>
    <h1>Daftar sebagai Petugas</h1>
    <p class="subtitle">Akun mandiri petugas dibuat dengan role Petugas oleh sistem.</p>
    <?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
    <?=csrf_field()?>
    <label>Nama Lengkap<input name="nama" value="<?=e($_POST['nama']??'')?>" required></label>
    <label>Email<input type="email" name="email" value="<?=e($_POST['email']??'')?>" required></label>
    <label>Nomor Telepon<input name="telepon" value="<?=e($_POST['telepon']??'')?>"></label>
    <label>Alamat<textarea name="alamat" rows="2"><?=e($_POST['alamat']??'')?></textarea></label>
    <label>Password<div class="password-wrap"><input id="petugas-register-password" type="password" name="password" minlength="6" required><button class="password-toggle" type="button" data-target="petugas-register-password" aria-label="Tampilkan password"><svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 6 9.5 6"/></svg></button></div></label>
    <label>Konfirmasi Password<div class="password-wrap"><input id="petugas-register-confirmation" type="password" name="password_confirmation" minlength="6" required><button class="password-toggle" type="button" data-target="petugas-register-confirmation" aria-label="Tampilkan konfirmasi password"><svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 6 9.5 6"/></svg></button></div></label>
    <button class="btn btn-primary btn-block">Daftar sebagai Petugas</button>
    <p class="auth-switch">Sudah punya akun? <a href="<?=BASE_URL?>/login.php">Masuk</a></p>
  </form>
</main>
</body></html>
