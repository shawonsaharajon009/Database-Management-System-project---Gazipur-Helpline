<?php
require_once 'config/db.php';
header('Content-Type: application/json; charset=UTF-8');

$q = trim($_GET['q'] ?? '');
$station = trim($_GET['station'] ?? 'All');
$status = trim($_GET['status'] ?? 'All');

$sql = "SELECT * FROM trains WHERE 1=1";
$types = '';
$params = [];

if ($station !== '' && $station !== 'All') {
    $sql .= " AND station_name = ?";
    $types .= 's';
    $params[] = $station;
}
if ($status !== '' && $status !== 'All') {
    $sql .= " AND current_status = ?";
    $types .= 's';
    $params[] = $status;
}
if ($q !== '') {
    $like = '%' . escape_like($q) . '%';
    $sql .= " AND (train_name LIKE ? OR train_code LIKE ? OR origin LIKE ? OR destination LIKE ?)";
    $types .= 'ssss';
    array_push($params, $like, $like, $like, $like);
}
$sql .= " ORDER BY departure_time ASC LIMIT 50";

$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

echo json_encode(['status' => 'success', 'count' => count($rows), 'data' => $rows]);
