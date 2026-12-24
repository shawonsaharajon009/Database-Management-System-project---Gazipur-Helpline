<?php
require_once 'config/db.php';
header('Content-Type: application/json; charset=UTF-8');

$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? 'All');
$date = trim($_GET['date'] ?? '');

$sql = "SELECT id, title, category, location, publication_date, published_by, approval_status FROM notices WHERE approval_status = 'Approved'";
$types = '';
$params = [];

if ($category !== '' && $category !== 'All') {
    $sql .= " AND category = ?";
    $types .= 's';
    $params[] = $category;
}
if ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    $sql .= " AND publication_date = ?";
    $types .= 's';
    $params[] = $date;
}
if ($q !== '') {
    $like = '%' . escape_like($q) . '%';
    $sql .= " AND (title LIKE ? OR location LIKE ? OR description LIKE ?)";
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}
$sql .= " ORDER BY publication_date DESC LIMIT 50";

$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

foreach ($rows as &$r) {
    $r['publication_date'] = date('d M Y', strtotime($r['publication_date']));
}

echo json_encode(['status' => 'success', 'count' => count($rows), 'data' => $rows]);
