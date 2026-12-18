<?php
require dirname(__DIR__).'/config/app.php';require dirname(__DIR__).'/config/database.php';require dirname(__DIR__).'/includes/functions.php';require dirname(__DIR__).'/includes/csrf.php';require dirname(__DIR__).'/includes/auth.php';
$user=require_role(['administrator']);$role='administrator';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$id=(int)($_POST['id']??0);$action=$_POST['action']??'';$s=$pdo->prepare("SELECT status,user_id FROM reports WHERE id=?");$s->execute([$id]);$reportState=$s->fetch();
 $old=$reportState['status'] ?? null;
 if(in_array($action,['Terima','Tolak'],true)&&$old==='Menunggu Verifikasi'){
  $new=$action==='Terima'?'Diterima':'Ditolak';
  $reason=trim($_POST['alasan']??'');
  $pdo->beginTransaction();
  $pdo->prepare("UPDATE reports SET status=?,alasan_penolakan=? WHERE id=?")->execute([$new,$action==='Tolak'?$reason:null,$id]);
  $pdo->prepare("INSERT INTO status_history(report_id,user_id,status_sebelumnya,status_baru,catatan) VALUES(?,?,?,?,?)")->execute([$id,$user['id'],$old,$new,$action==='Tolak'?$reason:'Laporan diterima']);
  if ($action === 'Terima') {
    $pdo->prepare("INSERT INTO notifications(user_id,report_id,judul,pesan) VALUES(?,?,?,?)")->execute([$reportState['user_id'],$id,'Laporan diverifikasi','Laporan Anda telah diverifikasi dan diterima oleh administrator.']);
  } else {
    $pdo->prepare("INSERT INTO notifications(user_id,report_id,judul,pesan) VALUES(?,?,?,?)")->execute([$reportState['user_id'],$id,'Laporan ditolak','Laporan Anda ditolak oleh administrator.' . ($reason !== '' ? ' Alasan: '.$reason : '')]);
  }
  $pdo->commit();
 }
}
$reports=$pdo->query("SELECT r.*,u.nama pelapor,c.nama_kategori FROM reports r JOIN users u ON u.id=r.user_id JOIN categories c ON c.id=r.category_id ORDER BY r.created_at DESC")->fetchAll();
$pageTitle='Data Laporan';require dirname(__DIR__).'/includes/header.php';
?>
<div class="dashboard-shell"><?php require dirname(__DIR__).'/includes/sidebar.php';?><main class="dashboard-main"><div class="dashboard-top"><h1>Data Laporan</h1></div><section class="panel"><div class="table-wrap"><table><thead><tr><th>No.</th><th>Pelapor</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($reports as$r):?><tr><td><?=e($r['nomor_laporan'])?></td><td><?=e($r['pelapor'])?></td><td><?=e($r['judul'])?></td><td><?=e($r['nama_kategori'])?></td><td><span class="badge"><?=e($r['status'])?></span></td><td><?php if($r['status']==='Menunggu Verifikasi'):?><form method="post" class="inline-form"><?=csrf_field()?> <input type="hidden" name="id" value="<?=$r['id']?>"><button name="action" value="Terima">Terima</button><button name="action" value="Tolak" onclick="return confirm('Tolak laporan ini?')">Tolak</button><input name="alasan" placeholder="Alasan penolakan"></form><?php endif?></td></tr><?php endforeach?></tbody></table></div></section></main></div><?php require dirname(__DIR__).'/includes/footer.php';?>
