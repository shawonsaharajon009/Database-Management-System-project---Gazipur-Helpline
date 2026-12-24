<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $_SESSION = [];
    session_destroy();
    session_start();
    set_flash('success', 'You have been logged out safely.');
}
header('Location: index.php');
exit;
