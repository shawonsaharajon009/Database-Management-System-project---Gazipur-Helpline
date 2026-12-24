<?php
$page_title = $page_title ?? 'Gazipur Helpline';
$active_nav = $active_nav ?? '';
$user = current_user();
$flash_success = get_flash('success');
$flash_error = get_flash('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> — গাজীপুর হেল্পলাইন</title>
    <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>
    <div class="gh-watermark"></div>

    <div class="top-utility-bar">
        <div>
            <strong>GAZIPUR HELPLINE (গাজীপুর হেল্পলাইন)</strong> | Regional Civic, Transit &amp; Public Service Directory
        </div>
        <div>
            জাতীয় জরুরি সেবা: ৯৯৯ &nbsp;|&nbsp; সরকারি তথ্য ও সেবা: ৩৩৩
        </div>
    </div>

    <header class="main-header">
        <a href="index.php" class="brand-box">
            <img src="assets/gazipur_helpline_logo.svg" alt="Gazipur Helpline Logo" class="brand-logo">
            <div class="brand-title">
                <h1>GAZIPUR HELPLINE</h1>
                <p>গাজীপুর জেলা সমন্বিত নাগরিক সহায়তা, ট্রেন, বাস, আবহাওয়া ও জরুরি তথ্য বাতায়ন</p>
            </div>
        </a>

        <div class="header-actions">
            <?php if ($user): ?>
                <span class="user-pill">● <?php echo e($user['name']); ?> (<?php echo e(ucfirst($user['role'])); ?>)</span>
                <a href="dashboard.php" class="btn btn-outline btn-sm">My Dashboard</a>
                <?php if (is_admin()): ?>
                    <a href="admin_dashboard.php" class="btn btn-primary btn-sm">Admin Panel</a>
                <?php endif; ?>
                <form action="logout.php" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary btn-sm">Login</a>
                <a href="register.php" class="btn btn-outline btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </header>

    <nav class="main-nav">
        <a href="index.php" class="nav-link <?php echo $active_nav === 'home' ? 'active' : ''; ?>">Home</a>
        <a href="trains.php" class="nav-link <?php echo $active_nav === 'trains' ? 'active' : ''; ?>">Train Information</a>
        <a href="buses.php" class="nav-link <?php echo $active_nav === 'buses' ? 'active' : ''; ?>">Bus Directory</a>
        <a href="notices.php" class="nav-link <?php echo $active_nav === 'notices' ? 'active' : ''; ?>">Public Notices</a>
        <a href="helplines.php" class="nav-link <?php echo $active_nav === 'helplines' ? 'active' : ''; ?>">Helpline Directory</a>
        <a href="weather.php" class="nav-link <?php echo $active_nav === 'weather' ? 'active' : ''; ?>">Weather</a>
        <a href="map.php" class="nav-link <?php echo $active_nav === 'map' ? 'active' : ''; ?>">Gazipur Map</a>
        <?php if ($user): ?>
            <a href="dashboard.php" class="nav-link <?php echo $active_nav === 'dashboard' ? 'active' : ''; ?>">User Dashboard</a>
        <?php endif; ?>
    </nav>

    <div class="news-ticker-strip">
        <span class="ticker-badge">জরুরি আপডেট</span>
        <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();">
            [রেলওয়ে] জয়দেবপুর জংশনে যমুনা এক্সপ্রেস (৭৪৫) ২০ মিনিট বিলম্বে চলাচল করছে &nbsp;|&nbsp; [নোটিশ] রানী বিলাসমণি সরকারি বালক উচ্চ বিদ্যালয়ে জাতীয় পোলিও ক্যাম্পেইন &nbsp;|&nbsp; [হেল্পলাইন] জাতীয় জরুরি সেবা ৯৯৯ এবং সরকারি তথ্য সেবা ৩৩৩।
        </marquee>
    </div>

    <main class="content-container">
        <?php if ($flash_success): ?>
            <div class="alert alert-success"><?php echo e($flash_success); ?></div>
        <?php endif; ?>
        <?php if ($flash_error): ?>
            <div class="alert alert-error"><?php echo e($flash_error); ?></div>
        <?php endif; ?>
