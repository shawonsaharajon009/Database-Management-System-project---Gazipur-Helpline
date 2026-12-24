<?php
require_once 'config/db.php';
header('Content-Type: application/json; charset=UTF-8');

$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM bus_routes WHERE approval_status = 'Approved'";
$types = '';
$params = [];

if ($q !== '') {
    $like = '%' . escape_like($q) . '%';
    $sql .= " AND (operator_name LIKE ? OR origin LIKE ? OR destination LIKE ? OR major_stops LIKE ?)";
    $types .= 'ssss';
    array_push($params, $like, $like, $like, $like);
}
$sql .= " ORDER BY operator_name ASC LIMIT 50";

$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

echo json_encode(['status' => 'success', 'count' => count($rows), 'data' => $rows]);
