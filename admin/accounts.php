<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    db()->prepare('UPDATE users SET is_active = 1 - is_active WHERE user_id = ? AND user_id <> ?')->execute([(int)post('id'), $me['id']]);
    flash('Account status updated.');
    redirect('dashboard.php?page=accounts');
}
?>
<h3>Manage User Account</h3>
<?= table(['Name', 'Username', 'Role', 'Status', 'Action'], array_map(fn($u) => [
    e($u['name']), e($u['username']), e($u['role']), $u['is_active'] ? 'Active' : 'Inactive',
    (int)$u['user_id'] === $me['id'] ? '-' : action_btn('toggle', $u['user_id'], $u['is_active'] ? 'Deactivate' : 'Activate')],
    q('SELECT * FROM users ORDER BY role, name'))) ?>
