<?php
require_once 'config/db.php';
require_login();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid form token.';
    } else {
        $op = trim($_POST['operator_name'] ?? '');
        $origin = trim($_POST['origin'] ?? '');
        $dest = trim($_POST['destination'] ?? '');
        $stops = trim($_POST['major_stops'] ?? '');
        $fare = trim($_POST['estimated_fare'] ?? '');
        $hours = trim($_POST['operating_hours'] ?? '6:00 AM - 10:30 PM');
        $notes = trim($_POST['route_notes'] ?? '');

        if (strlen($op) < 3 || strlen($op) > 100) $errors[] = 'Bus operator name must be 3 to 100 characters.';
        if (strlen($origin) < 2 || strlen($origin) > 80) $errors[] = 'Origin must be 2 to 80 characters.';
        if (strlen($dest) < 2 || strlen($dest) > 80) $errors[] = 'Destination must be 2 to 80 characters.';
        if (strlen($stops) < 5 || strlen($stops) > 500) $errors[] = 'Major stops must be 5 to 500 characters.';
        if (!preg_match('/^[0-9a-zA-Z\s\-\.\,\/]{2,50}$/', $fare)) $errors[] = 'Enter a valid fare estimate (e.g., 15 - 80 BDT).';
        if (strlen($hours) < 4 || strlen($hours) > 60) $errors[] = 'Operating hours must be 4 to 60 characters.';

        if (empty($errors)) {
            $uid = (int)$_SESSION['user']['id'];
            $stmt = $conn->prepare("INSERT INTO bus_routes (user_id, operator_name, origin, destination, major_stops, estimated_fare, operating_hours, route_notes, approval_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->bind_param('isssssss', $uid, $op, $origin, $dest, $stops, $fare, $hours, $notes);
            if ($stmt->execute()) {
                $stmt->close();
                set_flash('success', 'Bus route suggestion saved as Pending for Admin approval!');
                header('Location: dashboard.php');
                exit;
            }
            $stmt->close();
            $errors[] = 'Could not save bus route.';
        }
    }
}

$page_title = 'Suggest Bus Route — Gazipur Helpline';
$active_nav = 'buses';
include 'includes/header.php';
?>

<div style="max-width:620px;margin:10px auto;">
    <div class="page-header">
        <h2>Suggest a New Bus Route</h2>
        <a href="buses.php" class="btn btn-outline btn-sm">&larr; Back to Bus Directory</a>
    </div>

    <div class="gh-card">
        <div class="gh-card-header"><span class="gh-card-title">Bus Route Proposal Form</span></div>
        <div class="gh-card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error"><ul style="padding-left:18px;"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
            <?php endif; ?>

            <form action="submit_bus.php" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="operator_name">Bus Operator Name (3-100 chars) *</label>
                    <input type="text" id="operator_name" name="operator_name" class="form-control" minlength="3" maxlength="100" placeholder="e.g., Provati Banasree" required>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="origin">Origin *</label>
                        <input type="text" id="origin" name="origin" class="form-control" minlength="2" maxlength="80" placeholder="e.g., Joydebpur" required>
                    </div>
                    <div class="form-group">
                        <label for="destination">Destination *</label>
                        <input type="text" id="destination" name="destination" class="form-control" minlength="2" maxlength="80" placeholder="e.g., Gulistan" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="major_stops">Major Stops Inside Gazipur *</label>
                    <textarea id="major_stops" name="major_stops" rows="3" class="form-control" minlength="5" maxlength="500" placeholder="ShibBari -> Chowrasta -> Board Bazar -> Tongi" required></textarea>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="estimated_fare">Estimated Fare Range *</label>
                        <input type="text" id="estimated_fare" name="estimated_fare" class="form-control" maxlength="50" placeholder="e.g., 15 - 80 BDT" required>
                    </div>
                    <div class="form-group">
                        <label for="operating_hours">Operating Hours *</label>
                        <input type="text" id="operating_hours" name="operating_hours" class="form-control" value="6:00 AM - 10:30 PM" maxlength="60" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="route_notes">Additional Notes (Optional)</label>
                    <input type="text" id="route_notes" name="route_notes" class="form-control" maxlength="300" placeholder="e.g., Student half-fare available">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Submit Bus Route Suggestion</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
