<?php
require_once 'config/db.php';
require_login();

$trains = $conn->query("SELECT id, train_name, train_code, origin, destination FROM trains ORDER BY train_name ASC")->fetch_all(MYSQLI_ASSOC);
$selectedTrainId = filter_input(INPUT_GET, 'train_id', FILTER_VALIDATE_INT) ?: 0;
$errors = [];

$validStations = ['Joydebpur Junction', 'Tongi Junction', 'Mouchak Station', 'Bangabandhu Hi-Tech City', 'Dhirasrom Station', 'Rajendrapur Station', 'Sreepur Station'];
$validStatuses = ['On Time', 'Delayed', 'Arrived', 'Departed'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid form token.';
    } else {
        $trainId = filter_input(INPUT_POST, 'train_id', FILTER_VALIDATE_INT);
        $station = trim($_POST['station_name'] ?? '');
        $status = trim($_POST['reported_status'] ?? '');
        $delay = filter_input(INPUT_POST, 'reported_delay_minutes', FILTER_VALIDATE_INT);
        $platform = trim($_POST['platform_no'] ?? '1');
        $note = trim($_POST['report_note'] ?? '');
        $selectedTrainId = $trainId ?: 0;

        if (!$trainId || $trainId <= 0) $errors[] = 'Please select a valid train.';
        if (!in_array($station, $validStations, true)) $errors[] = 'Select a valid Gazipur railway station.';
        if (!in_array($status, $validStatuses, true)) $errors[] = 'Select a valid train status.';
        if ($delay === false || $delay < 0 || $delay > 600) $errors[] = 'Delay minutes must be a number between 0 and 600.';
        if (!preg_match('/^[a-zA-Z0-9\-]{1,10}$/', $platform)) $errors[] = 'Platform number must be 1-10 alphanumeric characters.';
        if (strlen($note) < 5 || strlen($note) > 400) $errors[] = 'Status note must be between 5 and 400 characters.';

        if (empty($errors)) {
            $uid = (int)$_SESSION['user']['id'];
            $stmt = $conn->prepare("INSERT INTO train_reports (user_id, train_id, station_name, reported_status, reported_delay_minutes, platform_no, report_note, approval_status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->bind_param('iississ', $uid, $trainId, $station, $status, $delay, $platform, $note);
            if ($stmt->execute()) {
                $stmt->close();
                set_flash('success', 'Train status report submitted! It is marked as Pending until approved by an Admin.');
                header('Location: dashboard.php');
                exit;
            }
            $stmt->close();
            $errors[] = 'Could not save report.';
        }
    }
}

$page_title = 'Submit Train Report — Gazipur Helpline';
$active_nav = 'trains';
include 'includes/header.php';
?>

<div style="max-width:620px;margin:10px auto;">
    <div class="page-header">
        <h2>Submit Train Status Report</h2>
        <a href="trains.php" class="btn btn-outline btn-sm">&larr; Back to Trains</a>
    </div>

    <div class="gh-card">
        <div class="gh-card-header"><span class="gh-card-title">Commuter Train Update Form</span></div>
        <div class="gh-card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error"><ul style="padding-left:18px;"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
            <?php endif; ?>

            <form action="submit_train.php" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="train_id">Select Train *</label>
                    <select id="train_id" name="train_id" class="form-control" required>
                        <option value="">-- Choose a Train --</option>
                        <?php foreach ($trains as $t): ?>
                            <option value="<?php echo (int)$t['id']; ?>" <?php echo $selectedTrainId === (int)$t['id'] ? 'selected' : ''; ?>>
                                <?php echo e($t['train_name']); ?> (<?php echo e($t['train_code']); ?>) — <?php echo e($t['origin']); ?> to <?php echo e($t['destination']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="station_name">Gazipur Station *</label>
                        <select id="station_name" name="station_name" class="form-control" required>
                            <?php foreach ($validStations as $st): ?>
                                <option value="<?php echo e($st); ?>"><?php echo e($st); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="reported_status">Observed Status *</label>
                        <select id="reported_status" name="reported_status" class="form-control" required>
                            <?php foreach ($validStatuses as $st): ?>
                                <option value="<?php echo e($st); ?>"><?php echo e($st); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="reported_delay_minutes">Delay (0-600 Minutes) *</label>
                        <input type="number" id="reported_delay_minutes" name="reported_delay_minutes" class="form-control" value="0" min="0" max="600" required>
                    </div>
                    <div class="form-group">
                        <label for="platform_no">Platform Number *</label>
                        <input type="text" id="platform_no" name="platform_no" class="form-control" value="1" maxlength="10" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="report_note">Status Note (5-400 chars) *</label>
                    <textarea id="report_note" name="report_note" rows="3" class="form-control" minlength="5" maxlength="400" placeholder="e.g., Waiting for signal clearance near Joydebpur..." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Submit Train Report</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
