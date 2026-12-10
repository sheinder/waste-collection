<?php
require 'config.php';
require_login();
$me = user();
$menu = $me['role'] === 'admin'
    ? ['customers' => 'Manage Customer', 'types' => 'Manage Waste Types', 'requests' => 'Pickup Requests', 'record' => 'Record Collection', 'data' => 'Collection Data', 'accounts' => 'User Accounts', 'account' => 'My Account']
    : ['request' => 'Request Pickup', 'status' => 'Pickup Status', 'result' => 'Collection Result', 'history' => 'Collection History', 'account' => 'My Account'];
$icons = ['customers' => 'users', 'types' => 'recycle', 'requests' => 'inbox', 'record' => 'scale', 'data' => 'chart', 'accounts' => 'shield',
           'request' => 'send', 'status' => 'clock', 'result' => 'clipboard', 'history' => 'history', 'account' => 'user'];
$page = $_GET['page'] ?? '';
if (!isset($menu[$page])) $page = array_key_first($menu);     // daftar putih: hanya halaman milik role-nya
ob_start();
include __DIR__ . "/pages/{$me['role']}/$page.php";           // handler POST di dalam halaman bisa redirect sebelum HTML tampil
$content = ob_get_clean();
// Ringkasan angka (KPI) di atas konten
if ($me['role'] === 'admin') {
    $k = q("SELECT COALESCE(SUM(status = 'Pending'), 0) AS p, COALESCE(SUM(status = 'Approved'), 0) AS a FROM pickup_requests")[0];
    $kpis = [['Pending requests', (int)$k['p']], ['Awaiting collection', (int)$k['a']],
             ['Customers', (int)q("SELECT COUNT(*) AS c FROM users WHERE role = 'customer'")[0]['c']], ['Waste collected (kg)', number_format((float)impact()['sum']['total'], 1)]];
} else {
    $k = q("SELECT COUNT(*) AS t, COALESCE(SUM(status = 'Pending'), 0) AS p, COALESCE(SUM(status = 'Approved'), 0) AS a FROM pickup_requests WHERE user_id = ?", [$me['id']])[0];
    $kpis = [['Total requests', (int)$k['t']], ['Waiting approval', (int)$k['p']], ['Approved', (int)$k['a']], ['Collected (kg)', number_format((float)impact($me['id'])['sum']['total'], 1)]];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard - Waste Collection</title>
    <meta name="theme-color" content="#1f6b4a" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%231f6b4a'/%3E%3Cpath d='M7 17c0-5 3-8 10-9-1 6-4 9-10 9z' fill='none' stroke='white' stroke-width='1.6' stroke-linecap='round'/%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" /><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" /><link rel="stylesheet" href="app.css" />
</head>
<body>
  <header class="navbar">
    <a href="index.php" class="brand"><span class="logo"><i data-ico="leaf"></i></span> Waste Collection</a>
    <div class="nav-right">
      <span class="user"><span class="avatar"><?= e(strtoupper(substr($me['name'], 0, 2))) ?></span><?= e($me['name']) ?> (<?= e($me['role']) ?>)</span>
      <a class="btn btn-outline" href="logout.php">Logout</a>
    </div>
  </header>
  <div class="app container">
    <nav class="side" aria-label="Dashboard menu">
      <?php foreach ($menu as $k => $label): ?>
        <a href="dashboard.php?page=<?= e($k) ?>" class="<?= $k === $page ? 'active' : '' ?>"><i data-ico="<?= e($icons[$k] ?? 'leaf') ?>"></i><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <main class="content">
      <?php if ($m = flash()): ?><p class="msg" role="status"><?= e($m) ?></p><?php endif; ?>
      <div class="dash-head"><h2>Hello, <?= e(explode(' ', $me['name'])[0]) ?></h2><p class="muted"><?= $me['role'] === 'admin' ? 'Here is what needs your attention today.' : 'Request a pickup and track your waste here.' ?></p></div>
      <div class="kpis"><?php foreach ($kpis as $kp): ?><div class="kpi"><b><?= e($kp[1]) ?></b><span><?= e($kp[0]) ?></span></div><?php endforeach; ?></div>
      <?= $content ?>
    </main>
  </div>
  <script src="icons.js"></script><script>hydrateIcons();</script>
</body>
</html>
