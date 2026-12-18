<?php
require dirname(__DIR__).'/config/app.php';
require dirname(__DIR__).'/config/database.php';
require dirname(__DIR__).'/includes/functions.php';
require dirname(__DIR__).'/includes/csrf.php';
require dirname(__DIR__).'/includes/auth.php';
$user=require_role(['administrator']);
$role='administrator';
$message='';
$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  $action=$_POST['action']??'create';
  if($action==='toggle'){
    $id=(int)($_POST['id']??0);
    $s=$pdo->prepare("SELECT status_akun FROM users WHERE id=? AND role='petugas'");
    $s->execute([$id]);$status=$s->fetchColumn();
    if($status!==false){
      $new=$status==='aktif'?'nonaktif':'aktif';
      $pdo->prepare("UPDATE users SET status_akun=? WHERE id=? AND role='petugas'")->execute([$new,$id]);
      $message='Status akun petugas berhasil diperbarui.';
    } else $error='Petugas tidak ditemukan.';
  } elseif($action==='edit'){
    $id=(int)($_POST['id']??0);
    $nama=trim($_POST['nama']??'');$email=strtolower(trim($_POST['email']??''));$telepon=trim($_POST['telepon']??'');$alamat=trim($_POST['alamat']??'');
    $checkUser=$pdo->prepare("SELECT id FROM users WHERE id=? AND role='petugas'");$checkUser->execute([$id]);
    if(!$checkUser->fetch()) $error='Petugas tidak ditemukan.';
    elseif(!$nama || !filter_var($email,FILTER_VALIDATE_EMAIL)) $error='Nama dan email valid wajib diisi.';
    else{
      $duplicate=$pdo->prepare("SELECT id FROM users WHERE email=? AND id<>?");
      $duplicate->execute([$email,$id]);
      if($duplicate->fetch()) $error='Email sudah digunakan.';
      else{
        $pdo->prepare("UPDATE users SET nama=?,email=?,telepon=?,alamat=? WHERE id=? AND role='petugas'")->execute([$nama,$email,$telepon,$alamat,$id]);
        $message='Data petugas berhasil diperbarui.';
      }
    }
  } elseif($action==='delete'){
    $id=(int)($_POST['id']??0);
    $pdo->beginTransaction();
    $checkUser=$pdo->prepare("SELECT id FROM users WHERE id=? AND role='petugas' FOR UPDATE");
    $checkUser->execute([$id]);
    if(!$checkUser->fetch()){
      $pdo->rollBack();
      $error='Petugas tidak ditemukan.';
    } else {
      $relations=[
        ['reports','user_id'],
        ['assignments','petugas_id'],
        ['assignments','admin_id'],
        ['status_history','user_id'],
        ['handling_evidence','petugas_id'],
        ['notifications','user_id'],
      ];
      $relationCount=0;
      foreach($relations as [$table,$column]){
        $r=$pdo->prepare("SELECT COUNT(*) FROM {$table} WHERE {$column}=?");
        $r->execute([$id]);$relationCount+=(int)$r->fetchColumn();
      }
      if($relationCount>0){
        $pdo->prepare("UPDATE users SET status_akun='nonaktif' WHERE id=? AND role='petugas'")->execute([$id]);
        $pdo->commit();
        $message='Petugas memiliki riwayat data. Akun dinonaktifkan agar riwayat tetap tersimpan.';
      } else {
        $pdo->prepare("DELETE FROM users WHERE id=? AND role='petugas'")->execute([$id]);
        $pdo->commit();
        $message='Petugas berhasil dihapus permanen.';
      }
    }
  } else {
    $nama=trim($_POST['nama']??'');$email=strtolower(trim($_POST['email']??''));$telepon=trim($_POST['telepon']??'');$alamat=trim($_POST['alamat']??'');$pass=(string)($_POST['password']??'');
    if(!$nama || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<6){
      $error='Nama, email valid, dan password minimal 6 karakter wajib diisi.';
    } else {
      $check=$pdo->prepare("SELECT id FROM users WHERE email=?");$check->execute([$email]);
      if($check->fetch()) $error='Email sudah digunakan.';
      else{
        $pdo->prepare("INSERT INTO users(nama,email,telepon,alamat,password,role,status_akun) VALUES(?,?,?,?,?,'petugas','aktif')")->execute([$nama,$email,$telepon,$alamat,password_hash($pass,PASSWORD_DEFAULT)]);
        $message='Akun petugas berhasil ditambahkan.';
      }
    }
  }
}
$search=trim($_GET['q']??'');$statusFilter=$_GET['status']??'';
$sql="SELECT * FROM users WHERE role='petugas'";
$params=[];
if($search!==''){ $sql.=" AND (nama LIKE ? OR email LIKE ? OR telepon LIKE ?)";$needle='%'.$search.'%';$params[]=$needle;$params[]=$needle;$params[]=$needle; }
if(in_array($statusFilter,['aktif','nonaktif'],true)){ $sql.=" AND status_akun=?";$params[]=$statusFilter; }
$sql.=" ORDER BY created_at DESC";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
$pageTitle='Data Petugas';
require dirname(__DIR__).'/includes/header.php';
?>
<div class="dashboard-shell"><?php require dirname(__DIR__).'/includes/sidebar.php';?><main class="dashboard-main">
  <div class="dashboard-top"><div><span class="dashboard-breadcrumb">Administrator / Data Petugas</span><h1>Kelola Petugas</h1><p>Tambah, cari, dan kelola akun petugas PesisirCare.</p></div></div>
  <?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
  <section class="panel"><h2>Tambah Petugas</h2><form method="post" autocomplete="off"><?=csrf_field()?><input type="hidden" name="action" value="create"><div class="form-grid">
    <label>Nama<input name="nama" value="" autocomplete="off" required></label>
    <label>Email<input type="email" name="email" value="" autocomplete="off" required></label>
    <label>Nomor Telepon<input name="telepon" value="" autocomplete="off"></label>
    <label>Password<div class="password-wrap"><input type="password" name="password" value="" autocomplete="new-password" minlength="6" required><button class="password-toggle" type="button" aria-label="Tampilkan password"><svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 6 9.5 6"/></svg></button></div></label>
    <label class="span-2">Alamat<textarea name="alamat" rows="2" autocomplete="off"></textarea></label>
  </div><div class="form-actions"><button class="btn btn-primary">Tambah Petugas</button></div></form></section>
  <section class="panel"><form method="get" class="officer-filter" autocomplete="off"><label>Cari<input name="q" value="<?=e($search)?>" placeholder="Nama, email, atau telepon"></label><label>Status<select name="status"><option value="">Semua status</option><option value="aktif" <?= $statusFilter==='aktif'?'selected':'' ?>>Aktif</option><option value="nonaktif" <?= $statusFilter==='nonaktif'?'selected':'' ?>>Nonaktif</option></select></label><button class="btn btn-primary">Filter</button></form>
    <div class="table-wrap"><table><thead><tr><th>No.</th><th>Nama petugas</th><th>Email</th><th>Nomor telepon</th><th>Tanggal bergabung</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    <?php if(!$rows):?><tr><td colspan="7">Tidak ada petugas ditemukan.</td></tr><?php endif;?>
    <?php foreach($rows as $i=>$r):?>
      <tr><td><?= $i+1 ?></td><td><?=e($r['nama'])?></td><td><?=e($r['email'])?></td><td><?=e($r['telepon'] ?: '-')?></td><td><?=e(date('d M Y',strtotime($r['created_at'])))?></td><td><span class="badge"><?=e($r['status_akun'])?></span></td><td>
        <details class="officer-actions"><summary aria-label="Aksi">•••</summary><div>
          <button type="button" class="officer-action" data-detail="<?=e(json_encode(['nama'=>$r['nama'],'email'=>$r['email'],'telepon'=>$r['telepon'],'alamat'=>$r['alamat'],'status'=>$r['status_akun'],'created_at'=>$r['created_at']],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT))?>">Detail</button>
          <button type="button" class="officer-action" data-edit="<?=e(json_encode(['id'=>$r['id'],'nama'=>$r['nama'],'email'=>$r['email'],'telepon'=>$r['telepon'],'alamat'=>$r['alamat']]))?>">Edit</button>
          <form method="post" class="inline-form"><?=csrf_field()?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?=$r['id']?>"><button type="submit" class="officer-action"><?= $r['status_akun']==='aktif'?'Nonaktifkan':'Aktifkan' ?></button></form>
          <form method="post" class="inline-form officer-delete" onsubmit="return confirm('Hapus akun petugas ini? Akun dengan riwayat akan dinonaktifkan.');"><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button type="submit" class="officer-action danger">Hapus</button></form>
        </div></details>
      </td></tr>
    <?php endforeach;?>
    </tbody></table></div>
  </section>
