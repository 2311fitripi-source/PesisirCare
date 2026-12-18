<?php
require __DIR__.'/config/app.php';
require __DIR__.'/config/database.php';
require __DIR__.'/includes/functions.php';
require __DIR__.'/includes/auth.php';
require __DIR__.'/includes/csrf.php';
$user=require_login();

if (isset($_GET['read'])) {
    $notificationId=(int)$_GET['read'];
    $readStmt=$pdo->prepare("SELECT report_id FROM notifications WHERE id=? AND user_id=?");
    $readStmt->execute([$notificationId,$user['id']]);
    $reportId=$readStmt->fetchColumn();
    if ($reportId !== false) {
        $pdo->prepare("UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?")->execute([$notificationId,$user['id']]);
        if ($reportId) {
            header('Location: '.BASE_URL.'/masyarakat/detail-laporan.php?id='.(int)$reportId);
            exit;
        }
    }
    header('Location: '.BASE_URL.'/notifikasi.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$user['id']]);
    header('Location: '.BASE_URL.'/notifikasi.php');
    exit;
}

$filter=$_GET['filter'] ?? 'all';
if (!in_array($filter,['all','unread','read'],true)) $filter='all';
$sql="SELECT n.*,r.nomor_laporan,r.judul report_title
      FROM notifications n
      LEFT JOIN reports r ON r.id=n.report_id
      WHERE n.user_id=?";
$params=[$user['id']];
if ($filter==='unread') { $sql.=" AND n.is_read=0"; }
if ($filter==='read') { $sql.=" AND n.is_read=1"; }
$sql.=" ORDER BY n.created_at DESC";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$notifications=$stmt->fetchAll();
$pageTitle='Notifikasi';
require __DIR__.'/includes/header.php';
?>
<div class="dashboard-shell notification-dashboard-shell">
  <?php require __DIR__.'/includes/sidebar.php'; ?>
  <main class="notification-main">
    <div class="notification-heading">
      <div><span class="notification-eyebrow">Pusat Informasi</span><h1>Notifikasi</h1><p>Pantau perkembangan laporan PesisirCare Anda.</p></div>
      <form method="post"><?=csrf_field()?><button class="btn btn-primary" <?= empty($notifications) ? 'disabled' : '' ?>>Tandai semua dibaca</button></form>
    </div>
    <div class="notification-toolbar" aria-label="Filter notifikasi">
      <a class="<?= $filter==='all'?'active':'' ?>" href="<?=BASE_URL?>/notifikasi.php?filter=all">Semua</a>
      <a class="<?= $filter==='unread'?'active':'' ?>" href="<?=BASE_URL?>/notifikasi.php?filter=unread">Belum Dibaca</a>
      <a class="<?= $filter==='read'?'active':'' ?>" href="<?=BASE_URL?>/notifikasi.php?filter=read">Sudah Dibaca</a>
    </div>
    <?php if (!$notifications): ?>
      <section class="notification-empty"><div class="empty-icon">🔔</div><h2>Belum ada notifikasi</h2><p>Notifikasi perkembangan laporan akan tampil di sini.</p></section>
    <?php else: ?>
      <div class="notification-list">
      <?php foreach ($notifications as $n): ?>
        <?php $detail = $n['report_id'] ? true : false; ?>
        <?php
          $icon='●';
          $title=strtolower($n['judul']);
          if(str_contains($title,'ditolak')) $icon='!';
          elseif(str_contains($title,'selesai')) $icon='✓';
          elseif(str_contains($title,'ditugaskan')) $icon='→';
          elseif(str_contains($title,'menangani') || str_contains($title,'penanganan')) $icon='◆';
          elseif(str_contains($title,'verifikasi') || str_contains($title,'diverifikasi') || str_contains($title,'diterima')) $icon='✓';
          elseif(str_contains($title,'dikirim')) $icon='+';
        ?>
        <?php if ($detail): ?><a class="notification-item <?= !$n['is_read']?'unread':'' ?>" href="<?=BASE_URL?>/notifikasi.php?read=<?=(int)$n['id']?>"><?php else:?><article class="notification-item <?= !$n['is_read']?'unread':'' ?>"><?php endif; ?>
          <div class="notification-icon" aria-hidden="true"><?=e($icon)?></div>
          <div class="notification-content">
            <div class="notification-title-row"><h2><?=e($n['judul'])?></h2><span><?= $n['is_read']?'Sudah dibaca':'Belum dibaca' ?></span></div>
            <p><?=e($n['pesan'])?></p>
            <?php if ($n['report_id']): ?><small><?=e($n['nomor_laporan'] ?: ('Laporan #'.$n['report_id']))?><?= $n['report_title'] ? ' · '.e($n['report_title']) : '' ?></small><?php endif; ?>
            <time datetime="<?=e($n['created_at'])?>"><?=e(date('d M Y, H:i',strtotime($n['created_at'])))?></time>
          </div>
        <?php if ($detail): ?></a><?php else:?></article><?php endif; ?>
      <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
