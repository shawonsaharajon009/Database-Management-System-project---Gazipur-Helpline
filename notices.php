<?php
require_once 'config/db.php';

$notices = $conn->query("SELECT * FROM notices WHERE approval_status = 'Approved' ORDER BY publication_date DESC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Public Notice Board — Gazipur Helpline';
$active_nav = 'notices';
include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h2>Gazipur Public Notice Board</h2>
        <p style="font-size:14px;color:var(--text-muted);">Community announcements, vaccination campaigns, election notices, and road advisories.</p>
    </div>
    <a href="submit_notice.php" class="btn btn-primary">+ Submit Public Notice</a>
</div>

<div class="filter-bar">
    <div style="flex:2;min-width:200px;">
        <label for="noticeSearchInput" style="font-size:13px;font-weight:600;display:block;margin-bottom:4px;">Search Title or Location</label>
        <input type="text" id="noticeSearchInput" class="form-control" placeholder="Search keyword..." oninput="ajaxFilterNotices()">
    </div>
    <div style="flex:1;min-width:170px;">
        <label for="noticeCategorySelect" style="font-size:13px;font-weight:600;display:block;margin-bottom:4px;">Category</label>
        <select id="noticeCategorySelect" class="form-control" onchange="ajaxFilterNotices()">
            <option value="All">All Categories</option>
            <option value="Vaccination">Vaccination</option>
            <option value="Election">Election</option>
            <option value="Public Notice">Public Notice</option>
            <option value="Education">Education</option>
            <option value="Event/Concert">Event/Concert</option>
            <option value="Road & Utility">Road &amp; Utility</option>
        </select>
    </div>
    <div style="flex:1;min-width:160px;">
        <label for="noticeDateInput" style="font-size:13px;font-weight:600;display:block;margin-bottom:4px;">Date</label>
        <input type="date" id="noticeDateInput" class="form-control" onchange="ajaxFilterNotices()">
    </div>
    <div>
        <button type="button" class="btn btn-primary" onclick="ajaxFilterNotices()">Filter</button>
    </div>
</div>

<div id="noticeLoadingBox" class="loading-spinner">Filtering notices...</div>

<div class="gh-card">
    <div class="gh-card-body">
        <div class="table-responsive">
            <table class="gh-table">
                <thead>
                    <tr>
                        <th>Notice Title</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Publication Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="noticeTableBody">
                    <?php foreach ($notices as $n): ?>
                    <tr>
                        <td><strong><a href="notice_details.php?id=<?php echo (int)$n['id']; ?>" style="color:var(--gh-green-dark);"><?php echo e($n['title']); ?></a></strong></td>
                        <td><span class="badge badge-approved"><?php echo e($n['category']); ?></span></td>
                        <td><?php echo e($n['location']); ?></td>
                        <td><?php echo e(date('d M Y', strtotime($n['publication_date']))); ?></td>
                        <td><span class="badge badge-verified"><?php echo e($n['approval_status']); ?></span></td>
                        <td><a href="notice_details.php?id=<?php echo (int)$n['id']; ?>" class="btn btn-outline btn-sm">Read Notice</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
