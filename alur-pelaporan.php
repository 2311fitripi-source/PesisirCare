<?php require __DIR__ . '/config/app.php'; require __DIR__ . '/includes/functions.php'; $pageTitle='Alur Pelaporan'; require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/navbar.php'; ?>
<main class="section">
  <div class="section-heading"><span>Alur Pelaporan</span><h1>Dari laporan hingga selesai</h1><p>Setiap tahap tercatat agar masyarakat dapat memantau perkembangan laporan.</p></div>
  <ol class="timeline">
    <li><div class="icon-box">1</div><b>Masyarakat membuat laporan</b><span>Kirim judul, kategori, lokasi, deskripsi, dan foto sampah.</span></li>
    <li><div class="icon-box">2</div><b>Administrator memverifikasi</b><span>Administrator menerima atau menolak laporan beserta alasan.</span></li>
    <li><div class="icon-box">3</div><b>Administrator menugaskan</b><span>Laporan yang diterima ditugaskan kepada petugas aktif.</span></li>
    <li><div class="icon-box">4</div><b>Petugas menangani</b><span>Status diperbarui dan bukti penanganan dapat dilampirkan.</span></li>
  </ol>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
