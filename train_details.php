<?php
require_once 'config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    header('Location: trains.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM trains WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$train = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$train) {
    set_flash('error', 'Train record not found.');
    header('Location: trains.php');
    exit;
}

$stmtR = $conn->prepare("SELECT tr.*, u.name AS reporter_name FROM train_reports tr LEFT JOIN users u ON tr.user_id = u.id WHERE tr.train_id = ? AND tr.approval_status = 'Approved' ORDER BY tr.created_at DESC");
$stmtR->bind_param('i', $id);
$stmtR->execute();
$approvedReports = $stmtR->get_result()->fetch_all(MYSQLI_ASSOC);
$stmtR->close();

$page_title = $train['train_name'] . ' — Train Details';
$active_nav = 'trains';
include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h2><?php echo e($train['train_name']); ?> (Code: <?php echo e($train['train_code']); ?>)</h2>
        <p style="font-size:14px;color:var(--text-muted);">Station: <?php echo e($train['station_name']); ?> | Route: <?php echo e($train['origin']); ?> &rarr; <?php echo e($train['destination']); ?></p>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="trains.php" class="btn btn-outline btn-sm">&larr; Back to Train List</a>
        <a href="submit_train.php?train_id=<?php echo (int)$train['id']; ?>" class="btn btn-primary btn-sm">+ Submit Report</a>
    </div>
</div>

<div class="grid-sidebar">
    <div>
        <div class="gh-card">
            <div class="gh-card-header"><span class="gh-card-title">Complete Schedule &amp; Status Information</span></div>
            <div class="gh-card-body">
                <div class="grid-2" style="font-size:14.5px;">
                    <p><strong>Train Name:</strong> <?php echo e($train['train_name']); ?></p>
                    <p><strong>Train Code:</strong> <?php echo e($train['train_code']); ?></p>
                    <p><strong>Gazipur Station:</strong> <?php echo e($train['station_name']); ?></p>
                    <p><strong>Platform:</strong> Platform #<?php echo e($train['platform_no']); ?></p>
                    <p><strong>Origin:</strong> <?php echo e($train['origin']); ?></p>
                    <p><strong>Destination:</strong> <?php echo e($train['destination']); ?></p>
                    <p><strong>Departure:</strong> <?php echo e($train['departure_time']); ?></p>
                    <p><strong>Arrival:</strong> <?php echo e($train['arrival_time']); ?></p>
                    <p><strong>Weekly Off-Day:</strong> <?php echo e($train['off_day']); ?></p>
                    <p><strong>Status:</strong> <span class="badge <?php echo $train['current_status'] === 'Delayed' ? 'badge-delayed' : 'badge-approved'; ?>"><?php echo e($train['current_status']); ?> (<?php echo (int)$train['delay_minutes']; ?>m delay)</span></p>
                </div>
                <hr style="border:none;border-top:1px solid var(--border-color);margin:16px 0;">
                <p style="font-size:14px;"><strong>Notes:</strong> <?php echo e($train['schedule_notes']); ?></p>
                <p style="font-size:12.5px;color:var(--text-muted);margin-top:8px;">Last Updated: <?php echo e(date('d M Y, h:i A', strtotime($train['updated_at']))); ?></p>
            </div>
        </div>

        <div class="gh-card">
            <div class="gh-card-header"><span class="gh-card-title">Approved Commuter Updates (<?php echo count($approvedReports); ?>)</span></div>
            <div class="gh-card-body">
                <?php if (empty($approvedReports)): ?>
                    <p style="font-size:14px;color:var(--text-muted);">No approved commuter updates yet.</p>
                <?php else: ?>
                    <?php foreach ($approvedReports as $rep): ?>
                        <div style="padding-bottom:12px;margin-bottom:12px;border-bottom:1px solid var(--border-color);">
                            <span class="badge badge-approved"><?php echo e($rep['reported_status']); ?> (<?php echo (int)$rep['reported_delay_minutes']; ?>m delay)</span>
                            <strong style="margin-left:8px;">Station: <?php echo e($rep['station_name']); ?> (PF #<?php echo e($rep['platform_no']); ?>)</strong>
                            <p style="font-size:14px;margin-top:6px;"><?php echo e($rep['report_note']); ?></p>
                            <small style="color:var(--text-muted);">Reported by <?php echo e($rep['reporter_name'] ?? 'Citizen'); ?> on <?php echo e(date('d M Y, h:i A', strtotime($rep['created_at']))); ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div>
        <div class="gh-card">
            <div class="gh-card-header"><span class="gh-card-title">Have an Update?</span></div>
            <div class="gh-card-body">
                <p style="font-size:13.5px;color:var(--text-muted);margin-bottom:16px;">Are you at <?php echo e($train['station_name']); ?>? Submit a verified update to help Gazipur commuters.</p>
                <a href="submit_train.php?train_id=<?php echo (int)$train['id']; ?>" class="btn btn-primary" style="width:100%;">Submit Train Report</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
