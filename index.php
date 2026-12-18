<?php
require __DIR__ . '/config/app.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
$totalReports = (int)$pdo->query('SELECT COUNT(*) FROM reports')->fetchColumn();
$waitingReports = (int)$pdo->query("SELECT COUNT(*) FROM reports WHERE status = 'Menunggu Verifikasi'")->fetchColumn();
$completedReports = (int)$pdo->query("SELECT COUNT(*) FROM reports WHERE status = 'Selesai'")->fetchColumn();
$processingReports = (int)$pdo->query("SELECT COUNT(*) FROM reports WHERE status IN ('Diterima','Ditugaskan','Dalam Penanganan')")->fetchColumn();
$reportAction = empty($_SESSION['user'])
    ? BASE_URL . '/login.php'
    : (($_SESSION['user']['role'] ?? '') === 'masyarakat' ? BASE_URL . '/masyarakat/buat-laporan.php' : BASE_URL . '/' . (($_SESSION['user']['role'] === 'petugas') ? 'petugas/dashboard.php' : 'admin/dashboard.php'));
$pageTitle = 'Beranda';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
  <section class="home-hero" id="beranda" aria-label="PesisirCare">
    <picture class="home-hero-picture">
      <source srcset="<?= BASE_URL ?>/assets/images/beach-cleanup-optimized.webp" type="image/webp">
      <img class="home-hero-art" src="<?= BASE_URL ?>/assets/images/beach-cleanup.png" alt="Ilustrasi relawan membersihkan sampah di kawasan pantai">
    </picture>
    <div class="home-hero-shade"></div>
    <div class="home-hero-content">
      <span class="home-kicker">Sistem Pelaporan Sampah di Kawasan Pesisir</span>
      <h1>Jaga Kebersihan Pesisir Bersama PesisirCare</h1>
      <p>Laporkan temuan sampah di kawasan pesisir, pantau proses penanganannya, dan bantu mewujudkan lingkungan pantai yang lebih bersih dan lestari.</p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= e($reportAction) ?>">Laporkan Sekarang</a>
        <a class="btn btn-outline" href="#alur">Pelajari Sistem</a>
      </div>
    </div>
  </section>
  <section class="section home-about" id="tentang">
    <div class="section-heading">
      <span>Tentang PesisirCare</span>
      <h2>Laporan sederhana untuk pesisir yang lebih lestari</h2>
    </div>
    <p class="about-description">PesisirCare menghubungkan masyarakat, administrator, dan petugas dalam satu proses pelaporan sampah kawasan pesisir yang terstruktur, transparan, dan dapat dipantau.</p>
    <div class="about-advantages" aria-label="Keunggulan PesisirCare">
      <article><b>✓</b><h3>Terpantau</h3><p>Status laporan dapat diikuti dari pengiriman hingga selesai.</p></article>
      <article><b>✓</b><h3>Tertata</h3><p>Verifikasi, penugasan, dan penanganan memiliki alur jelas.</p></article>
      <article><b>✓</b><h3>Kolaboratif</h3><p>Masyarakat dan petugas terhubung melalui administrator.</p></article>
      <article><b>✓</b><h3>Terbukti</h3><p>Riwayat dan bukti penanganan tersimpan dalam sistem.</p></article>
    </div>
  </section>
  <section class="section home-flow" id="alur">
    <div class="section-heading"><span>Cara Kerja</span><h2>Pelaporan sederhana, penanganan terukur</h2><p>Satu alur transparan untuk masyarakat, administrator, dan petugas lapangan.</p></div>
    <div class="feature-grid">
      <article><b>1</b><h3>Buat Laporan</h3><p>Unggah foto dan informasi lokasi temuan sampah.</p></article>
      <article><b>2</b><h3>Verifikasi</h3><p>Administrator memeriksa dan memutuskan kelayakan laporan.</p></article>
      <article><b>3</b><h3>Penugasan</h3><p>Laporan diteruskan kepada petugas yang sesuai.</p></article>
      <article><b>4</b><h3>Penanganan</h3><p>Petugas memperbarui status dan mengunggah bukti.</p></article>
    </div>
  </section>
  <section class="stats-band" id="statistik">
    <div class="section"><div class="section-heading"><span>Data Sistem</span><h2>Ringkasan laporan PesisirCare</h2><p>Angka diperbarui langsung dari database aplikasi.</p></div>
      <div class="home-stat-grid">
        <article><div class="home-stat-icon">01</div><div><span>Total Laporan</span><b><?= number_format($totalReports) ?></b></div></article>
        <article><div class="home-stat-icon">02</div><div><span>Menunggu Verifikasi</span><b><?= number_format($waitingReports) ?></b></div></article>
        <article><div class="home-stat-icon">03</div><div><span>Sedang Diproses</span><b><?= number_format($processingReports) ?></b></div></article>
        <article><div class="home-stat-icon">04</div><div><span>Laporan Selesai</span><b><?= number_format($completedReports) ?></b></div></article>
      </div>
      <?php $chartMax=max(1,$totalReports,$waitingReports,$processingReports,$completedReports); ?>
      <div class="home-stat-chart" aria-label="Grafik ringkasan laporan">
        <div><span>Total</span><i style="width:<?= round($totalReports/$chartMax*100) ?>%"></i><b><?= number_format($totalReports) ?></b></div>
        <div><span>Verifikasi</span><i style="width:<?= round($waitingReports/$chartMax*100) ?>%"></i><b><?= number_format($waitingReports) ?></b></div>
        <div><span>Diproses</span><i style="width:<?= round($processingReports/$chartMax*100) ?>%"></i><b><?= number_format($processingReports) ?></b></div>
        <div><span>Selesai</span><i style="width:<?= round($completedReports/$chartMax*100) ?>%"></i><b><?= number_format($completedReports) ?></b></div>
      </div>
    </div>
  </section>
  <section class="cta-band"><h2>Mulai berpartisipasi menjaga pesisir</h2><p>Laporkan temuan sampah dan ikuti perkembangan penanganannya.</p><a class="btn" style="background:#fff;color:var(--primary)" href="<?= BASE_URL ?>/register.php">Buat Akun Masyarakat</a></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
