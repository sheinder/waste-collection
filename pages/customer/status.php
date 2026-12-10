<h3>View Pickup Status</h3>
<?= table(['Type', 'Pickup date', 'Estimate', 'Notes', 'Status'], array_map(
    fn($r) => [e($r['type_name']), e($r['pickup_date']), estimate_text($r), e($r['notes'] ?? '-'), badge($r['status'])],
    user_requests($me['id'], "r.status <> 'Collected'"))) ?>
