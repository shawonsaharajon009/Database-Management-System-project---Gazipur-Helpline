<?php
require_once 'config/db.php';
require_admin();

$usersCount = (int)$conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'];
$pendingTrains = (int)$conn->query("SELECT COUNT(*) c FROM train_reports WHERE approval_status='Pending'")->fetch_assoc()['c'];
$pendingBuses = (int)$conn->query("SELECT COUNT(*) c FROM bus_routes WHERE approval_status='Pending'")->fetch_assoc()['c'];
$pendingNotices = (int)$conn->query("SELECT COUNT(*) c FROM notices WHERE approval_status='Pending'")->fetch_assoc()['c'];
$recentReports = $conn->query("SELECT tr.*, t.train_name, u.name AS reporter_name FROM train_reports tr LEFT JOIN trains t ON tr.train_id=t.id LEFT JOIN users u ON tr.user_id=u.id ORDER BY tr.created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Admin Dashboard — Gazipur Helpline';
$admin_tab = 'dashboard';
include 'includes/header.php';
include 'includes/admin_nav.php';
?>

<div class="grid-3">
    <div class="gh-card"><div class="gh-card-body">
        <p style="font-size:13px;color:var(--text-muted);">Registered Users</p>
        <h3 style="font-size:26px;color:var(--gh-green-dark);"><?php echo $usersCount; ?></h3>
        <a href="admin_users.php" style="font-size:13px;color:var(--gh-green);">Manage Users &rarr;</a>
    </div></div>
    <div class="gh-card"><div class="gh-card-body">
        <p style="font-size:13px;color:var(--text-muted);">Pending Train Reports</p>
        <h3 style="font-size:26px;color:var(--gh-red);"><?php echo $pendingTrains; ?></h3>
        <a href="admin_trains.php" style="font-size:13px;color:var(--gh-green);">Review Train Reports &rarr;</a>
    </div></div>
    <div class="gh-card"><div class="gh-card-body">
        <p style="font-size:13px;color:var(--text-muted);">Pending Bus Routes &amp; Notices</p>
        <h3 style="font-size:26px;color:var(--gh-gold);"><?php echo $pendingBuses + $pendingNotices; ?></h3>
        <a href="admin_notices.php" style="font-size:13px;color:var(--gh-green);">Review Submissions &rarr;</a>
    </div></div>
</div>

<div class="gh-card">
    <div class="gh-card-header">
        <span class="gh-card-title">Recent Citizen Train Reports</span>
        <a href="admin_trains.php" class="btn btn-outline btn-sm">Manage All</a>
    </div>
    <div class="gh-card-body">
        <div class="table-responsive">
            <table class="gh-table">
                <thead><tr><th>Train</th><th>Station</th><th>Submitted By</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($recentReports as $r): ?>
                    <tr>
                        <td><strong><?php echo e($r['train_name'] ?? 'N/A'); ?></strong></td>
                        <td><?php echo e($r['station_name']); ?></td>
                        <td><?php echo e($r['reporter_name'] ?? 'Citizen'); ?></td>
                        <td><span class="badge badge-<?php echo e(strtolower($r['approval_status'])); ?>"><?php echo e($r['approval_status']); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</section></div>
<?php include 'includes/footer.php'; ?>
