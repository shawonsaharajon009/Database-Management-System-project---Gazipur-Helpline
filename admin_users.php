<?php
require_once 'config/db.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $uid = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $newStatus = $_POST['status'] ?? '';
    if ($uid && in_array($newStatus, ['active', 'suspended'], true)) {
        if ($uid === (int)$_SESSION['user']['id']) {
            set_flash('error', 'You cannot suspend your own administrator account.');
        } else {
            $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->bind_param('si', $newStatus, $uid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'User status updated.');
        }
    }
    header('Location: admin_users.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $like = '%' . escape_like($q) . '%';
    $stmt = $conn->prepare("SELECT id, name, mobile, birth_date, email, address, role, status FROM users WHERE name LIKE ? OR mobile LIKE ? OR email LIKE ? ORDER BY created_at DESC");
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();
    $users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $users = $conn->query("SELECT id, name, mobile, birth_date, email, address, role, status FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
}

$page_title = 'Manage Users — Admin';
$admin_tab = 'users';
include 'includes/header.php';
include 'includes/admin_nav.php';
?>

<div class="gh-card">
    <div class="gh-card-header">
        <span class="gh-card-title">User Management (<?php echo count($users); ?>)</span>
        <form action="admin_users.php" method="GET" style="display:flex;gap:8px;">
            <input type="text" name="q" class="form-control" value="<?php echo e($q); ?>" placeholder="Search name, mobile..." style="width:210px;padding:6px 10px;">
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
        </form>
    </div>
    <div class="gh-card-body">
        <div class="table-responsive">
            <table class="gh-table">
                <thead><tr><th>ID</th><th>Name &amp; Role</th><th>Mobile &amp; DOB</th><th>Address</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td>#<?php echo (int)$u['id']; ?></td>
                        <td><strong><?php echo e($u['name']); ?></strong><br><span class="badge badge-approved"><?php echo e(ucfirst($u['role'])); ?></span></td>
                        <td><?php echo e($u['mobile']); ?><br><small>DOB: <?php echo e($u['birth_date']); ?></small></td>
                        <td><?php echo e($u['address']); ?></td>
                        <td><span class="badge <?php echo $u['status'] === 'active' ? 'badge-verified' : 'badge-rejected'; ?>"><?php echo e(ucfirst($u['status'])); ?></span></td>
                        <td>
                            <?php if ((int)$u['id'] !== (int)$_SESSION['user']['id']): ?>
                                <form action="admin_users.php" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="user_id" value="<?php echo (int)$u['id']; ?>">
                                    <input type="hidden" name="status" value="<?php echo $u['status'] === 'active' ? 'suspended' : 'active'; ?>">
                                    <button type="submit" class="btn <?php echo $u['status'] === 'active' ? 'btn-danger' : 'btn-primary'; ?> btn-sm">
                                        <?php echo $u['status'] === 'active' ? 'Suspend' : 'Activate'; ?>
                                    </button>
                                </form>
                            <?php else: ?>
                                <small style="color:var(--text-muted);">Current Admin</small>
                            <?php endif; ?>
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
