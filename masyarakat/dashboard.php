<?php
require dirname(__DIR__).'/config/app.php'; require dirname(__DIR__).'/config/database.php'; require dirname(__DIR__).'/includes/functions.php'; require dirname(__DIR__).'/includes/auth.php';
$user=require_role(['masyarakat']); $role='masyarakat';
$stmt=$pdo->prepare("SELECT COUNT(*) FROM reports WHERE user_id=?"); $stmt->execute([$user['id']]); $total=$stmt->fetchColumn();
$stmt=$pdo->prepare("SELECT COUNT(*) FROM reports WHERE user_id=? AND status='Menunggu Verifikasi'"); $stmt->execute([$user['id']]); $waiting=$stmt->fetchColumn();
$stmt=$pdo->prepare("SELECT COUNT(*) FROM reports WHERE user_id=? AND status IN ('Diterima','Ditugaskan','Dalam Penanganan')"); $stmt->execute([$user['id']]); $processing=$stmt->fetchColumn();
$stmt=$pdo->prepare("SELECT COUNT(*) FROM reports WHERE user_id=? AND status='Selesai'"); $stmt->execute([$user['id']]); $done=$stmt->fetchColumn();
$stmt=$pdo->prepare("SELECT r.*, c.nama_kategori FROM reports r JOIN categories c ON c.id=r.category_id WHERE r.user_id=? ORDER BY r.created_at DESC LIMIT 5"); $stmt->execute([$user['id']]); $recent=$stmt->fetchAll();
$pageTitle='Dashboard Masyarakat'; require dirname(__DIR__).'/includes/header.php';
?>
<div class="dashboard-shell"><?php require dirname(__DIR__).'/includes/sidebar.php'; ?><main class="dashboard-main">
  <div class="dashboard-top"><div><h1>Halo, <?= e($user['nama']) ?></h1><p>Pantau laporan sampah pesisir Anda.</p></div></div>
  <section class="stat-grid">
    <article><span class="stat-icon">R</span><div><small>Total Laporan</small><b><?= $total ?></b></div></article>
    <article><span class="stat-icon">V</span><div><small>Menunggu Verifikasi</small><b><?= $waiting ?></b></div></article>
    <article><span class="stat-icon">P</span><div><small>Sedang Diproses</small><b><?= $processing ?></b></div></article>
    <article><span class="stat-icon">S</span><div><small>Selesai</small><b><?= $done ?></b></div></article>
  </section>
  <section class="panel"><div class="panel-title"><h2>Laporan Terbaru</h2><a class="btn btn-primary" href="/PesisirCare/masyarakat/buat-laporan.php">Buat Laporan</a></div>
    <div class="table-wrap"><table><thead><tr><th>Nomor</th><th>Judul</th><th>Kategori</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach($recent as $r): ?><tr><td><?= e($r['nomor_laporan']) ?></td><td><?= e($r['judul']) ?></td><td><?= e($r['nama_kategori']) ?></td><td><span class="badge"><?= e($r['status']) ?></span></td><td><a href="/PesisirCare/masyarakat/detail-laporan.php?id=<?= $r['id'] ?>">Detail</a></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </section>
</main></div>
<?php require dirname(__DIR__).'/includes/footer.php'; ?>
