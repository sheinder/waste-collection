<h3>View Collection Data</h3>
<?= table(['Customer', 'Type', 'Date', 'Weight (kg)'], array_map(
    fn($r) => [e($r['name']), e($r['type_name']), e($r['d']), e($r['weight_kg'])],
    q('SELECT u.name, t.type_name, DATE(c.recorded_at) AS d, c.weight_kg FROM collection_records c
       JOIN pickup_requests r ON r.request_id = c.request_id JOIN users u ON u.user_id = r.user_id
       JOIN waste_types t ON t.waste_type_id = r.waste_type_id ORDER BY c.recorded_at DESC'))) ?>
<div class="inline">
  <a class="btn btn-primary" href="dashboard.php?page=data&report=1">Generate Report</a>
  <a class="btn btn-outline" href="export_csv.php">Download CSV</a>
</div>
<?php if (isset($_GET['report'])) echo report_html(impact()); ?>
