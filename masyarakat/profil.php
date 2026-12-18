<?php
require dirname(__DIR__).'/config/app.php';
require dirname(__DIR__).'/config/database.php';
require dirname(__DIR__).'/includes/functions.php';
require dirname(__DIR__).'/includes/csrf.php';
require dirname(__DIR__).'/includes/auth.php';
$user=require_role(['masyarakat']);
$role='masyarakat';
$stmt=$pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user['id']]);
$profile=$stmt->fetch();
$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  $nama=trim($_POST['nama']??'');
  $tel=trim($_POST['telepon']??'');
  $alamat=trim($_POST['alamat']??'');
  $password=(string)($_POST['password']??'');
  $confirmation=(string)($_POST['password_confirmation']??'');
  if(!$nama){
    $error='Nama lengkap wajib diisi.';
  } elseif($password!=='' && strlen($password)<6){
    $error='Password baru minimal 6 karakter.';
  } elseif($password!=='' && $password!==$confirmation){
    $error='Konfirmasi password baru tidak cocok.';
  } else {
    if($password){
      $pdo->prepare("UPDATE users SET nama=?,telepon=?,alamat=?,password=? WHERE id=?")->execute([$nama,$tel,$alamat,password_hash($password,PASSWORD_DEFAULT),$user['id']]);
    } else {
      $pdo->prepare("UPDATE users SET nama=?,telepon=?,alamat=? WHERE id=?")->execute([$nama,$tel,$alamat,$user['id']]);
    }
    $_SESSION['user']['nama']=$nama;
    flash('success','Profil berhasil diperbarui.');
    header('Location: profil.php');
    exit;
  }
}

$totalStmt=$pdo->prepare("SELECT COUNT(*) FROM reports WHERE user_id=?");
$totalStmt->execute([$user['id']]);
$totalReports=(int)$totalStmt->fetchColumn();
$doneStmt=$pdo->prepare("SELECT COUNT(*) FROM reports WHERE user_id=? AND status='Selesai'");
$doneStmt->execute([$user['id']]);
$doneReports=(int)$doneStmt->fetchColumn();
$processingStmt=$pdo->prepare("SELECT COUNT(*) FROM reports WHERE user_id=? AND status IN ('Diterima','Ditugaskan','Dalam Penanganan')");
$processingStmt->execute([$user['id']]);
$processingReports=(int)$processingStmt->fetchColumn();
$initials='';
foreach(preg_split('/\s+/',trim($profile['nama'])) as $part){
  if($part!=='' && mb_strlen($initials)<2) $initials.=mb_strtoupper(mb_substr($part,0,1));
}

$pageTitle='Profil';
require dirname(__DIR__).'/includes/header.php';
?>
<div class="dashboard-shell"><?php require dirname(__DIR__).'/includes/sidebar.php';?><main class="dashboard-main profile-main">
  <div class="dashboard-top"><div><span class="dashboard-breadcrumb">Masyarakat / Profil</span><h1>Profil Akun</h1><p>Kelola informasi pribadi dan keamanan akun Anda.</p></div></div>
  <?php $message=flash('success'); if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?>
  <?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
  <div class="profile-layout">
    <aside class="profile-side">
      <section class="panel profile-identity">
        <div class="profile-avatar"><?=e($initials ?: 'M')?></div>
        <h2><?=e($profile['nama'])?></h2>
        <span class="profile-role">Masyarakat</span>
        <span class="account-status"><i></i>Akun aktif</span>
        <div class="profile-email"><small>Email</small><b><?=e($profile['email'])?></b></div>
        <p>Kelola data akun untuk mempermudah proses pelaporan dan pemantauan laporan pesisir.</p>
      </section>
      <section class="panel profile-activity">
        <h2>Ringkasan Aktivitas</h2>
        <div><span>Total laporan</span><b><?=number_format($totalReports)?></b></div>
        <div><span>Sedang diproses</span><b><?=number_format($processingReports)?></b></div>
        <div><span>Laporan selesai</span><b><?=number_format($doneReports)?></b></div>
      </section>
    </aside>
    <div class="profile-content">
      <form method="post" class="profile-settings">
        <?=csrf_field()?>
        <section class="panel profile-section">
          <div class="profile-section-heading"><span>01</span><div><h2>Informasi Pribadi</h2><p>Perbarui data identitas dan kontak Anda.</p></div></div>
          <div class="profile-form-grid">
            <label>Nama Lengkap<input name="nama" value="<?=e($profile['nama'])?>" required></label>
            <label>Email<input value="<?=e($profile['email'])?>" readonly></label>
            <label>Nomor Telepon<input name="telepon" value="<?=e($profile['telepon'] ?? '')?>"></label>
            <label class="profile-span">Alamat<textarea name="alamat" rows="3"><?=e($profile['alamat'] ?? '')?></textarea></label>
          </div>
          <div class="form-actions"><button class="btn btn-primary">Simpan Perubahan</button></div>
        </section>
        <section class="panel profile-section">
          <div class="profile-section-heading"><span>02</span><div><h2>Keamanan Akun</h2><p>Kosongkan jika tidak ingin mengubah password.</p></div></div>
          <div class="profile-form-grid">
            <label>Password Baru<div class="password-wrap"><input id="profile-password" type="password" name="password" minlength="6" autocomplete="new-password"><button class="password-toggle" type="button" data-target="profile-password" aria-label="Tampilkan password"><svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6a15 15 0 0 1-2.1 2.8M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 6 9.5 6c1 0 2-.2 2.8-.5M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg></button></div></label>
            <label>Konfirmasi Password Baru<div class="password-wrap"><input id="profile-password-confirmation" type="password" name="password_confirmation" minlength="6" autocomplete="new-password"><button class="password-toggle" type="button" data-target="profile-password-confirmation" aria-label="Tampilkan konfirmasi password"><svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6a15 15 0 0 1-2.1 2.8M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 6 9.5 6c1 0 2-.2 2.8-.5M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg></button></div></label>
          </div>
          <div class="password-match-notice" aria-live="polite"></div>
          <div class="form-actions"><button class="btn btn-primary">Simpan Password</button></div>
        </section>
      </form>
    </div>
  </div>
</main></div><?php require dirname(__DIR__).'/includes/footer.php';?>
