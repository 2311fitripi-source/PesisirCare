<?php
require dirname(__DIR__).'/config/app.php'; require dirname(__DIR__).'/config/database.php'; require dirname(__DIR__).'/includes/functions.php'; require dirname(__DIR__).'/includes/auth.php';
$user=require_role(['masyarakat']); $role='masyarakat'; $id=(int)($_GET['id']??0);
$stmt=$pdo->prepare("SELECT r.*,c.nama_kategori,u.nama petugas FROM reports r JOIN categories c ON c.id=r.category_id LEFT JOIN assignments a ON a.report_id=r.id LEFT JOIN users u ON u.id=a.petugas_id WHERE r.id=? AND r.user_id=?"); $stmt->execute([$id,$user['id']]); $r=$stmt->fetch(); if(!$r){http_response_code(404);exit('Laporan tidak ditemukan.');}
$h=$pdo->prepare("SELECT * FROM status_history WHERE report_id=? ORDER BY created_at"); $h->execute([$id]); $history=$h->fetchAll();
$e=$pdo->prepare("SELECT * FROM handling_evidence WHERE report_id=? ORDER BY created_at DESC"); $e->execute([$id]); $evidence=$e->fetchAll();
$pageTitle='Detail Laporan'; require dirname(__DIR__).'/includes/header.php';
?>
<div class="dashboard-shell"><?php require dirname(__DIR__).'/includes/sidebar.php'; ?><main class="dashboard-main"><div class="dashboard-top"><div><h1><?=e($r['nomor_laporan'])?></h1></div></div>
<section class="panel detail-grid">
  <?php if($r['foto']):?><img class="detail-image" src="/PesisirCare/uploads/reports/<?=e(rawurlencode($r['foto']))?>" alt="Foto laporan"><?php endif;?>
  <div><h2><?=e($r['judul'])?></h2><dl><dt>Kategori</dt><dd><?=e($r['nama_kategori'])?></dd><dt>Lokasi</dt><dd><?=e($r['lokasi'])?></dd><dt>Status</dt><dd><span class="badge"><?=e($r['status'])?></span></dd><dt>Petugas</dt><dd><?=e($r['petugas']??'-')?></dd><dt>Deskripsi</dt><dd><?=e($r['deskripsi'])?></dd></dl></div>
</section><section class="panel"><h2>Riwayat Status</h2><ul><?php foreach($history as $v):?><li><?=e($v['status_baru'])?> — <?=date('d/m/Y H:i',strtotime($v['created_at']))?> (<?=e($v['catatan'])?>)</li><?php endforeach;?></ul></section>
<section class="panel"><h2>Bukti Penanganan</h2><?php foreach ($evidence as $item): ?><article><p><?=e($item['catatan_penanganan'])?></p><?php if ($item['foto_bukti']): ?><img class="detail-image" src="/PesisirCare/uploads/evidence/<?=e(rawurlencode($item['foto_bukti']))?>" alt="Bukti penanganan"><?php endif; ?></article><?php endforeach; ?></section></main></div><?php require dirname(__DIR__).'/includes/footer.php'; ?>
