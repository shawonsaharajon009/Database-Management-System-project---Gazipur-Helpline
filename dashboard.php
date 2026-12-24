<?php
require_once 'config/db.php';
require_login();

$uid = (int)$_SESSION['user']['id'];

$stmtU = $conn->prepare("SELECT id, name, mobile, birth_date, email, address, role, status FROM users WHERE id = ? LIMIT 1");
$stmtU->bind_param('i', $uid);
$stmtU->execute();
$profile = $stmtU->get_result()->fetch_assoc();
$stmtU->close();

$stmtT = $conn->prepare("SELECT tr.*, t.train_name FROM train_reports tr LEFT JOIN trains t ON tr.train_id = t.id WHERE tr.user_id = ? ORDER BY tr.created_at DESC");
$stmtT->bind_param('i', $uid);
$stmtT->execute();
$myTrainReports = $stmtT->get_result()->fetch_all(MYSQLI_ASSOC);
$stmtT->close();

$stmtB = $conn->prepare("SELECT * FROM bus_routes WHERE user_id = ? ORDER BY created_at DESC");
$stmtB->bind_param('i', $uid);
$stmtB->execute();
$myBusRoutes = $stmtB->get_result()->fetch_all(MYSQLI_ASSOC);
$stmtB->close();

$stmtN = $conn->prepare("SELECT * FROM notices WHERE user_id = ? ORDER BY created_at DESC");
$stmtN->bind_param('i', $uid);
$stmtN->execute();
$myNotices = $stmtN->get_result()->fetch_all(MYSQLI_ASSOC);
$stmtN->close();

$page_title = 'User Dashboard — Gazipur Helpline';
$active_nav = 'dashboard';
include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h2>Welcome, <?php echo e($profile['name']); ?>!</h2>
        <p style="font-size:14px;color:var(--text-muted);">Manage your profile, submit community reports, and track approval status.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="submit_train.php" class="btn btn-primary btn-sm">+ Submit Train Report</a>
        <a href="submit_bus.php" class="btn btn-primary btn-sm">+ Suggest Bus Route</a>
        <a href="submit_notice.php" class="btn btn-primary btn-sm">+ Submit Public Notice</a>
    </div>
</div>

<div class="grid-sidebar">
    <div>
        <div class="gh-card">
            <div class="gh-card-header">
                <span class="gh-card-title">My Submitted Train Reports (<?php echo count($myTrainReports); ?>)</span>
                <a href="submit_train.php" class="btn btn-outline btn-sm">New Report</a>
            </div>
            <div class="gh-card-body">
                <?php if (empty($myTrainReports)): ?>
                    <p style="font-size:14px;color:var(--text-muted);">You have not submitted any train reports yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="gh-table">
                            <thead>
                                <tr><th>Train</th><th>Station</th><th>Status</th><th>Note</th><th>Approval</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($myTrainReports as $rep): ?>
                                <tr>
                                    <td><strong><?php echo e($rep['train_name'] ?? 'N/A'); ?></strong></td>
                                    <td><?php echo e($rep['station_name']); ?></td>
                                    <td><?php echo e($rep['reported_status']); ?> (<?php echo (int)$rep['reported_delay_minutes']; ?>m)</td>
                                    <td><?php echo e($rep['report_note']); ?></td>
                                    <td><span class="badge badge-<?php echo e(strtolower($rep['approval_status'])); ?>"><?php echo e($rep['approval_status']); ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="gh-card">
            <div class="gh-card-header">
                <span class="gh-card-title">My Bus Route Suggestions (<?php echo count($myBusRoutes); ?>)</span>
                <a href="submit_bus.php" class="btn btn-outline btn-sm">Suggest Route</a>
            </div>
            <div class="gh-card-body">
                <?php if (empty($myBusRoutes)): ?>
                    <p style="font-size:14px;color:var(--text-muted);">You have not suggested any bus routes yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="gh-table">
                            <thead>
                                <tr><th>Operator</th><th>Route</th><th>Fare</th><th>Approval</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($myBusRoutes as $r): ?>
                                <tr>
                                    <td><strong><?php echo e($r['operator_name']); ?></strong></td>
                                    <td><?php echo e($r['origin']); ?> &rarr; <?php echo e($r['destination']); ?></td>
                                    <td><?php echo e($r['estimated_fare']); ?></td>
                                    <td><span class="badge badge-<?php echo e(strtolower($r['approval_status'])); ?>"><?php echo e($r['approval_status']); ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="gh-card">
            <div class="gh-card-header">
                <span class="gh-card-title">My Submitted Public Notices (<?php echo count($myNotices); ?>)</span>
                <a href="submit_notice.php" class="btn btn-outline btn-sm">Submit Notice</a>
            </div>
            <div class="gh-card-body">
                <?php if (empty($myNotices)): ?>
                    <p style="font-size:14px;color:var(--text-muted);">You have not submitted any public notices yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="gh-table">
                            <thead>
                                <tr><th>Title</th><th>Category</th><th>Location</th><th>Date</th><th>Approval</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($myNotices as $n): ?>
                                <tr>
                                    <td><strong><?php echo e($n['title']); ?></strong></td>
                                    <td><?php echo e($n['category']); ?></td>
                                    <td><?php echo e($n['location']); ?></td>
                                    <td><?php echo e(date('d M Y', strtotime($n['publication_date']))); ?></td>
                                    <td><span class="badge badge-<?php echo e(strtolower($n['approval_status'])); ?>"><?php echo e($n['approval_status']); ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div>
        <div class="gh-card">
            <div class="gh-card-header">
                <span class="gh-card-title">Citizen Profile Information</span>
            </div>
            <div class="gh-card-body" style="font-size:14px;">
                <p style="margin-bottom:8px;"><strong>Full Name:</strong> <?php echo e($profile['name']); ?></p>
                <p style="margin-bottom:8px;"><strong>Mobile Number:</strong> <?php echo e($profile['mobile']); ?></p>
                <p style="margin-bottom:8px;"><strong>Date of Birth:</strong> <?php echo e(date('d M Y', strtotime($profile['birth_date']))); ?></p>
                <p style="margin-bottom:8px;"><strong>Email:</strong> <?php echo e($profile['email'] ?: 'Not Provided'); ?></p>
                <p style="margin-bottom:8px;"><strong>Address:</strong> <?php echo e($profile['address']); ?></p>
                <p style="margin-bottom:8px;"><strong>Account Role:</strong> <span class="badge badge-approved"><?php echo e(ucfirst($profile['role'])); ?></span></p>
                <p style="margin-bottom:16px;"><strong>Account Status:</strong> <span class="badge badge-verified"><?php echo e(ucfirst($profile['status'])); ?></span></p>

                <form action="logout.php" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-danger" style="width:100%;">Logout from Account</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
