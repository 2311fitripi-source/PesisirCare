<?php
require dirname(__DIR__).'/config/app.php'; require dirname(__DIR__).'/config/database.php'; require dirname(__DIR__).'/includes/functions.php'; require dirname(__DIR__).'/includes/auth.php';
$user=require_role(['masyarakat']); $role='masyarakat';
$search=trim($_GET['q']??''); $status=trim($_GET['status']??'');
$sql="SELECT r.*,c.nama_kategori FROM reports r JOIN categories c ON c.id=r.category_id WHERE r.user_id=?";
$params=[$user['id']];
if($search!==''){ $sql.=" AND (r.nomor_laporan LIKE ? OR r.judul LIKE ?)"; $params[]='%'.$search.'%'; $params[]='%'.$search.'%'; }
if($status!==''){ $sql.=" AND r.status = ?"; $params[]=$status; }
$sql.=" ORDER BY r.created_at DESC";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $reports=$stmt->fetchAll();
$pageTitle='Riwayat Laporan'; require dirname(__DIR__).'/includes/header.php';
?>
<div class="dashboard-shell"><?php require dirname(__DIR__).'/includes/sidebar.php';?><main class="dashboard-main"><div class="dashboard-top"><div><h1>Riwayat Laporan Saya</h1></div></div>
<section class="panel"><form method="get" class="form-grid"><label>Cari<input name="q" value="<?=e($search)?>" placeholder="Nomor atau judul"></label><label>Status<select name="status"><option value="">Semua status</option><?php foreach(['Menunggu Verifikasi','Diterima','Ditugaskan','Dalam Penanganan','Selesai','Ditolak'] as $s):?><option <?= $status=== $s?'selected':'' ?>><?=e($s)?></option><?php endforeach?></select></label><div class="span-2"><button class="btn btn-primary">Terapkan Filter</button></div></form></section>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>No. Laporan</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($reports as $r):?><tr><td><?=e($r['nomor_laporan'])?></td><td><?=e($r['judul'])?></td><td><?=e($r['nama_kategori'])?></td><td><?=date('d M Y',strtotime($r['created_at']))?></td><td><span class="badge"><?=e($r['status'])?></span></td><td><a href="detail-laporan.php?id=<?=$r['id']?>">Detail</a></td></tr><?php endforeach;?>
</tbody></table></div></section></main></div><?php require dirname(__DIR__).'/includes/footer.php'; ?>
