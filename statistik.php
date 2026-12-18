<?php
require __DIR__ . '/config/app.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';

$total = (int)$pdo->query('SELECT COUNT(*) FROM reports')->fetchColumn();
$processing = (int)$pdo->query("SELECT COUNT(*) FROM reports WHERE status IN ('Diterima','Ditugaskan','Dalam Penanganan')")->fetchColumn();
$completed = (int)$pdo->query("SELECT COUNT(*) FROM reports WHERE status = 'Selesai'")->fetchColumn();
$waiting = (int)$pdo->query("SELECT COUNT(*) FROM reports WHERE status = 'Menunggu Verifikasi'")->fetchColumn();

$pageTitle = 'Statistik';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
  <section class="section">
    <div class="section-heading"><span>Statistik Sistem</span><h1>Ringkasan laporan PesisirCare</h1><p>Data diperbarui langsung dari database aplikasi.</p></div>
    <div class="public-stats">
      <article><b><?= number_format($total) ?></b><span>Total laporan</span></article>
      <article><b><?= number_format($waiting) ?></b><span>Menunggu verifikasi</span></article>
      <article><b><?= number_format($processing) ?></b><span>Laporan diproses</span></article>
      <article><b><?= number_format($completed) ?></b><span>Laporan selesai</span></article>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
