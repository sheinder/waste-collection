<?php
// Konfigurasi + fungsi bantu yang dipakai semua halaman
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);   // cookie sesi tidak bisa dibaca JavaScript
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');

const DB_HOST = 'localhost';
const DB_NAME = 'waste_collection';
const DB_USER = 'root';
const DB_PASS = '';   // default XAMPP: password kosong

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            exit('Database connection failed. Make sure MySQL is started in XAMPP and database.sql has been imported.');
        }
    }
    return $pdo;
}
function q(string $sql, array $p = []): array { $s = db()->prepare($sql); $s->execute($p); return $s->fetchAll(); }

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }   // cegah XSS
function post(string $k): string { return trim((string)($_POST[$k] ?? '')); }
function redirect(string $to): void { header('Location: ' . $to); exit; }
function user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(?string $role = null): void {
    $u = user();
    if (!$u || ($role && $u['role'] !== $role)) redirect('login.php');
}
function flash(?string $m = null): string {
    if ($m !== null) { $_SESSION['flash'] = $m; return ''; }
    $f = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $f;
}
function csrf(): string {   // token form, mencegah request palsu dari situs lain
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function check_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('Invalid form token. Please go back and try again.'); }
}

// ---- helper tampilan (isi sel harus sudah di-escape dengan e()) ----
function table(array $heads, array $rows): string {
    $h = '<div class="tw"><table><thead><tr><th>' . implode('</th><th>', $heads) . '</th></tr></thead><tbody>';
    if (!$rows) $h .= '<tr><td colspan="' . count($heads) . '" class="empty">No data yet.</td></tr>';
    foreach ($rows as $r) $h .= '<tr><td>' . implode('</td><td>', $r) . '</td></tr>';
    return $h . '</tbody></table></div>';
}
function badge(string $s): string { return '<span class="badge ' . e($s) . '">' . e($s) . '</span>'; }
function action_btn(string $action, $id, string $label, string $cls = 'btn-outline'): string {
    return '<form method="post" style="display:inline">' . csrf() . '<input type="hidden" name="action" value="' . e($action)
        . '"><input type="hidden" name="id" value="' . (int)$id . '"><button class="btn ' . $cls . ' btn-sm">' . e($label) . '</button></form>';
}

// ---- query yang dipakai beberapa halaman ----
function user_requests(int $uid, string $cond = '1=1'): array {
    return q("SELECT r.status, r.notes, r.est_weight_kg, r.est_length_cm, r.est_width_cm, r.est_height_cm, t.type_name, s.pickup_date, c.weight_kg
              FROM pickup_requests r
              JOIN waste_types t ON t.waste_type_id = r.waste_type_id
              JOIN pickup_schedules s ON s.schedule_id = r.schedule_id
              LEFT JOIN collection_records c ON c.request_id = r.request_id
              WHERE r.user_id = ? AND $cond ORDER BY r.created_at DESC, r.request_id DESC", [$uid]);
}
function impact(?int $uid = null): array {   // laporan dampak SDG 11.6: total, daur ulang, per jenis, per wilayah
    $from = 'FROM collection_records c
             JOIN pickup_requests r ON r.request_id = c.request_id
             JOIN waste_types t ON t.waste_type_id = r.waste_type_id
             JOIN users u ON u.user_id = r.user_id
             LEFT JOIN areas a ON a.area_id = u.area_id' . ($uid ? ' WHERE r.user_id = ?' : '');
    $p = $uid ? [$uid] : [];
    return [
        'by_type' => q("SELECT t.type_name AS label, SUM(c.weight_kg) AS kg $from GROUP BY t.type_name ORDER BY kg DESC", $p),
        'by_area' => q("SELECT COALESCE(a.area_name, '-') AS label, SUM(c.weight_kg) AS kg $from GROUP BY label ORDER BY kg DESC", $p),
        'sum'     => q("SELECT COALESCE(SUM(c.weight_kg), 0) AS total,
                               COALESCE(SUM(CASE WHEN t.is_recyclable = 1 THEN c.weight_kg END), 0) AS recycled,
                               COUNT(*) AS n $from", $p)[0],
    ];
}
function report_html(array $r): string {
    $t = (float)$r['sum']['total']; $rc = (float)$r['sum']['recycled'];
    $pct = $t > 0 ? round($rc / $t * 100) : 0;
    $rows = fn($list) => array_map(fn($x) => [e($x['label']), number_format((float)$x['kg'], 1)], $list);
    return '<div class="panel"><h4>Impact report (SDG 11.6)</h4><p><b>Total collected:</b> ' . number_format($t, 1)
        . ' kg | <b>Recycled or composted:</b> ' . number_format($rc, 1) . " kg ($pct%)</p>"
        . table(['Waste type', 'Total (kg)'], $rows($r['by_type']))
        . table(['Area', 'Total (kg)'], $rows($r['by_area'])) . '</div>';
}
function site_stats(): array {
    $s = impact()['sum'];
    return ['pickups' => (int)$s['n'], 'customers' => (int)q("SELECT COUNT(*) AS c FROM users WHERE role = 'customer'")[0]['c'],
            'kg' => (float)$s['total'], 'recycled' => (float)$s['recycled']];
}

function find_or_create_area(string $name): int {   // cari wilayah, buat baru jika belum ada
    $row = q('SELECT area_id FROM areas WHERE area_name = ?', [$name])[0] ?? null;
    if ($row) return (int)$row['area_id'];
    db()->prepare('INSERT INTO areas (area_name) VALUES (?)')->execute([$name]);
    return (int)db()->lastInsertId();
}

function estimate_text(array $r): string {   // perkiraan dari customer, contoh: "≈ 5 kg · 40 × 30 × 20 cm (≈ 24 L)"
    $p = [];
    if (($r['est_weight_kg'] ?? null) !== null) $p[] = '≈ ' . rtrim(rtrim(number_format((float)$r['est_weight_kg'], 1), '0'), '.') . ' kg';
    if (!empty($r['est_length_cm']) && !empty($r['est_width_cm']) && !empty($r['est_height_cm'])) {
        $l = (int)$r['est_length_cm']; $w = (int)$r['est_width_cm']; $h = (int)$r['est_height_cm'];
        $p[] = "$l × $w × $h cm (≈ " . number_format($l * $w * $h / 1000, 0) . ' L)';
    }
    return $p ? e(implode(' · ', $p)) : '-';
}
