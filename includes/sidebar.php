<?php
$role = $role ?? ($_SESSION['user']['role'] ?? 'masyarakat');
$base = BASE_URL . '/';
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$menuIcons = [
  'dashboard' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>',
  'report' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>',
  'history' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l3 2"/></svg>',
  'bell' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>',
  'profile' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>',
  'logout' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M14 3h7v18h-7"/></svg>'
];
$unreadCount = 0;
if (!empty($_SESSION['user']['id']) && isset($pdo)) {
    $countStmt=$pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
    $countStmt->execute([(int)$_SESSION['user']['id']]);
    $unreadCount=(int)$countStmt->fetchColumn();
}
?>
<div class="backdrop" data-close-drawer></div>
<aside class="sidebar">
  <button class="sidebar-close" type="button" aria-label="Tutup menu" data-close-drawer>×</button>
  <a class="brand sidebar-brand" href="<?= $base ?>index.php"><img class="brand-logo" src="<?= $base ?>assets/images/pesisircare-icon.png" alt=""><strong>PesisirCare</strong></a>
  <?php if ($role === 'masyarakat'): ?>
    <?php
      $communityMenu=[
        'Dashboard'=>[$base.'masyarakat/dashboard.php','dashboard'],
        'Buat Laporan'=>[$base.'masyarakat/buat-laporan.php','report'],
        'Riwayat Laporan'=>[$base.'masyarakat/riwayat.php','history'],
        'Notifikasi'=>[$base.'notifikasi.php','bell'],
        'Profil'=>[$base.'masyarakat/profil.php','profile']
      ];
      foreach($communityMenu as $label=>$item){
        $active = str_contains($currentPath,$item[0]);
        echo '<a class="'.($active?'active':'').'" href="'.e($item[0]).'" aria-current="'.($active?'page':'false').'"><span class="sidebar-menu-icon">'.$menuIcons[$item[1]].'</span><span>'.$label.'</span>'.($label==='Notifikasi'&&$unreadCount?'<span class="sidebar-badge">'.($unreadCount>99?'99+':$unreadCount).'</span>':'').'</a>';
      }
    ?>
  <?php elseif ($role === 'petugas'): ?>
    <?php foreach([
      'Dashboard'=>[$base.'petugas/dashboard.php','dashboard'],
      'Tugas Penanganan'=>[$base.'petugas/daftar-tugas.php','report'],
      'Riwayat Tugas'=>[$base.'petugas/riwayat-tugas.php','history'],
      'Notifikasi'=>[$base.'notifikasi.php','bell'],
      'Profil'=>[$base.'petugas/profil.php','profile']
    ] as $label=>$item): ?>
      <a class="<?= str_contains($currentPath,$item[0])?'active':'' ?>" href="<?= $item[0] ?>" aria-current="<?= str_contains($currentPath,$item[0])?'page':'false' ?>"><span class="sidebar-menu-icon"><?= $menuIcons[$item[1]] ?></span><span><?= $label ?></span></a>
    <?php endforeach; ?>
  <?php else: ?>
    <?php foreach([
      'Dashboard'=>[$base.'admin/dashboard.php','dashboard'],
      'Data Laporan'=>[$base.'admin/data-laporan.php','report'],
      'Penugasan'=>[$base.'admin/penugasan.php','report'],
      'Masyarakat'=>[$base.'admin/data-masyarakat.php','profile'],
      'Petugas'=>[$base.'admin/data-petugas.php','profile'],
      'Kategori'=>[$base.'admin/kategori.php','report'],
      'Rekapitulasi'=>[$base.'admin/rekap-laporan.php','history'],
      'Notifikasi'=>[$base.'notifikasi.php','bell'],
      'Profil'=>[$base.'admin/profil.php','profile']
    ] as $label=>$item): ?>
      <a class="<?= str_contains($currentPath,$item[0])?'active':'' ?>" href="<?= $item[0] ?>" aria-current="<?= str_contains($currentPath,$item[0])?'page':'false' ?>"><span class="sidebar-menu-icon"><?= $menuIcons[$item[1]] ?></span><span><?= $label ?></span></a>
    <?php endforeach; ?>
  <?php endif; ?>
  <a class="sidebar-logout" href="<?= $base ?>logout.php"><span class="sidebar-menu-icon"><?= $menuIcons['logout'] ?></span><span>Keluar</span></a>
</aside>
