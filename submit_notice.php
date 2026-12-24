<?php
require_once 'config/db.php';
require_login();

$errors = [];
$validCats = ['Vaccination', 'Election', 'Public Notice', 'Education', 'Event/Concert', 'Road & Utility'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid form token.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $cat = trim($_POST['category'] ?? '');
        $loc = trim($_POST['location'] ?? '');
        $pubDate = trim($_POST['publication_date'] ?? '');
        $desc = trim($_POST['description'] ?? '');

        if (strlen($title) < 5 || strlen($title) > 180) $errors[] = 'Notice title must be 5 to 180 characters.';
        if (!in_array($cat, $validCats, true)) $errors[] = 'Select a valid notice category.';
        if (strlen($loc) < 3 || strlen($loc) > 120) $errors[] = 'Location must be 3 to 120 characters.';
        $dt = DateTime::createFromFormat('Y-m-d', $pubDate);
        if (!$dt || $dt->format('Y-m-d') !== $pubDate) $errors[] = 'Please choose a valid publication date.';
        if (strlen($desc) < 10 || strlen($desc) > 1500) $errors[] = 'Description must be 10 to 1500 characters.';

        if (empty($errors)) {
            $uid = (int)$_SESSION['user']['id'];
            $pubBy = $_SESSION['user']['name'];
            $stmt = $conn->prepare("INSERT INTO notices (user_id, title, category, location, publication_date, description, published_by, approval_status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->bind_param('issssss', $uid, $title, $cat, $loc, $pubDate, $desc, $pubBy);
            if ($stmt->execute()) {
                $stmt->close();
                set_flash('success', 'Public notice submitted as Pending for Admin approval!');
                header('Location: dashboard.php');
                exit;
            }
            $stmt->close();
            $errors[] = 'Could not save notice.';
        }
    }
}

$page_title = 'Submit Public Notice — Gazipur Helpline';
$active_nav = 'notices';
include 'includes/header.php';
?>

<div style="max-width:620px;margin:10px auto;">
    <div class="page-header">
        <h2>Submit a Public Notice</h2>
        <a href="notices.php" class="btn btn-outline btn-sm">&larr; Back to Notice Board</a>
    </div>

    <div class="gh-card">
        <div class="gh-card-header"><span class="gh-card-title">Community Notice Submission Form</span></div>
        <div class="gh-card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error"><ul style="padding-left:18px;"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
            <?php endif; ?>

            <form action="submit_notice.php" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="title">Notice Title (5-180 chars) *</label>
                    <input type="text" id="title" name="title" class="form-control" minlength="5" maxlength="180" placeholder="e.g., Free Eye Camp at Joydebpur High School" required>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" class="form-control" required>
                            <?php foreach ($validCats as $c): ?>
                                <option value="<?php echo e($c); ?>"><?php echo e($c); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="publication_date">Relevant Date *</label>
                        <input type="date" id="publication_date" name="publication_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="location">Location / Venue in Gazipur *</label>
                    <input type="text" id="location" name="location" class="form-control" minlength="3" maxlength="120" placeholder="e.g., Chandna Chowrasta" required>
                </div>
                <div class="form-group">
                    <label for="description">Full Notice Description (10-1500 chars) *</label>
                    <textarea id="description" name="description" rows="4" class="form-control" minlength="10" maxlength="1500" placeholder="Write complete details, timings, and instructions..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Submit Notice for Review</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
