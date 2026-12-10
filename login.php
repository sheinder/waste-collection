<?php
require 'config.php';
if (user()) redirect('dashboard.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // form dikirim dengan method POST
    check_csrf();
    $u = q('SELECT * FROM users WHERE username = ?', [post('username')])[0] ?? null;   // prepared statement
    if (!$u || !password_verify($_POST['password'] ?? '', $u['password_hash'])) $err = 'Incorrect username or password.';
    elseif (!$u['is_active']) $err = 'This account has been deactivated. Please contact support.';
    else {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$u['user_id'], 'name' => $u['name'], 'role' => $u['role']];
        redirect('dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Log in | Waste Collection</title>
    <meta name="theme-color" content="#1f6b4a" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%231f6b4a'/%3E%3Cpath d='M7 17c0-5 3-8 10-9-1 6-4 9-10 9z' fill='none' stroke='white' stroke-width='1.6' stroke-linecap='round'/%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" /><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" /><link rel="stylesheet" href="app.css" />
</head>
<body class="auth-body">
  <div class="auth">
    <aside class="auth-side">
      <a href="index.php" class="brand light"><span class="logo"><i data-ico="leaf"></i></span> Waste Collection</a>
      <div>
        <h2>Cleaner cities start at home.</h2>
        <ul class="checks">
          <li><i data-ico="check"></i>Request a pickup in under a minute</li>
          <li><i data-ico="check"></i>Follow every request from Pending to Collected</li>
          <li><i data-ico="check"></i>See how much of your waste is recycled</li>
        </ul>
      </div>
      <small>© 2026 Waste Collection</small>
    </aside>
    <main class="auth-main">
      <form method="post" class="auth-form"><?= csrf() ?>
        <a href="index.php" class="brand auth-brand"><span class="logo"><i data-ico="leaf"></i></span> Waste Collection</a>
        <h1>Log in</h1>
        <p class="muted">Welcome back. Enter your details to continue.</p>
        <label>Username <input name="username" autocomplete="username" required value="<?= e($_POST['username'] ?? '') ?>" /></label>
        <label>Password <input name="password" type="password" autocomplete="current-password" required /></label>
        <?php if ($err): ?><p class="err" role="alert"><?= e($err) ?></p><?php endif; ?>
        <button class="btn btn-primary">Log in</button>
        <p class="auth-alt">New here? <a href="register.php">Create an account</a></p>
      </form>
    </main>
  </div>
  <script src="icons.js"></script><script>hydrateIcons();</script>
</body>
</html>
