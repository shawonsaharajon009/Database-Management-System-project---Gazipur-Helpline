<?php
require_once 'config/db.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $nid = filter_input(INPUT_POST, 'notice_id', FILTER_VALIDATE_INT);
    $st = $_POST['approval_status'] ?? '';
    if ($nid && in_array($st, ['Approved', 'Rejected'], true)) {
        $stmt = $conn->prepare("UPDATE notices SET approval_status = ? WHERE id = ?");
        $stmt->bind_param('si', $st, $nid);
        $stmt->execute();
        $stmt->close();
        set_flash('success', "Notice status updated to {$st}.");
    }
    header('Location: admin_notices.php');
    exit;
}

$notices = $conn->query("SELECT * FROM notices ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Manage Notices — Admin';
$admin_tab = 'notices';
include 'includes/header.php';
include 'includes/admin_nav.php';
?>

<div class="gh-card">
    <div class="gh-card-header"><span class="gh-card-title">Manage Public Notices (<?php echo count($notices); ?>)</span></div>
    <div class="gh-card-body">
        <div class="table-responsive">
            <table class="gh-table">
                <thead><tr><th>Title</th><th>Category &amp; Date</th><th>Location</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($notices as $n): ?>
                    <tr>
                        <td><strong><?php echo e($n['title']); ?></strong><br><small>By: <?php echo e($n['published_by']); ?></small></td>
                        <td><?php echo e($n['category']); ?><br><small><?php echo e($n['publication_date']); ?></small></td>
                        <td><?php echo e($n['location']); ?></td>
                        <td><span class="badge badge-<?php echo e(strtolower($n['approval_status'])); ?>"><?php echo e($n['approval_status']); ?></span></td>
                        <td>
                            <form action="admin_notices.php" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="notice_id" value="<?php echo (int)$n['id']; ?>">
                                <input type="hidden" name="approval_status" value="Approved">
                                <button type="submit" class="btn btn-primary btn-sm">Approve</button>
                            </form>
                            <form action="admin_notices.php" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="notice_id" value="<?php echo (int)$n['id']; ?>">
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
