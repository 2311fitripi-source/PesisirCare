<header class="public-header">
  <a class="brand" href="<?= BASE_URL ?>/index.php#beranda"><img class="brand-logo" src="<?= BASE_URL ?>/assets/images/pesisircare-icon.png" alt=""><strong>PesisirCare</strong></a>
  <button class="menu-toggle" type="button" aria-label="Menu" aria-expanded="false">☰</button>
  <nav>
    <a class="nav-link active" href="#beranda" data-section="beranda">Beranda</a>
    <a class="nav-link" href="#tentang" data-section="tentang">Tentang</a>
    <a class="nav-link" href="#alur" data-section="alur">Alur Pelaporan</a>
    <a class="nav-link" href="#statistik" data-section="statistik">Statistik</a>
  </nav>
  <div class="nav-actions">
    <?php if (!empty($_SESSION['user'])): ?>
      <a href="<?= BASE_URL ?>/notifikasi.php">Notifikasi</a>
      <a class="btn btn-outline" href="<?= BASE_URL ?>/logout.php">Keluar</a>
    <?php else: ?>
      <a class="btn btn-outline" href="<?= BASE_URL ?>/login.php">Masuk</a>
      <a class="btn btn-primary" href="<?= BASE_URL ?>/register.php">Daftar</a>
    <?php endif; ?>
  </div>
</header>
