<?php
require_once 'config/db.php';

$helplines = $conn->query("SELECT * FROM helplines ORDER BY is_verified DESC, service_name ASC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Helpline Directory — Gazipur Helpline';
$active_nav = 'helplines';
include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h2>Gazipur Emergency &amp; Public Service Helpline Directory</h2>
        <p style="font-size:14px;color:var(--text-muted);">Hospitals, Ambulance Services, Police Stations, Fire Services, and Government Offices.</p>
    </div>
</div>

<div class="alert alert-info">
    <strong>Verification Notice:</strong> National emergency numbers (<strong>999</strong> and <strong>333</strong>) are verified official helplines. Entries marked <code>Demo Record</code> are placeholder contacts until officially verified.
</div>

<div class="filter-bar">
    <div style="flex:1;min-width:200px;">
        <label for="xmlCategoryFilter" style="font-size:13px;font-weight:600;display:block;margin-bottom:4px;">Service Category</label>
        <select id="xmlCategoryFilter" class="form-control" onchange="loadHelplinesViaXml()">
            <option value="All">All Service Categories</option>
            <option value="Hospital">Hospitals</option>
            <option value="Ambulance Service">Ambulance Services</option>
            <option value="Police Station">Police Stations</option>
            <option value="Fire Service">Fire Services</option>
            <option value="Government Office">Government Offices</option>
            <option value="Utility Emergency">Utility Emergency</option>
        </select>
    </div>
    <div style="flex:1;min-width:200px;">
        <label for="xmlVerifiedFilter" style="font-size:13px;font-weight:600;display:block;margin-bottom:4px;">Verification Type</label>
        <select id="xmlVerifiedFilter" class="form-control" onchange="loadHelplinesViaXml()">
            <option value="All">Show All Records</option>
            <option value="verified">Verified National Helplines Only</option>
            <option value="demo">Demo Records Only</option>
        </select>
    </div>
    <div>
        <button type="button" class="btn btn-primary" onclick="loadHelplinesViaXml()">Filter Directory</button>
    </div>
</div>

<div id="xmlLoadingBox" class="loading-spinner">Loading helpline records...</div>

<div class="gh-card">
    <div class="gh-card-header"><span class="gh-card-title">Gazipur Helpline Directory</span></div>
    <div class="gh-card-body">
        <div class="table-responsive">
            <table class="gh-table">
                <thead>
                    <tr>
                        <th>Service Name &amp; Information</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Contact Number</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="xmlHelplineTableBody">
                    <?php foreach ($helplines as $h): ?>
                    <tr>
                        <td><strong><?php echo e($h['service_name']); ?></strong><br><small style="color:var(--text-muted);"><?php echo e($h['details']); ?></small></td>
                        <td><?php echo e($h['category']); ?></td>
                        <td><?php echo e($h['location']); ?></td>
                        <td><strong><?php echo e($h['contact_number']); ?></strong></td>
                        <td><span class="badge <?php echo $h['is_verified'] ? 'badge-verified' : 'badge-demo'; ?>"><?php echo $h['is_verified'] ? 'Verified Official' : 'Demo Record'; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
