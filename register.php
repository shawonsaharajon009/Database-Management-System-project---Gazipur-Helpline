<?php
require_once 'config/db.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$old = [
    'name' => '',
    'mobile' => '',
    'birth_date' => '',
    'email' => '',
    'address' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid form token. Please refresh and try again.';
    } else {
        $old['name'] = trim($_POST['name'] ?? '');
        $old['mobile'] = trim($_POST['mobile'] ?? '');
        $old['birth_date'] = trim($_POST['birth_date'] ?? '');
        $old['email'] = trim($_POST['email'] ?? '');
        $old['address'] = trim($_POST['address'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirmation'] ?? '';

        if ($e1 = validate_name($old['name'])) $errors[] = $e1;
        if ($e2 = validate_bd_mobile($old['mobile'])) $errors[] = $e2;
        if ($e3 = validate_birth_date($old['birth_date'])) $errors[] = $e3;
        if ($e4 = validate_email_optional($old['email'])) $errors[] = $e4;
        if ($e5 = validate_address($old['address'])) $errors[] = $e5;
        if ($e6 = validate_strong_password($password)) $errors[] = $e6;
        if ($password !== $confirm) $errors[] = 'Confirm password does not match password.';

        if (empty($errors)) {
            $chk = $conn->prepare("SELECT id FROM users WHERE mobile = ? LIMIT 1");
            $chk->bind_param('s', $old['mobile']);
            $chk->execute();
            if ($chk->get_result()->num_rows > 0) {
                $errors[] = 'This mobile number is already registered.';
            }
            $chk->close();
        }

        if (empty($errors) && $old['email'] !== '') {
            $chkE = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $chkE->bind_param('s', $old['email']);
            $chkE->execute();
            if ($chkE->get_result()->num_rows > 0) {
                $errors[] = 'This email address is already registered.';
            }
            $chkE->close();
        }

        if (empty($errors)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $emailVal = $old['email'] !== '' ? $old['email'] : null;

            $stmt = $conn->prepare("INSERT INTO users (name, mobile, birth_date, email, address, password, role, status) VALUES (?, ?, ?, ?, ?, ?, 'user', 'active')");
            $stmt->bind_param('ssssss', $old['name'], $old['mobile'], $old['birth_date'], $emailVal, $old['address'], $hashed);

            if ($stmt->execute()) {
                $newId = $stmt->insert_id;
                $stmt->close();
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => $newId,
                    'name' => $old['name'],
                    'mobile' => $old['mobile'],
                    'birth_date' => $old['birth_date'],
                    'email' => $emailVal,
                    'address' => $old['address'],
                    'role' => 'user',
                    'status' => 'active'
                ];
                set_flash('success', 'Registration successful! Welcome to Gazipur Helpline.');
                header('Location: dashboard.php');
                exit;
            } else {
                $errors[] = 'Registration failed due to a database error.';
                $stmt->close();
            }
        }
    }
}

$maxDob = date('Y-m-d', strtotime('-13 years'));
$minDob = date('Y-m-d', strtotime('-100 years'));

$page_title = 'Register — Gazipur Helpline';
$active_nav = '';
include 'includes/header.php';
?>

<div style="max-width:560px;margin:16px auto;">
    <div class="gh-card">
        <div class="gh-card-header">
            <span class="gh-card-title">Citizen Registration (নতুন একাউন্ট তৈরি করুন)</span>
        </div>
        <div class="gh-card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin-top:6px;padding-left:18px;">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo e($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST" novalidate onsubmit="return validateRegisterForm(event)">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="reg_name">Full Name *</label>
                    <input type="text" id="reg_name" name="name" class="form-control" value="<?php echo e($old['name']); ?>" placeholder="e.g., Tanvir Ahmed" required>
                    <span class="field-hint">Letters, spaces, and dots only (3-80 characters).</span>
                    <span class="field-error" id="err_reg_name"></span>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="reg_mobile">Mobile Number (BD) *</label>
                        <input type="text" id="reg_mobile" name="mobile" class="form-control" value="<?php echo e($old['mobile']); ?>" placeholder="017XXXXXXXX" maxlength="11" required>
                        <span class="field-hint">11 digits starting with 013-019.</span>
                        <span class="field-error" id="err_reg_mobile"></span>
                    </div>

                    <div class="form-group">
                        <label for="reg_dob">Date of Birth *</label>
                        <input type="date" id="reg_dob" name="birth_date" class="form-control" value="<?php echo e($old['birth_date']); ?>" min="<?php echo $minDob; ?>" max="<?php echo $maxDob; ?>" required>
                        <span class="field-hint">Must be 13 to 100 years old.</span>
                        <span class="field-error" id="err_reg_dob"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="reg_email">Email Address (Optional)</label>
                    <input type="email" id="reg_email" name="email" class="form-control" value="<?php echo e($old['email']); ?>" placeholder="you@example.com">
                    <span class="field-error" id="err_reg_email"></span>
                </div>

                <div class="form-group">
                    <label for="reg_address">Gazipur Address / Area *</label>
                    <input type="text" id="reg_address" name="address" class="form-control" value="<?php echo e($old['address']); ?>" placeholder="e.g., Joydebpur Sadar / Chandna Chowrasta" required>
                    <span class="field-error" id="err_reg_address"></span>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="reg_password">Password *</label>
                        <input type="password" id="reg_password" name="password" class="form-control" placeholder="Min 8 chars (Aa1...)" required>
                        <span class="field-hint">Min 8 chars: 1 upper, 1 lower, 1 number.</span>
                        <span class="field-error" id="err_reg_password"></span>
                    </div>

                    <div class="form-group">
                        <label for="reg_confirm">Confirm Password *</label>
                        <input type="password" id="reg_confirm" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
                        <span class="field-error" id="err_reg_confirm"></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Complete Registration</button>
            </form>

            <hr style="border:none;border-top:1px solid var(--border-color);margin:18px 0;">
            <p style="font-size:13.5px;text-align:center;">
                Already registered? <a href="login.php" style="color:var(--gh-green);font-weight:600;">Login Here</a>
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
