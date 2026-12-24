<?php
require_once 'config/db.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'report_status') {
        $rid = filter_input(INPUT_POST, 'report_id', FILTER_VALIDATE_INT);
        $st = $_POST['approval_status'] ?? '';
        if ($rid && in_array($st, ['Approved', 'Rejected'], true)) {
            $stmt = $conn->prepare("UPDATE train_reports SET approval_status = ? WHERE id = ?");
            $stmt->bind_param('si', $st, $rid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', "Train report #{$rid} marked as {$st}.");
        }
    } elseif ($action === 'update_train') {
        $tid = filter_input(INPUT_POST, 'train_id', FILTER_VALIDATE_INT);
        $tname = trim($_POST['train_name'] ?? '');
        $stn = trim($_POST['station_name'] ?? '');
        $dep = trim($_POST['departure_time'] ?? '');
        $arr = trim($_POST['arrival_time'] ?? '');
        $pf = trim($_POST['platform_no'] ?? '1');
        $delay = filter_input(INPUT_POST, 'delay_minutes', FILTER_VALIDATE_INT);
        $cst = $_POST['current_status'] ?? 'On Time';
        if ($tid && $tname !== '' && $delay !== false && $delay >= 0 && in_array($cst, ['On Time', 'Delayed', 'Arrived', 'Departed'], true)) {
            $stmt = $conn->prepare("UPDATE trains SET train_name=?, station_name=?, departure_time=?, arrival_time=?, platform_no=?, delay_minutes=?, current_status=? WHERE id=?");
            $stmt->bind_param('sssssisi', $tname, $stn, $dep, $arr, $pf, $delay, $cst, $tid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', "Train schedule updated.");
        }
    }
    header('Location: admin_trains.php');
    exit;
}

$reports = $conn->query("SELECT tr.*, t.train_name, u.name AS reporter_name FROM train_reports tr LEFT JOIN trains t ON tr.train_id=t.id LEFT JOIN users u ON tr.user_id=u.id ORDER BY tr.created_at DESC")->fetch_all(MYSQLI_ASSOC);
$trains = $conn->query("SELECT * FROM trains ORDER BY train_name ASC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Manage Trains — Admin';
$admin_tab = 'trains';
include 'includes/header.php';
include 'includes/admin_nav.php';
?>

<div class="gh-card">
    <div class="gh-card-header"><span class="gh-card-title">Submitted Commuter Train Reports</span></div>
    <div class="gh-card-body">
        <div class="table-responsive">
            <table class="gh-table">
                <thead><tr><th>Train</th><th>Station &amp; Status</th><th>Note</th><th>User</th><th>Approval</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($reports as $rep): ?>
                    <tr>
                        <td><strong><?php echo e($rep['train_name'] ?? 'N/A'); ?></strong></td>
                        <td><?php echo e($rep['station_name']); ?><br><small><?php echo e($rep['reported_status']); ?> (<?php echo (int)$rep['reported_delay_minutes']; ?>m)</small></td>
                        <td><?php echo e($rep['report_note']); ?></td>
                        <td><?php echo e($rep['reporter_name'] ?? 'Citizen'); ?></td>
                        <td><span class="badge badge-<?php echo e(strtolower($rep['approval_status'])); ?>"><?php echo e($rep['approval_status']); ?></span></td>
                        <td>
                            <form action="admin_trains.php" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="action" value="report_status">
                                <input type="hidden" name="report_id" value="<?php echo (int)$rep['id']; ?>">
                                <input type="hidden" name="approval_status" value="Approved">
                                <button type="submit" class="btn btn-primary btn-sm">Approve</button>
                            </form>
                            <form action="admin_trains.php" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="action" value="report_status">
                                <input type="hidden" name="report_id" value="<?php echo (int)$rep['id']; ?>">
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

<div class="gh-card">
    <div class="gh-card-header"><span class="gh-card-title">Edit Master Train Schedules</span></div>
    <div class="gh-card-body">
        <?php foreach ($trains as $t): ?>
            <form action="admin_trains.php" method="POST" style="padding-bottom:14px;margin-bottom:14px;border-bottom:1px solid var(--border-color);">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="update_train">
                <input type="hidden" name="train_id" value="<?php echo (int)$t['id']; ?>">
                <div class="grid-4" style="align-items:end;">
                    <div class="form-group" style="margin:0;"><label>Train Name</label><input type="text" name="train_name" class="form-control" value="<?php echo e($t['train_name']); ?>" required></div>
                    <div class="form-group" style="margin:0;"><label>Station</label><input type="text" name="station_name" class="form-control" value="<?php echo e($t['station_name']); ?>" required></div>
                    <div class="form-group" style="margin:0;"><label>Dep / Arr</label><div style="display:flex;gap:4px;"><input type="text" name="departure_time" class="form-control" value="<?php echo e($t['departure_time']); ?>" required><input type="text" name="arrival_time" class="form-control" value="<?php echo e($t['arrival_time']); ?>" required></div></div>
                    <div class="form-group" style="margin:0;"><label>PF / Delay / Status</label><div style="display:flex;gap:4px;">
                        <input type="text" name="platform_no" class="form-control" value="<?php echo e($t['platform_no']); ?>" style="width:55px;" required>
                        <input type="number" name="delay_minutes" class="form-control" value="<?php echo (int)$t['delay_minutes']; ?>" style="width:70px;" min="0" required>
                        <select name="current_status" class="form-control">
                            <?php foreach (['On Time', 'Delayed', 'Arrived', 'Departed'] as $st): ?>
                                <option value="<?php echo $st; ?>" <?php echo $t['current_status'] === $st ? 'selected' : ''; ?>><?php echo $st; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Save</button>
                    </div></div>
                </div>
            </form>
        <?php endforeach; ?>
    </div>
</div>

</section></div>
<?php include 'includes/footer.php'; ?>
