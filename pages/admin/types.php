<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try {
        if (post('action') === 'delete') {
            db()->prepare('DELETE FROM waste_types WHERE waste_type_id = ?')->execute([(int)post('id')]);
            flash('Waste type deleted.');
        } else {
            if (post('name') === '' || strlen(post('name')) > 50) throw new RuntimeException('Waste type name is required (max. 50 characters).');
            if (post('description') === '' || strlen(post('description')) > 255) throw new RuntimeException('A description is required (max. 255 characters).');
            db()->prepare('INSERT INTO waste_types (type_name, is_recyclable, description) VALUES (?, ?, ?)')->execute([post('name'), isset($_POST['recycle']) ? 1 : 0, post('description')]);
            flash('Waste type added.');
        }
    } catch (PDOException $ex) { flash($ex->getCode() === '23000' ? 'Failed: the name already exists, or this type is used by existing requests.' : 'A database error occurred.'); }   // PDOException turunan RuntimeException, jadi harus ditangkap lebih dulu
    catch (RuntimeException $ex) { flash($ex->getMessage()); }
    redirect('dashboard.php?page=types');
}
?>
<h3>Manage Waste Types</h3>
<form method="post" class="form"><?= csrf() ?>
  <label>New waste type <input name="name" required maxlength="50" /></label>
  <label>Description shown to customers <input name="description" required maxlength="255" placeholder="What it includes, with a few examples" /></label>
  <label class="chk"><input type="checkbox" name="recycle" /> Can be recycled or composted</label>
  <button class="btn btn-primary">Add</button>
</form>
<?= table(['Waste type', 'Recyclable', 'Description', 'Action'], array_map(
    fn($t) => [e($t['type_name']), $t['is_recyclable'] ? 'Yes' : 'No', e($t['description']), action_btn('delete', $t['waste_type_id'], 'Delete')],
    q('SELECT * FROM waste_types ORDER BY type_name'))) ?>
