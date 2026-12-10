<?php
require 'config.php';
if (user()) redirect('dashboard.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = post('name'); $uname = post('username'); $addr = post('address'); $area = post('area');
    $pass = (string)($_POST['password'] ?? ''); $pass2 = (string)($_POST['password2'] ?? '');
    if ($name === '' || $uname === '' || $addr === '' || $area === '') $err = 'Please fill in all fields.';
    elseif (!preg_match('/^[A-Za-z0-9_.]{3,30}$/', $uname)) $err = 'Username must be 3-30 characters: letters, numbers, dot or underscore.';
    elseif (strlen($pass) < 6) $err = 'Password must be at least 6 characters.';
    elseif ($pass !== $pass2) $err = 'Passwords do not match.';
    else {
        try {
            db()->prepare("INSERT INTO users (name, username, password_hash, role, address, area_id) VALUES (?, ?, ?, 'customer', ?, ?)")   // role selalu customer
                ->execute([$name, $uname, password_hash($pass, PASSWORD_DEFAULT), $addr, find_or_create_area($area)]);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int)db()->lastInsertId(), 'name' => $name, 'role' => 'customer'];
            flash('Welcome, ' . $name . '! Your account is ready.');
            redirect('dashboard.php');
        } catch (PDOException $ex) {
            $err = $ex->getCode() === '23000' ? 'That username is already taken.' : 'Something went wrong. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Create account | Waste Collection</title>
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
        <h1>Create your account</h1>
        <p class="muted">Sign up to request pickups and track your waste.</p>
        <label>Full name <input name="name" autocomplete="name" required value="<?= e($_POST['name'] ?? '') ?>" /></label>
        <label>Username <input name="username" autocomplete="username" required value="<?= e($_POST['username'] ?? '') ?>" /></label>
        <div class="row2">
          <label>Password <input name="password" type="password" autocomplete="new-password" minlength="6" required /></label>
          <label>Confirm password <input name="password2" type="password" autocomplete="new-password" minlength="6" required /></label>
        </div>
        <label>Address <input name="address" autocomplete="street-address" required value="<?= e($_POST['address'] ?? '') ?>" /></label>
        <label>Area (neighborhood) <input name="area" required value="<?= e($_POST['area'] ?? '') ?>" /></label>
        <?php if ($err): ?><p class="err" role="alert"><?= e($err) ?></p><?php endif; ?>
        <button class="btn btn-primary">Create account</button>
        <p class="auth-alt">Already have an account? <a href="login.php">Log in</a></p>
      </form>
    </main>
  </div>
  <script src="icons.js"></script><script>hydrateIcons();</script>
</body>
</html>
