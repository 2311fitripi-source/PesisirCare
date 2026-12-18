<?php
require dirname(__DIR__).'/config/app.php';require dirname(__DIR__).'/config/database.php';require dirname(__DIR__).'/includes/functions.php';require dirname(__DIR__).'/includes/auth.php';
$user=require_role(['petugas']);$role='petugas';$s=$pdo->prepare("SELECT r.* FROM assignments a JOIN reports r ON r.id=a.report_id WHERE a.petugas_id=? ORDER BY a.created_at DESC");$s->execute([$user['id']]);$tasks=$s->fetchAll();
$pageTitle='Riwayat Tugas';require dirname(__DIR__).'/includes/header.php';
?>
<div class="dashboard-shell"><?php require dirname(__DIR__).'/includes/sidebar.php';?><main class="dashboard-main"><div class="dashboard-top"><h1>Riwayat Tugas</h1></div><section class="panel"><div class="table-wrap"><table><thead><tr><th>No.</th><th>Judul</th><th>Status</th></tr></thead><tbody><?php foreach($tasks as $r):?><tr><td><?=e($r['nomor_laporan'])?></td><td><?=e($r['judul'])?></td><td><?=e($r['status'])?></td></tr><?php endforeach;?></tbody></table></div></section></main></div><?php require dirname(__DIR__).'/includes/footer.php';?>
