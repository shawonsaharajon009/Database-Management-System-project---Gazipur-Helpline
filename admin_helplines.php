<?php
require_once 'config/db.php';
require_admin();

$validCats = ['Hospital', 'Ambulance Service', 'Police Station', 'Fire Service', 'Government Office', 'Utility Emergency'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $sname = trim($_POST['service_name'] ?? '');
        $cat = trim($_POST['category'] ?? '');
        $loc = trim($_POST['location'] ?? '');
        $phone = trim($_POST['contact_number'] ?? '');
        $details = trim($_POST['details'] ?? '');
        $isVer = isset($_POST['is_verified']) ? 1 : 0;

        if (strlen($sname) >= 3 && in_array($cat, $validCats, true) && strlen($loc) >= 2 && strlen($phone) >= 3) {
            $stmt = $conn->prepare("INSERT INTO helplines (service_name, category, location, contact_number, details, is_verified) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('sssssi', $sname, $cat, $loc, $phone, $details, $isVer);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'New helpline added.');
        } else {
            set_flash('error', 'Please fill all required helpline fields properly.');
        }
    } elseif ($action === 'delete') {
        $hid = filter_input(INPUT_POST, 'helpline_id', FILTER_VALIDATE_INT);
        if ($hid) {
            $stmt = $conn->prepare("DELETE FROM helplines WHERE id = ?");
            $stmt->bind_param('i', $hid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Helpline deleted.');
        }
    }
    header('Location: admin_helplines.php');
    exit;
}

$helplines = $conn->query("SELECT * FROM helplines ORDER BY is_verified DESC, service_name ASC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Manage Helplines — Admin';
$admin_tab = 'helplines';
include 'includes/header.php';
include 'includes/admin_nav.php';
?>

<div class="gh-card">
    <div class="gh-card-header"><span class="gh-card-title">Add New Helpline Service</span></div>
    <div class="gh-card-body">
        <form action="admin_helplines.php" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="add">
            <div class="grid-3">
                <div class="form-group"><label>Service Name *</label><input type="text" name="service_name" class="form-control" required></div>
                <div class="form-group"><label>Category *</label>
                    <select name="category" class="form-control" required>
                        <?php foreach ($validCats as $c): ?><option value="<?php echo e($c); ?>"><?php echo e($c); ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>Location *</label><input type="text" name="location" class="form-control" required></div>
            </div>
            <div class="grid-3" style="align-items:end;">
                <div class="form-group" style="margin:0;"><label>Contact Number *</label><input type="text" name="contact_number" class="form-control" required></div>
                <div class="form-group" style="margin:0;"><label>Details</label><input type="text" name="details" class="form-control"></div>
                <div style="display:flex;align-items:center;gap:12px;">
                    <label style="font-size:13px;font-weight:600;"><input type="checkbox" name="is_verified" value="1"> Verified</label>
                    <button type="submit" class="btn btn-primary btn-sm">Add Helpline</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="gh-card">
    <div class="gh-card-header"><span class="gh-card-title">Existing Helpline Directory (<?php echo count($helplines); ?>)</span></div>
    <div class="gh-card-body">
        <div class="table-responsive">
            <table class="gh-table">
                <thead><tr><th>Service Name</th><th>Category</th><th>Location</th><th>Contact</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($helplines as $h): ?>
                    <tr>
                        <td><strong><?php echo e($h['service_name']); ?></strong></td>
                        <td><?php echo e($h['category']); ?></td>
                        <td><?php echo e($h['location']); ?></td>
                        <td><strong><?php echo e($h['contact_number']); ?></strong></td>
                        <td>
                            <form action="admin_helplines.php" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="helpline_id" value="<?php echo (int)$h['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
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
