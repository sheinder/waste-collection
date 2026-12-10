<h3>View Collection History</h3>
<?= table(['Type', 'Pickup date', 'Estimate', 'Notes', 'Status'], array_map(
    fn($r) => [e($r['type_name']), e($r['pickup_date']), estimate_text($r), e($r['notes'] ?? '-'), badge($r['status'])],
    user_requests($me['id']))) ?>
<div><a class="btn btn-outline" href="dashboard.php?page=history&report=1">View Report</a></div>
<?php if (isset($_GET['report'])) echo report_html(impact($me['id'])); ?>
