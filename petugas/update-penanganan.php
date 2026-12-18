<?php
require dirname(__DIR__).'/config/app.php';
require dirname(__DIR__).'/config/database.php';
require dirname(__DIR__).'/includes/functions.php';
require dirname(__DIR__).'/includes/csrf.php';
require dirname(__DIR__).'/includes/auth.php';
$user=require_role(['petugas']);
$role='petugas';
$id=(int)($_GET['id']??0);
$s=$pdo->prepare("SELECT r.* FROM assignments a JOIN reports r ON r.id=a.report_id WHERE a.report_id=? AND a.petugas_id=?");
$s->execute([$id,$user['id']]);
$r=$s->fetch();
if(!$r){http_response_code(404);exit('Tugas tidak ditemukan.');}
$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  $status=$_POST['status']??'';
  $catatan=trim($_POST['catatan']??'');
  $allowed=['Dalam Penanganan','Selesai'];
  $validStatus=in_array($status,$allowed,true) && (
    ($status==='Dalam Penanganan' && in_array($r['status'],['Ditugaskan','Dalam Penanganan'],true)) ||
    ($status==='Selesai' && $r['status']==='Dalam Penanganan')
  );
  if(!$validStatus){
    $error='Perubahan status tidak sesuai alur.';
  } else {
    if($status==='Selesai' && (!isset($_FILES['foto_bukti']) || $_FILES['foto_bukti']['error']===UPLOAD_ERR_NO_FILE)) {
      $error='Foto bukti wajib diunggah saat menyelesaikan penanganan.';
    }
    $evidenceName='';
    if(!$error && $status==='Selesai' && isset($_FILES['foto_bukti']) && $_FILES['foto_bukti']['error']!==UPLOAD_ERR_NO_FILE){
      if($_FILES['foto_bukti']['error']!==UPLOAD_ERR_OK){
        $error='Upload bukti penanganan gagal.';
      } else {
        $file=$_FILES['foto_bukti'];
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
        if(!isset($types[$mime]) || $file['size']>2*1024*1024){
          $error='Bukti harus JPG, PNG, atau WEBP dan maksimal 2 MB.';
        } else {
          $dir=dirname(__DIR__).'/uploads/evidence';
          if(!is_dir($dir)) mkdir($dir,0777,true);
          $evidenceName=bin2hex(random_bytes(12)).'.'.$types[$mime];
          if(!move_uploaded_file($file['tmp_name'],$dir.'/'.$evidenceName)){
            $error='Upload bukti penanganan gagal.';
            $evidenceName='';
          }
        }
      }
    }
    if(!$error){
      $reportOwner=$pdo->prepare("SELECT user_id FROM reports WHERE id=?");
      $reportOwner->execute([$id]);
      $ownerId=(int)$reportOwner->fetchColumn();
      $pdo->beginTransaction();
      $pdo->prepare("UPDATE reports SET status=? WHERE id=?")->execute([$status,$id]);
      $pdo->prepare("INSERT INTO status_history (report_id,user_id,status_sebelumnya,status_baru,catatan) VALUES (?,?,?,?,?)")->execute([$id,$user['id'],$r['status'],$status,$catatan]);
      $pdo->prepare("INSERT INTO handling_evidence (report_id,petugas_id,foto_bukti,catatan_penanganan) VALUES (?,?,?,?)")->execute([$id,$user['id'],$evidenceName,$catatan]);
      if($status==='Dalam Penanganan'){
        $pdo->prepare("INSERT INTO notifications(user_id,report_id,judul,pesan) VALUES(?,?,?,?)")->execute([$ownerId,$id,'Petugas mulai menangani','Petugas telah mulai menangani laporan Anda.']);
      } else {
        $pdo->prepare("INSERT INTO notifications(user_id,report_id,judul,pesan) VALUES(?,?,?,?)")->execute([$ownerId,$id,'Laporan selesai ditangani','Petugas telah menyelesaikan laporan Anda dan mengunggah bukti penanganan.']);
      }
      $pdo->commit();
      flash('success','Status penanganan diperbarui.');
      redirect('daftar-tugas.php');
    }
  }
}
$pageTitle='Update Penanganan';
require dirname(__DIR__).'/includes/header.php';
?>
<div class="dashboard-shell"><?php require dirname(__DIR__).'/includes/sidebar.php';?><main class="dashboard-main"><div class="dashboard-top"><h1>Update Penanganan</h1></div><section class="panel form-panel"><?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif?><form method="post" enctype="multipart/form-data"><?=csrf_field()?><label>Status<select name="status"><option value="Dalam Penanganan">Dalam Penanganan</option><option value="Selesai">Selesai</option></select></label><label>Catatan<textarea name="catatan" rows="5"></textarea></label><label>Foto Bukti (wajib saat Selesai)<input type="file" name="foto_bukti" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></label><button class="btn btn-primary">Simpan Perubahan</button></form></section></main></div><?php require dirname(__DIR__).'/includes/footer.php';?>
