<?php
$types = q('SELECT * FROM waste_types ORDER BY type_name');
$dates = q('SELECT * FROM pickup_schedules WHERE pickup_date >= CURDATE() ORDER BY pickup_date');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $t = (int)post('waste_type_id'); $s = (int)post('schedule_id'); $n = post('notes');
    $w = (float)str_replace(',', '.', post('est_weight'));
    $dim = [post('est_length'), post('est_width'), post('est_height')];
    $filled = count(array_filter($dim, fn($d) => $d !== ''));
    // dimensi boleh kosong, tetapi jika diisi ketiganya harus angka 1-1000 cm
    $dimOk = $filled === 0 || ($filled === 3 && !array_filter($dim, fn($d) => !ctype_digit($d) || (int)$d < 1 || (int)$d > 1000));
    // validasi di sisi server: jenis & jadwal harus benar-benar ada di database
    if (in_array($t, array_column($types, 'waste_type_id')) && in_array($s, array_column($dates, 'schedule_id')) && strlen($n) <= 500 && $w >= 0.1 && $w <= 1000 && $dimOk) {
        db()->prepare('INSERT INTO pickup_requests (user_id, waste_type_id, schedule_id, est_weight_kg, est_length_cm, est_width_cm, est_height_cm, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$me['id'], $t, $s, round($w, 1), $filled ? (int)$dim[0] : null, $filled ? (int)$dim[1] : null, $filled ? (int)$dim[2] : null, $n ?: null]);
        flash('Request submitted. Track it under Pickup Status.');
        redirect('dashboard.php?page=status');
    }
    flash('Invalid data. Please check the waste type, date, weight estimate (0.1-1000 kg) and dimensions (enter all three, or leave them empty).');
    redirect('dashboard.php?page=request');
}
?>
<h3>Request Waste Pickup</h3>
<p class="muted">Available pickup dates: <?= $dates ? e(implode(', ', array_column($dates, 'pickup_date'))) : 'none yet' ?></p>
<form method="post" class="form wide"><?= csrf() ?>
  <label>Waste type
    <select name="waste_type_id" id="typeSel" required><option value="" data-desc="">Select a type</option>
      <?php foreach ($types as $t): ?><option value="<?= (int)$t['waste_type_id'] ?>" data-desc="<?= e($t['description']) ?>"><?= e($t['type_name']) ?></option><?php endforeach; ?>
    </select></label>
  <p id="typeHint" class="type-hint"></p>
  <label>Pickup date
    <select name="schedule_id" required><option value="">Select a date</option>
      <?php foreach ($dates as $d): ?><option value="<?= (int)$d['schedule_id'] ?>"><?= e($d['pickup_date']) ?></option><?php endforeach; ?>
    </select></label>
  <fieldset class="est">
    <legend>Size estimate <span class="muted">(a rough guess is fine)</span></legend>
    <div class="chips-row">Quick estimate:
      <button type="button" class="chip" data-w="3" data-l="40" data-wd="30" data-h="20">Small bag</button>
      <button type="button" class="chip" data-w="10" data-l="60" data-wd="40" data-h="40">Large bag</button>
      <button type="button" class="chip" data-w="8" data-l="50" data-wd="40" data-h="40">Box</button>
      <button type="button" class="chip" data-w="40" data-l="150" data-wd="80" data-h="60">Bulky item</button>
    </div>
    <label>Estimated weight (kg) <input name="est_weight" type="number" step="0.1" min="0.1" max="1000" required /></label>
    <div class="row3">
      <label>Length (cm) <input name="est_length" type="number" min="1" max="1000" /></label>
      <label>Width (cm) <input name="est_width" type="number" min="1" max="1000" /></label>
      <label>Height (cm) <input name="est_height" type="number" min="1" max="1000" /></label>
    </div>
    <p id="volHint" class="vol-hint">Enter length, width and height to see the estimated volume (optional).</p>
  </fieldset>
  <label>Notes or special requests (optional)<textarea name="notes" rows="3" maxlength="500"></textarea></label>
  <button class="btn btn-primary">Submit request</button>
</form>

<h3>Waste type guide</h3>
<div class="guide">
  <?php foreach ($types as $t): ?>
    <article class="guide-card">
      <div class="guide-top"><b><?= e($t['type_name']) ?></b><span class="tag <?= $t['is_recyclable'] ? 'g' : 'n' ?>"><?= $t['is_recyclable'] ? 'Recyclable / compostable' : 'Not recyclable' ?></span></div>
      <p><?= e($t['description'] ?: 'No description yet.') ?></p>
    </article>
  <?php endforeach; ?>
</div>
<script>
(() => {
  const q = s => document.querySelector(s);
  const sel = q('#typeSel'), hint = q('#typeHint'), vol = q('#volHint');
  const W = q('[name=est_weight]'), L = q('[name=est_length]'), Wd = q('[name=est_width]'), H = q('[name=est_height]');
  sel.addEventListener('change', () => { hint.textContent = sel.selectedOptions[0].dataset.desc || ''; });
  const calc = () => {
    if (!(L.value && Wd.value && H.value)) { vol.textContent = 'Enter length, width and height to see the estimated volume (optional).'; return; }
    const litres = (L.value * Wd.value * H.value) / 1000;
    vol.textContent = 'Estimated volume: about ' + Math.round(litres) + ' L (' + (litres / 1000).toFixed(2) + ' m³)';
  };
  [L, Wd, H].forEach(i => i.addEventListener('input', calc));
  document.querySelectorAll('.chip').forEach(b => b.addEventListener('click', () => { W.value = b.dataset.w; L.value = b.dataset.l; Wd.value = b.dataset.wd; H.value = b.dataset.h; calc(); }));
})();
</script>
