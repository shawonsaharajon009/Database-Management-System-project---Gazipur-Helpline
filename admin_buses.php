<?php
require_once 'config/db.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $bid = filter_input(INPUT_POST, 'route_id', FILTER_VALIDATE_INT);
    $st = $_POST['approval_status'] ?? '';
    if ($bid && in_array($st, ['Approved', 'Rejected'], true)) {
        $stmt = $conn->prepare("UPDATE bus_routes SET approval_status = ? WHERE id = ?");
        $stmt->bind_param('si', $st, $bid);
        $stmt->execute();
        $stmt->close();
        set_flash('success', "Bus route status updated to {$st}.");
    }
    header('Location: admin_buses.php');
    exit;
}

$routes = $conn->query("SELECT br.*, u.name AS submitter FROM bus_routes br LEFT JOIN users u ON br.user_id=u.id ORDER BY br.created_at DESC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Manage Bus Routes — Admin';
$admin_tab = 'buses';
include 'includes/header.php';
include 'includes/admin_nav.php';
?>

<div class="gh-card">
    <div class="gh-card-header"><span class="gh-card-title">Manage Bus Routes (<?php echo count($routes); ?>)</span></div>
    <div class="gh-card-body">
        <div class="table-responsive">
            <table class="gh-table">
                <thead><tr><th>Operator</th><th>Route</th><th>Fare</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($routes as $r): ?>
                    <tr>
                        <td><strong><?php echo e($r['operator_name']); ?></strong><br><small>By: <?php echo e($r['submitter'] ?? 'System'); ?></small></td>
                        <td><?php echo e($r['origin']); ?> &rarr; <?php echo e($r['destination']); ?></td>
                        <td><?php echo e($r['estimated_fare']); ?></td>
                        <td><span class="badge badge-<?php echo e(strtolower($r['approval_status'])); ?>"><?php echo e($r['approval_status']); ?></span></td>
                        <td>
                            <form action="admin_buses.php" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="route_id" value="<?php echo (int)$r['id']; ?>">
                                <input type="hidden" name="approval_status" value="Approved">
                                <button type="submit" class="btn btn-primary btn-sm">Approve</button>
                            </form>
                            <form action="admin_buses.php" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="route_id" value="<?php echo (int)$r['id']; ?>">
                                <input type="hidden" name="approval_status" value="Rejected">
                                <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</section></div>
<?php include 'includes/footer.php'; ?>
