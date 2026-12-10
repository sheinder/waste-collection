<?php
// Halaman akun, dipakai bersama oleh Customer dan Admin
$row = q('SELECT u.*, a.area_name FROM users u LEFT JOIN areas a ON a.area_id = u.area_id WHERE u.user_id = ?', [$me['id']])[0];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try {
        if (post('action') === 'password') {
            $new = (string)($_POST['new_password'] ?? '');
            if (!password_verify((string)($_POST['current_password'] ?? ''), $row['password_hash'])) throw new RuntimeException('Your current password is incorrect.');
            if (strlen($new) < 6) throw new RuntimeException('The new password must be at least 6 characters.');
            if ($new !== (string)($_POST['confirm_password'] ?? '')) throw new RuntimeException('The new passwords do not match.');
            db()->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $me['id']]);
            session_regenerate_id(true);
            flash('Password updated.');
        } else {
            if (post('name') === '') throw new RuntimeException('Full name is required.');
            if ($me['role'] === 'customer') {
                if (post('address') === '' || post('area') === '') throw new RuntimeException('Address and area are required.');
                db()->prepare('UPDATE users SET name = ?, address = ?, area_id = ? WHERE user_id = ?')
                    ->execute([post('name'), post('address'), find_or_create_area(post('area')), $me['id']]);
            } else {
                db()->prepare('UPDATE users SET name = ? WHERE user_id = ?')->execute([post('name'), $me['id']]);
            }
            $_SESSION['user']['name'] = post('name');
            flash('Profile updated.');
        }
    } catch (PDOException $ex) { flash('A database error occurred.'); }   // PDOException ditangkap lebih dulu (turunan RuntimeException)
    catch (RuntimeException $ex) { flash($ex->getMessage()); }
    redirect('dashboard.php?page=account');
}
?>
<h3>My Account</h3>
<form method="post" class="form"><?= csrf() ?><input type="hidden" name="action" value="profile" />
  <label>Username <input value="<?= e($row['username']) ?>" disabled /></label>
  <label>Full name <input name="name" required value="<?= e($row['name']) ?>" /></label>
  <?php if ($me['role'] === 'customer'): ?>
    <label>Address <input name="address" required value="<?= e($row['address']) ?>" /></label>
    <label>Area (neighborhood) <input name="area" required value="<?= e($row['area_name'] ?? '') ?>" /></label>
  <?php endif; ?>
  <button class="btn btn-primary">Save profile</button>
</form>
<h3>Change Password</h3>
<form method="post" class="form"><?= csrf() ?><input type="hidden" name="action" value="password" />
  <label>Current password <input name="current_password" type="password" autocomplete="current-password" required /></label>
  <label>New password (min. 6 characters) <input name="new_password" type="password" autocomplete="new-password" minlength="6" required /></label>
  <label>Confirm new password <input name="confirm_password" type="password" autocomplete="new-password" minlength="6" required /></label>
  <button class="btn btn-primary">Update password</button>
</form>
