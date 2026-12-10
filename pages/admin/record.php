<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)post('id'); $w = (float)str_replace(',', '.', post('weight'));
    try {
        if ($w <= 0 || $w > 100000) throw new RuntimeException('Weight must be greater than 0 kg.');
        $pdo = db();
        $pdo->beginTransaction();   // dua query harus berhasil bersamaan, atau dibatalkan semua
        $up = $pdo->prepare("UPDATE pickup_requests SET status = 'Collected' WHERE request_id = ? AND status = 'Approved'");
        $up->execute([$id]);
        if ($up->rowCount() !== 1) throw new RuntimeException('Request not found or not approved yet.');
        $pdo->prepare('INSERT INTO collection_records (request_id, weight_kg, recorded_by) VALUES (?, ?, ?)')->execute([$id, $w, $me['id']]);
        $pdo->commit();
        flash('Weight saved. Status is now Collected.');
    } catch (RuntimeException | PDOException $ex) {
        if (db()->inTransaction()) db()->rollBack();
        flash($ex instanceof PDOException ? 'A database error occurred.' : $ex->getMessage());
    }
    redirect('dashboard.php?page=record');
}
$rows = q("SELECT r.request_id, r.est_weight_kg, r.est_length_cm, r.est_width_cm, r.est_height_cm, u.name, t.type_name, s.pickup_date FROM pickup_requests r
           JOIN users u ON u.user_id = r.user_id JOIN waste_types t ON t.waste_type_id = r.waste_type_id
           JOIN pickup_schedules s ON s.schedule_id = r.schedule_id WHERE r.status = 'Approved' ORDER BY s.pickup_date");
?>
<h3>Record Waste Collection</h3>
<p class="muted">Enter the collected weight (kg) for approved requests.</p>
<?= table(['Customer', 'Type', 'Pickup date', 'Estimate', 'Actual weight (kg)'], array_map(fn($r) => [
    e($r['name']), e($r['type_name']), e($r['pickup_date']), estimate_text($r),
    '<form method="post" class="inline-form">' . csrf() . '<input type="hidden" name="id" value="' . (int)$r['request_id']
    . '"><input name="weight" type="number" min="0.1" step="0.1" required><button class="btn btn-primary btn-sm">Save</button></form>'], $rows)) ?>
