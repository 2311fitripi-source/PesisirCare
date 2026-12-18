<?php
require dirname(__DIR__).'/config/app.php';require dirname(__DIR__).'/config/database.php';require dirname(__DIR__).'/includes/functions.php';require dirname(__DIR__).'/includes/csrf.php';require dirname(__DIR__).'/includes/auth.php';
$user=require_role(['petugas']);$role='petugas';$id=(int)($_GET['id']??0);
$s=$pdo->prepare("SELECT r.* FROM assignments a JOIN reports r ON r.id=a.report_id WHERE a.report_id=? AND a.petugas_id=?");$s->execute([$id,$user['id']]);$r=$s->fetch();if(!$r){http_response_code(404);exit('Tugas tidak ditemukan.');}
$pageTitle='Update Penanganan';require dirname(__DIR__).'/includes/header.php';
?>
<div class="dashboard-shell"><?php require dirname(__DIR__).'/includes/sidebar.php';?><main class="dashboard-main"><div class="dashboard-top"><h1><?=e($r['nomor_laporan'])?></h1></div><section class="panel detail-grid"><?php if($r['foto']):?><img class="detail-image" src="/PesisirCare/uploads/reports/<?=e(rawurlencode($r['foto']))?>"><?php endif?><div><h2><?=e($r['judul'])?></h2><p><?=e($r['lokasi'])?></p><p><?=e($r['deskripsi'])?></p><p>Status: <span class="badge"><?=e($r['status'])?></span></p><a class="btn btn-primary" href="update-penanganan.php?id=<?=$r['id']?>">Update Penanganan</a></div></section></main></div><?php require dirname(__DIR__).'/includes/footer.php';?>
