<?php
require_once 'config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    header('Location: buses.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM bus_routes WHERE id = ? AND approval_status = 'Approved' LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$route = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$route) {
    set_flash('error', 'Bus route not found.');
    header('Location: buses.php');
    exit;
}

$page_title = $route['operator_name'] . ' — Bus Details';
$active_nav = 'buses';
include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h2><?php echo e($route['operator_name']); ?></h2>
        <p style="font-size:14px;color:var(--text-muted);">Route: <?php echo e($route['origin']); ?> &rarr; <?php echo e($route['destination']); ?></p>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="buses.php" class="btn btn-outline btn-sm">&larr; Back to Bus Directory</a>
        <a href="submit_bus.php" class="btn btn-primary btn-sm">+ Suggest Another Route</a>
    </div>
</div>

<div class="gh-card">
    <div class="gh-card-header"><span class="gh-card-title">Complete Route &amp; Operating Information</span></div>
    <div class="gh-card-body" style="font-size:15px;">
        <p style="margin-bottom:10px;"><strong>Operator Name:</strong> <?php echo e($route['operator_name']); ?></p>
        <p style="margin-bottom:10px;"><strong>Origin:</strong> <?php echo e($route['origin']); ?></p>
        <p style="margin-bottom:10px;"><strong>Destination:</strong> <?php echo e($route['destination']); ?></p>
        <p style="margin-bottom:10px;"><strong>Major Stops Along Route:</strong> <?php echo e($route['major_stops']); ?></p>
        <p style="margin-bottom:10px;"><strong>Estimated Fare:</strong> <?php echo e($route['estimated_fare']); ?></p>
        <p style="margin-bottom:10px;"><strong>Operating Hours:</strong> <?php echo e($route['operating_hours']); ?></p>
        <?php if (!empty($route['route_notes'])): ?>
            <p style="margin-bottom:10px;"><strong>Notes:</strong> <?php echo e($route['route_notes']); ?></p>
        <?php endif; ?>
        <p style="font-size:12.5px;color:var(--text-muted);margin-top:14px;">Status: <span class="badge badge-approved"><?php echo e($route['approval_status']); ?></span></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
