<?php
require dirname(__DIR__).'/config/app.php'; require dirname(__DIR__).'/config/database.php'; require dirname(__DIR__).'/includes/functions.php'; require dirname(__DIR__).'/includes/csrf.php'; require dirname(__DIR__).'/includes/auth.php';
$user=require_role(['masyarakat']); $role='masyarakat'; $error='';
$categories=$pdo->query("SELECT * FROM categories ORDER BY nama_kategori")->fetchAll();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  verify_csrf();
  $judul=trim($_POST['judul']??''); $category=(int)($_POST['category_id']??0); $lokasi=trim($_POST['lokasi']??''); $deskripsi=trim($_POST['deskripsi']??'');
  if(!$judul || !$category || !$lokasi || !$deskripsi) $error='Semua field wajib diisi.';
  elseif(!isset($_FILES['foto']) || $_FILES['foto']['error']!==UPLOAD_ERR_OK) $error='Foto laporan wajib diunggah.';
  else {
    $file=$_FILES['foto']; $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    $finfo=new finfo(FILEINFO_MIME_TYPE); $mime=$finfo->file($file['tmp_name']);
    if(!isset($allowed[$mime]) || $file['size']>2*1024*1024) $error='Foto harus JPG, PNG, atau WEBP dan maksimal 2 MB.';
    else {
      $dir=dirname(__DIR__).'/uploads/reports'; if(!is_dir($dir)) mkdir($dir,0777,true);
      $name=bin2hex(random_bytes(12)).'.'.$allowed[$mime]; $target=$dir.'/'.$name;
      if(move_uploaded_file($file['tmp_name'],$target)) {
        try {
          $pdo->beginTransaction();
          $nomor=report_number($pdo);
          $stmt=$pdo->prepare("INSERT INTO reports (nomor_laporan,user_id,category_id,judul,lokasi,deskripsi_lokasi,deskripsi,foto,status) VALUES (?,?,?,?,?,?,?,?, 'Menunggu Verifikasi')");
          $stmt->execute([$nomor,$user['id'],$category,$judul,$lokasi,$lokasi,$deskripsi,$name]);
          $reportId=(int)$pdo->lastInsertId();
          $pdo->prepare("INSERT INTO status_history (report_id,user_id,status_sebelumnya,status_baru,catatan) VALUES (?,?,'','Menunggu Verifikasi','Laporan dibuat masyarakat')")->execute([$reportId,$user['id']]);
          $pdo->prepare("INSERT INTO notifications (user_id,report_id,judul,pesan) VALUES (?,?,?,?)")->execute([$user['id'],$reportId,'Laporan berhasil dikirim','Laporan '.$nomor.' ('.$judul.') berhasil dikirim dan menunggu verifikasi administrator.']);
          $pdo->commit(); flash('success','Laporan berhasil dikirim.');
          redirect('/PesisirCare/masyarakat/riwayat.php');
        } catch(Throwable $e){ if($pdo->inTransaction()) $pdo->rollBack(); $error='Laporan gagal disimpan.'; }
      } else $error='Upload foto gagal.';
    }
  }
}
$pageTitle='Buat Laporan'; require dirname(__DIR__).'/includes/header.php';
?>
<div class="dashboard-shell"><?php require dirname(__DIR__).'/includes/sidebar.php'; ?><main class="dashboard-main report-create-main">
  <div class="dashboard-top"><div><span class="dashboard-breadcrumb">Masyarakat / Buat Laporan</span><h1>Buat Laporan Sampah</h1><p>Sampaikan temuan sampah di kawasan pesisir secara lengkap.</p></div></div>
  <div class="report-create-layout">
  <section class="panel report-create-panel">
    <?php if($error): ?><div class="alert alert-error"><?=e($error)?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data"><?=csrf_field()?>
      <div class="form-grid">
        <label>Judul Laporan<input name="judul" required placeholder="Contoh: Sampah plastik di Pantai Amal"></label>
        <label>Kategori<select name="category_id" required><option value="">Pilih kategori</option><?php foreach($categories as $c):?><option value="<?=$c['id']?>"><?=e($c['nama_kategori'])?></option><?php endforeach;?></select></label>
        <label class="span-2">Lokasi<input name="lokasi" required placeholder="Nama lokasi atau titik pantai"></label>
        <label class="span-2">Deskripsi<textarea name="deskripsi" rows="5" required placeholder="Jelaskan kondisi sampah dan lokasi secara ringkas"></textarea></label>
        <div class="span-2 upload-field">
          <span class="upload-title">Foto Sampah</span>
          <label class="upload-drop" for="report-photo"> <span class="upload-icon">↑</span><b>Pilih atau jatuhkan foto</b><small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small></label>
          <input id="report-photo" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-preview="#report-photo-preview" required>
          <img id="report-photo-preview" hidden alt="Pratinjau foto laporan">
        </div>
      </div>
      <div class="form-actions"><button class="btn btn-primary">Kirim Laporan</button></div>
    </form>
  </section>
  <aside class="report-guide panel" aria-labelledby="report-guide-title">
    <div class="guide-illustration" aria-hidden="true">
      <span class="guide-sun"></span>
      <span class="guide-palm guide-palm-left"></span>
      <span class="guide-palm guide-palm-right"></span>
      <span class="guide-water"></span>
      <span class="guide-beach"></span>
    </div>
    <div class="guide-content">
      <span class="guide-eyebrow">Bantuan pelapor</span>
      <h2 id="report-guide-title">Panduan Pelaporan</h2>
      <ol>
        <li><b>Isi informasi laporan</b><span>Gunakan judul singkat dan lokasi yang mudah dikenali.</span></li>
        <li><b>Pilih kategori yang tepat</b><span>Kategori membantu petugas mempersiapkan penanganan.</span></li>
        <li><b>Unggah foto jelas</b><span>Ambil dari jarak cukup dekat dan pastikan pencahayaan baik.</span></li>
      </ol>
      <div class="guide-tip"><b>Tips foto</b><p>Pastikan sampah terlihat utuh, hindari posisi blur, dan sertakan landmark atau ciri lokasi.</p></div>
      <p class="guide-history">Setelah dikirim, pantau perkembangan melalui <a href="<?= BASE_URL ?>/masyarakat/riwayat.php">Riwayat Laporan</a>.</p>
    </div>
  </aside>
  </div>
</main></div><?php require dirname(__DIR__).'/includes/footer.php'; ?>
