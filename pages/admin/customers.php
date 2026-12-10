<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try {
        if (post('action') === 'delete') {
            db()->prepare("DELETE FROM users WHERE user_id = ? AND role = 'customer'")->execute([(int)post('id')]);
            flash('Customer deleted.');
        } else {
            $pass = (string)($_POST['password'] ?? '');
            if (post('name') === '' || post('username') === '' || post('area') === '' || strlen($pass) < 6)
                throw new RuntimeException('All fields are required and the password must be at least 6 characters.');
            $areaId = q('SELECT area_id FROM areas WHERE area_name = ?', [post('area')])[0]['area_id'] ?? null;   // cari wilayah, buat jika belum ada
            if (!$areaId) { db()->prepare('INSERT INTO areas (area_name) VALUES (?)')->execute([post('area')]); $areaId = db()->lastInsertId(); }
            db()->prepare("INSERT INTO users (name, username, password_hash, role, address, area_id) VALUES (?, ?, ?, 'customer', ?, ?)")
                ->execute([post('name'), post('username'), password_hash($pass, PASSWORD_DEFAULT), post('address'), $areaId]);
            flash('Customer added.');
        }
    } catch (PDOException $ex) { flash($ex->getCode() === '23000' ? 'Failed: the username is already taken, or this customer already has requests (deactivate them under User Accounts).' : 'A database error occurred.'); }   // PDOException turunan RuntimeException, jadi harus ditangkap lebih dulu
    catch (RuntimeException $ex) { flash($ex->getMessage()); }
    redirect('dashboard.php?page=customers');
}
$rows = q("SELECT u.*, a.area_name FROM users u LEFT JOIN areas a ON a.area_id = u.area_id WHERE u.role = 'customer' ORDER BY u.name");
?>
<h3>Manage Customer</h3>
<form method="post" class="form"><?= csrf() ?>
  <label>Full name <input name="name" required /></label>
  <label>Username <input name="username" required /></label>
  <label>Password (min. 6 characters) <input name="password" type="password" required /></label>
  <label>Address <input name="address" required /></label>
  <label>Area (neighborhood) <input name="area" required /></label>
  <button class="btn btn-primary">Add customer</button>
</form>
<?= table(['Name', 'Username', 'Address', 'Area', 'Action'], array_map(
    fn($u) => [e($u['name']), e($u['username']), e($u['address']), e($u['area_name'] ?? '-'), action_btn('delete', $u['user_id'], 'Delete')], $rows)) ?>
