<?php
require dirname(__DIR__).'/config/app.php';require dirname(__DIR__).'/config/database.php';require dirname(__DIR__).'/includes/functions.php';require dirname(__DIR__).'/includes/auth.php';
$user=require_role(['petugas']);$role='petugas';
$s=$pdo->prepare("SELECT COUNT(*) FROM assignments WHERE petugas_id=?");$s->execute([$user['id']]);$total=$s->fetchColumn();
$s=$pdo->prepare("SELECT COUNT(*) FROM assignments a JOIN reports r ON r.id=a.report_id WHERE a.petugas_id=? AND r.status='Selesai'");$s->execute([$user['id']]);$done=$s->fetchColumn();
$pageTitle='Dashboard Petugas';require dirname(__DIR__).'/includes/header.php';
?>
<div class="dashboard-shell"><?php require dirname(__DIR__).'/includes/sidebar.php';?><main class="dashboard-main"><div class="dashboard-top"><h1>Halo, <?=e($user['nama'])?></h1></div><section class="stat-grid"><article><span class="stat-icon">T</span><div><small>Total Tugas</small><b><?=$total?></b></div></article><article><span class="stat-icon">S</span><div><small>Selesai</small><b><?=$done?></b></div></article></section><section class="panel"><h2>Tugas terbaru</h2><a class="btn btn-primary" href="/PesisirCare/petugas/daftar-tugas.php">Lihat Tugas</a></section></main></div><?php require dirname(__DIR__).'/includes/footer.php';?>
