<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $a = post('action'); $id = (int)post('id');
    try {
        if ($a === 'approve' || $a === 'reject') {
            db()->prepare("UPDATE pickup_requests SET status = ? WHERE request_id = ? AND status = 'Pending'")->execute([$a === 'approve' ? 'Approved' : 'Rejected', $id]);
            flash('Request status updated.');
        } elseif ($a === 'add_date') {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', post('date')) || post('date') < date('Y-m-d')) throw new RuntimeException('Invalid date.');
            db()->prepare('INSERT INTO pickup_schedules (pickup_date) VALUES (?)')->execute([post('date')]);
            flash('Date added.');
        } elseif ($a === 'del_date') {
            db()->prepare('DELETE FROM pickup_schedules WHERE schedule_id = ?')->execute([$id]);
            flash('Date deleted.');
        }
    } catch (PDOException $ex) { flash($ex->getCode() === '23000' ? 'Failed: the date already exists or is used by a request.' : 'A database error occurred.'); }   // PDOException turunan RuntimeException, jadi harus ditangkap lebih dulu
    catch (RuntimeException $ex) { flash($ex->getMessage()); }
    redirect('dashboard.php?page=requests');
}
$filter = $_GET['status'] ?? '';
if (!in_array($filter, ['Pending', 'Approved', 'Rejected', 'Collected'], true)) $filter = '';   // hanya nilai yang dikenal
$reqs = q('SELECT r.request_id, r.status, r.notes, r.est_weight_kg, r.est_length_cm, r.est_width_cm, r.est_height_cm, u.name, t.type_name, s.pickup_date
           FROM pickup_requests r JOIN users u ON u.user_id = r.user_id
           JOIN waste_types t ON t.waste_type_id = r.waste_type_id JOIN pickup_schedules s ON s.schedule_id = r.schedule_id' . ($filter ? ' WHERE r.status = ?' : '') . '
           ORDER BY r.created_at DESC, r.request_id DESC', $filter ? [$filter] : []);
?>
<h3>Manage Pickup Request</h3>
<div class="tabs"><?php foreach (['' => 'All', 'Pending' => 'Pending', 'Approved' => 'Approved', 'Collected' => 'Collected', 'Rejected' => 'Rejected'] as $k => $l): ?><a class="tab <?= $k === $filter ? 'active' : '' ?>" href="dashboard.php?page=requests<?= $k ? '&status=' . $k : '' ?>"><?= e($l) ?></a><?php endforeach; ?></div>
<?= table(['Customer', 'Type', 'Pickup date', 'Estimate', 'Notes', 'Status', 'Action'], array_map(fn($r) => [
    e($r['name']), e($r['type_name']), e($r['pickup_date']), estimate_text($r), e($r['notes'] ?? '-'), badge($r['status']),
    $r['status'] === 'Pending' ? action_btn('approve', $r['request_id'], 'Approve', 'btn-primary') . action_btn('reject', $r['request_id'], 'Reject') : '-'], $reqs)) ?>
<h3>Manage Pickup Schedule</h3>
<form method="post" class="inline"><?= csrf() ?><input type="hidden" name="action" value="add_date" />
  <label>New date <input type="date" name="date" min="<?= date('Y-m-d') ?>" required /></label>
  <button class="btn btn-primary">Add date</button>
</form>
<?= table(['Date', 'Action'], array_map(fn($s) => [e($s['pickup_date']), action_btn('del_date', $s['schedule_id'], 'Delete')],
    q('SELECT * FROM pickup_schedules ORDER BY pickup_date'))) ?>
