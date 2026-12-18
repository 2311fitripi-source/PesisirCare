<?php
$pageTitle = $pageTitle ?? 'PesisirCare';
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$isDashboardRoute = str_contains($requestPath, '/admin/') ||
    str_contains($requestPath, '/petugas/') ||
    str_contains($requestPath, '/masyarakat/') ||
    str_ends_with($requestPath, '/notifikasi.php');
$isDashboardBody = $isDashboardRoute && isset($_SESSION['user']['role']) &&
    in_array($_SESSION['user']['role'], ['administrator', 'petugas', 'masyarakat'], true);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> - PesisirCare</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=display" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=20261217-logo1">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/brand.css?v=20261217-logo2">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css?v=20261223">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/responsive.css?v=20261221">
  <?php if ($isDashboardBody): ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard-layout.css?v=20261217-2">
  <?php endif; ?>
  <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/images/pesisircare-icon.png?v=20261217-logo2">
  <script src="<?= BASE_URL ?>/assets/js/main.js?v=20261221" defer></script>
</head>
<body class="<?= $isDashboardBody ? 'app-dashboard-body' : '' ?>">
