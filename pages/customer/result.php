<h3>View Collection Result</h3>
<?= table(['Type', 'Date', 'Estimate', 'Actual weight (kg)'], array_map(
    fn($r) => [e($r['type_name']), e($r['pickup_date']), estimate_text($r), e($r['weight_kg'])],
    user_requests($me['id'], "r.status = 'Collected'"))) ?>
