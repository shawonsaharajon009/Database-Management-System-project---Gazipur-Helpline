<?php
require_once 'config/db.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$old_identifier = '';

$now = time();
$window = 60;
$maxAttempts = 5;

$lockoutUntil = isset($_SESSION['login_lockout_until']) && is_numeric($_SESSION['login_lockout_until'])
    ? (int)$_SESSION['login_lockout_until']
    : 0;

if ($lockoutUntil <= $now) {
    unset($_SESSION['login_lockout_until']);
    $lockoutUntil = 0;
}

$lockoutRemaining = $lockoutUntil > $now ? ($lockoutUntil - $now) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $identifierInput = $_POST['identifier'] ?? '';
    $old_identifier = is_string($identifierInput) ? trim($identifierInput) : '';

    if (!verify_csrf()) {
        $errors[] = 'Invalid form token. Please refresh and try again.';
    } elseif ($lockoutRemaining > 0) {
    } else {

        $attempts = $_SESSION['login_attempts'] ?? [];

        if (!is_array($attempts)) {
            $attempts = [];
        }

        $attempts = array_values(array_filter($attempts, function ($timestamp) use ($now, $window) {
            return is_numeric($timestamp)
                && (int)$timestamp <= $now
                && ($now - (int)$timestamp) < $window;
        }));

        if (count($attempts) >= $maxAttempts) {
            $lockoutUntil = (int)max($attempts) + $window;
            $_SESSION['login_lockout_until'] = $lockoutUntil;
            unset($_SESSION['login_attempts']);
            $lockoutRemaining = max(1, $lockoutUntil - $now);
        } else {

            $_SESSION['login_attempts'] = $attempts;

            $identifier = $old_identifier;

            $passwordInput = $_POST['password'] ?? '';
            $password = is_string($passwordInput) ? $passwordInput : '';

            $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
            $isMobile = preg_match('/^01[3-9][0-9]{8}$/', $identifier) === 1;

            if (!$isEmail && !$isMobile) {
                $errors[] = 'Enter a valid 11-digit Bangladesh mobile number (017XXXXXXXX) or email address.';
            }

            if (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters.';
            }

            if (empty($errors)) {

                $col = $isEmail ? 'email' : 'mobile';

                $stmt = $conn->prepare(
                    "SELECT id, name, mobile, birth_date, email, address, password, role, status
                    FROM users
                    WHERE {$col} = ?
                    LIMIT 1"
                );

                if ($stmt) {

                    $stmt->bind_param('s', $identifier);
                    $stmt->execute();

                    $userRow = $stmt->get_result()->fetch_assoc();

                    $stmt->close();

                    if ($userRow && password_verify($password, $userRow['password'])) {

                        if ($userRow['status'] === 'suspended') {

                            $errors[] = 'Your account has been suspended by an administrator.';

                        } else {

                            unset($_SESSION['login_attempts']);
                            unset($_SESSION['login_lockout_until']);

                            session_regenerate_id(true);

                            unset($userRow['password']);

                            $_SESSION['user'] = $userRow;

                            $redirect = $_SESSION['intended_url'] ?? 'dashboard.php';
                            unset($_SESSION['intended_url']);

                            if (
                                !is_string($redirect) ||
                                $redirect === '' ||
                                preg_match('/[\r\n]/', $redirect) ||
                                strpos($redirect, '\\') !== false ||
                                strpos($redirect, '//') === 0 ||
                                preg_match('/^[a-z][a-z0-9+.-]*:/i', $redirect)
                            ) {
                                $redirect = 'dashboard.php';
                            }

                            set_flash(
                                'success',
                                'Welcome back to Gazipur Helpline, ' . $userRow['name'] . '!'
                            );

                            header('Location: ' . $redirect);
                            exit;
                        }

                    } else {

                        $attempts[] = $now;

                        if (count($attempts) >= $maxAttempts) {
                            $_SESSION['login_lockout_until'] = $now + $window;
                            unset($_SESSION['login_attempts']);
                            $lockoutRemaining = $window;
                        } else {
                            $_SESSION['login_attempts'] = $attempts;
                            $errors[] = 'Invalid mobile number/email or password.';
                        }
                    }

                } else {
                    $errors[] = 'Unable to process your login request. Please try again.';
                }
            }
        }
    }
}

$page_title = 'Login — Gazipur Helpline';
$active_nav = '';

include 'includes/header.php';
?>

<div style="max-width:480px;margin:20px auto;">
    <div class="gh-card">
        <div class="gh-card-header">
            <span class="gh-card-title">Citizen &amp; Moderator Login (সাইন ইন)</span>
        </div>

        <div class="gh-card-body">

            <p style="font-size:13.5px;color:var(--text-muted);margin-bottom:16px;">
                Log in using your registered 11-digit Bangladesh mobile number or email address.
            </p>

            <?php if ($lockoutRemaining > 0): ?>
                <div class="alert alert-error" id="lockoutAlert">
                    Too many failed login attempts. Try again in <strong id="lockoutCountdown"><?php echo (int)$lockoutRemaining; ?></strong> seconds.
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul style="padding-left:18px;">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo e($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" novalidate onsubmit="return validateLoginForm(event)">

                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="login_identifier">Mobile Number or Email Address *</label>

                    <input
                        type="text"
                        id="login_identifier"
                        name="identifier"
                        class="form-control"
                        value="<?php echo e($old_identifier); ?>"
                        placeholder="017XXXXXXXX or email@example.com"
                        required
                    >

                    <span class="field-error" id="err_login_identifier"></span>
                </div>

                <div class="form-group">
                    <label for="login_password">Password *</label>

                    <input
                        type="password"
                        id="login_password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >

                    <span class="field-error" id="err_login_password"></span>
                </div>

                <button type="submit" id="loginSubmitBtn" class="btn btn-primary" style="width:100%;" <?php echo $lockoutRemaining > 0 ? 'disabled' : ''; ?>>
                    <?php echo $lockoutRemaining > 0 ? 'Locked (' . (int)$lockoutRemaining . 's)' : 'Login to Gazipur Helpline'; ?>
                </button>

            </form>

            <hr style="border:none;border-top:1px solid var(--border-color);margin:18px 0;">

            <p style="font-size:13.5px;text-align:center;">
                Don't have an account?
                <a href="register.php" style="color:var(--gh-green);font-weight:600;">
                    Create a Citizen Account
                </a>
            </p>

        </div>
    </div>
</div>

<?php if ($lockoutRemaining > 0): ?>
<script>
(function () {
    const endTime = Date.now() + (<?php echo (int)$lockoutRemaining; ?> * 1000);
    const timerEl = document.getElementById('lockoutCountdown');
    const alertEl = document.getElementById('lockoutAlert');
    const btnEl = document.getElementById('loginSubmitBtn');

    if (btnEl) btnEl.disabled = true;

    const interval = setInterval(function () {
        const remaining = Math.ceil((endTime - Date.now()) / 1000);
        if (remaining <= 0) {
            clearInterval(interval);
            if (alertEl) alertEl.style.display = 'none';
            if (btnEl) {
                btnEl.disabled = false;
                btnEl.textContent = 'Login to Gazipur Helpline';
            }
        } else {
            if (timerEl) timerEl.textContent = remaining;
            if (btnEl) btnEl.textContent = 'Locked (' + remaining + 's)';
        }
    }, 250);
})();
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>