</main></div>
<dialog id="officer-detail-dialog"><div class="dialog-head"><h2>Detail Petugas</h2><button type="button" data-close-dialog aria-label="Tutup">×</button></div><div id="officer-detail-content"><dl><dt>Nama</dt><dd data-detail-field="nama"></dd><dt>Email</dt><dd data-detail-field="email"></dd><dt>Telepon</dt><dd data-detail-field="telepon"></dd><dt>Alamat</dt><dd data-detail-field="alamat"></dd><dt>Status</dt><dd data-detail-field="status"></dd><dt>Bergabung</dt><dd data-detail-field="created_at"></dd></dl></div></dialog>
<dialog id="officer-edit-dialog"><form method="post" autocomplete="off"><?=csrf_field()?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="edit-id"><div class="dialog-head"><h2>Edit Petugas</h2><button type="button" data-close-dialog>×</button></div><label>Nama<input id="edit-nama" name="nama" autocomplete="off" required></label><label>Email<input id="edit-email" name="email" type="email" autocomplete="off" required></label><label>Nomor Telepon<input id="edit-telepon" name="telepon" autocomplete="off"></label><label>Alamat<textarea id="edit-alamat" name="alamat" rows="3"></textarea></label><div class="form-actions"><button class="btn btn-primary">Simpan Perubahan</button></div></form></dialog>
<script>
document.querySelectorAll('[data-detail]').forEach(button=>button.addEventListener('click',()=>{const d=JSON.parse(button.dataset.detail);document.querySelectorAll('[data-detail-field]').forEach(field=>{const value=d[field.dataset.detailField];field.textContent=value||'-';});document.getElementById('officer-detail-dialog').showModal();}));
document.querySelectorAll('[data-edit]').forEach(button=>button.addEventListener('click',()=>{const d=JSON.parse(button.dataset.edit);document.getElementById('edit-id').value=d.id;document.getElementById('edit-nama').value=d.nama;document.getElementById('edit-email').value=d.email;document.getElementById('edit-telepon').value=d.telepon||'';document.getElementById('edit-alamat').value=d.alamat||'';document.getElementById('officer-edit-dialog').showModal();}));
document.querySelectorAll('[data-close-dialog]').forEach(button=>button.addEventListener('click',()=>button.closest('dialog').close()));
</script>
<?php require dirname(__DIR__).'/includes/footer.php';?>
