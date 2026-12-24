<?php $admin_tab = $admin_tab ?? 'dashboard'; ?>
<div class="page-header">
    <div>
        <h2>Gazipur Helpline — Administration Panel</h2>
        <p style="font-size:14px;color:var(--text-muted);">Role-Based Backend Management for Users, Trains, Buses, Notices, and Helplines</p>
    </div>
    <a href="index.php" class="btn btn-outline btn-sm">&larr; Back to Public Website</a>
</div>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-title">Admin Navigation</div>
        <ul class="admin-nav-list">
            <li><a href="admin_dashboard.php" class="<?php echo $admin_tab === 'dashboard' ? 'active' : ''; ?>">Overview Dashboard</a></li>
            <li><a href="admin_users.php" class="<?php echo $admin_tab === 'users' ? 'active' : ''; ?>">User Management</a></li>
            <li><a href="admin_trains.php" class="<?php echo $admin_tab === 'trains' ? 'active' : ''; ?>">Train &amp; Report Management</a></li>
            <li><a href="admin_buses.php" class="<?php echo $admin_tab === 'buses' ? 'active' : ''; ?>">Bus Route Management</a></li>
            <li><a href="admin_notices.php" class="<?php echo $admin_tab === 'notices' ? 'active' : ''; ?>">Public Notice Management</a></li>
            <li><a href="admin_helplines.php" class="<?php echo $admin_tab === 'helplines' ? 'active' : ''; ?>">Helpline Management</a></li>
        </ul>
    </aside>
    <section>
