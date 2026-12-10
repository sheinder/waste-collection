<?php
require 'config.php';
require_login('admin');
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="laporan-pengumpulan.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['Customer', 'Waste type', 'Date', 'Weight_kg']);
foreach (q("SELECT u.name, t.type_name, DATE(c.recorded_at) AS d, c.weight_kg FROM collection_records c
            JOIN pickup_requests r ON r.request_id = c.request_id JOIN users u ON u.user_id = r.user_id
            JOIN waste_types t ON t.waste_type_id = r.waste_type_id ORDER BY c.recorded_at DESC") as $r) fputcsv($out, array_values($r));
