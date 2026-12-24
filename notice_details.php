<?php
require_once 'config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    header('Location: notices.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM notices WHERE id = ? AND approval_status = 'Approved' LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$notice = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$notice) {
    set_flash('error', 'Notice not found.');
    header('Location: notices.php');
    exit;
}

$page_title = $notice['title'] . ' — Notice Details';
$active_nav = 'notices';
include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h2><?php echo e($notice['title']); ?></h2>
        <p style="font-size:14px;color:var(--text-muted);">Category: <?php echo e($notice['category']); ?> | Location: <?php echo e($notice['location']); ?></p>
    </div>
    <a href="notices.php" class="btn btn-outline btn-sm">&larr; Back to Notice Board</a>
</div>

<div class="gh-card">
    <div class="gh-card-header">
        <span class="gh-card-title">Full Public Notice Information</span>
        <span class="badge badge-verified"><?php echo e($notice['approval_status']); ?></span>
    </div>
    <div class="gh-card-body" style="font-size:15px;">
        <p style="margin-bottom:10px;"><strong>Title:</strong> <?php echo e($notice['title']); ?></p>
        <p style="margin-bottom:10px;"><strong>Category:</strong> <?php echo e($notice['category']); ?></p>
        <p style="margin-bottom:10px;"><strong>Location:</strong> <?php echo e($notice['location']); ?></p>
        <p style="margin-bottom:10px;"><strong>Publication Date:</strong> <?php echo e(date('d F Y', strtotime($notice['publication_date']))); ?></p>
        <p style="margin-bottom:14px;"><strong>Published By:</strong> <?php echo e($notice['published_by']); ?></p>
        <hr style="border:none;border-top:1px solid var(--border-color);margin:16px 0;">
        <div style="line-height:1.75;"><?php echo nl2br(e($notice['description'])); ?></div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
