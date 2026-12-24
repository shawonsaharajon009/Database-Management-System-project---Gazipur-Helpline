<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'gazipur_helpline';

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:24px;background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;margin:20px;border-radius:8px;">
        <h3>Database Connection Error</h3>
        <p>Could not connect to MySQL database <strong>gazipur_helpline</strong>. Make sure XAMPP MySQL is running and you imported <code>database/gazipur_helpline.sql</code> in phpMyAdmin.</p>
    </div>');
}
$conn->set_charset('utf8mb4');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e($str): string {
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES, 'UTF-8');
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
}

function verify_csrf(): bool {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

function set_flash(string $type, string $msg): void {
    $_SESSION['flash_' . $type] = $msg;
}

function get_flash(string $type): ?string {
    $key = 'flash_' . $type;
    if (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
    return isset($_SESSION['user']['id']);
}

function is_admin(): bool {
    return isset($_SESSION['user']['role'], $_SESSION['user']['status'])
        && $_SESSION['user']['role'] === 'admin'
        && $_SESSION['user']['status'] === 'active';
}

function require_login(): void {
    if (!is_logged_in()) {
        $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
        set_flash('error', 'Please log in first to access that page.');
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void {
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        die('<div style="font-family:sans-serif;padding:30px;max-width:520px;margin:40px auto;background:#fee2e2;color:#991b1b;border-radius:10px;border:1px solid #fca5a5;">
            <h2>403 — Access Denied</h2>
            <p>You do not have Administrator privileges to view this page.</p>
            <p><a href="index.php">Return to Homepage</a></p>
        </div>');
    }
}



function validate_name(string $name): ?string {
    $name = trim($name);
    if (!preg_match('/^[a-zA-Z\s\.]{3,80}$/', $name)) {
        return 'Full name must be 3 to 80 letters (no numbers or special symbols).';
    }
    return null;
}

function validate_bd_mobile(string $mobile): ?string {
    $mobile = trim($mobile);
    if (!preg_match('/^01[3-9][0-9]{8}$/', $mobile)) {
        return 'Enter a valid 11-digit Bangladesh mobile number (e.g., 017XXXXXXXX).';
    }
    return null;
}

function validate_birth_date(string $dob): ?string {
    $dt = DateTime::createFromFormat('Y-m-d', $dob);
    if (!$dt || $dt->format('Y-m-d') !== $dob) {
        return 'Please enter a valid birth date (YYYY-MM-DD).';
    }
    $today = new DateTime('today');
    if ($dt >= $today) {
        return 'Birth date cannot be today or in the future.';
    }
    $age = $today->diff($dt)->y;
    if ($age < 13 || $age > 100) {
        return 'Age must be between 13 and 100 years old.';
    }
    return null;
}

function validate_email_optional(string $email): ?string {
    $email = strtolower(trim($email));
    if ($email === '') {
        return null;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[a-z0-9][a-z0-9._%+-]{2,}@(gmail\.com|yahoo\.com|outlook\.com|hotmail\.com|icloud\.com|[a-z0-9.-]+\.(edu\.bd|gov\.bd|ac\.bd|com\.bd|org\.bd))$/', $email)) {
        return 'Use a valid email provider (e.g., @gmail.com, @yahoo.com, @outlook.com, or .edu.bd / .ac.bd / .gov.bd).';
    }
    return null;
}

function validate_address(string $address): ?string {
    $address = trim($address);
    if (strlen($address) < 5 || strlen($address) > 180) {
        return 'Address must be between 5 and 180 characters.';
    }
    return null;
}

function validate_strong_password(string $pass): ?string {
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,64}$/', $pass)) {
        return 'Password must be at least 8 characters with 1 uppercase, 1 lowercase, and 1 number.';
    }
    return null;
}

function escape_like(string $str): string {
    return addcslashes($str, '%_\\');
}
