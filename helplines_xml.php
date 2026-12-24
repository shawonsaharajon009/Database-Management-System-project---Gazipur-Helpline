<?php
require_once 'config/db.php';

header('Content-Type: application/xml; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

$category = trim($_GET['category'] ?? 'All');
$verified = trim($_GET['verified'] ?? 'All');

$sql = "SELECT id, service_name, category, location, contact_number, details, is_verified FROM helplines WHERE 1=1";
$types = '';
$params = [];

if ($category !== '' && $category !== 'All') {
    $sql .= " AND category = ?";
    $types .= 's';
    $params[] = $category;
}
if ($verified === 'verified') {
    $sql .= " AND is_verified = 1";
} elseif ($verified === 'demo') {
    $sql .= " AND is_verified = 0";
}
$sql .= " ORDER BY is_verified DESC, service_name ASC LIMIT 100";

$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo "<helplines>\n";
foreach ($rows as $r) {
    echo "  <helpline>\n";
    echo "    <id>" . (int)$r['id'] . "</id>\n";
    echo "    <name>" . htmlspecialchars($r['service_name'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</name>\n";
    echo "    <category>" . htmlspecialchars($r['category'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</category>\n";
    echo "    <location>" . htmlspecialchars($r['location'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</location>\n";
    echo "    <phone>" . htmlspecialchars($r['contact_number'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</phone>\n";
    echo "    <details>" . htmlspecialchars($r['details'] ?? '', ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</details>\n";
    echo "    <verified>" . ($r['is_verified'] ? 'Verified' : 'Demo') . "</verified>\n";
    echo "  </helpline>\n";
}
echo "</helplines>\n";
