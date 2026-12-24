<?php
require_once 'config/db.php';

$trainsPreview = $conn->query("SELECT * FROM trains ORDER BY updated_at DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);
$busesPreview = $conn->query("SELECT * FROM bus_routes WHERE approval_status = 'Approved' ORDER BY updated_at DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);
$noticesPreview = $conn->query("SELECT * FROM notices WHERE approval_status = 'Approved' ORDER BY publication_date DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);
$helplinesPreview = $conn->query("SELECT * FROM helplines ORDER BY is_verified DESC, id ASC LIMIT 4")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Home — Gazipur Helpline';
$active_nav = 'home';
include 'includes/header.php';
?>

<section class="hero-banner">
    <div>
        <h2>Welcome to Gazipur Helpline (গাজীপুর হেল্পলাইন)</h2>
        <p>
            A centralized public utility, transit, and civic support portal for Gazipur District. Browse train schedules, bus routes, public notices, regional weather, interactive geographical maps, and emergency helpline services across dedicated pages.
        </p>
    </div>
    <div>
        <a href="helplines.php" class="btn btn-danger">Emergency &amp; Service Helplines &rarr;</a>
    </div>
</section>

<div class="page-header">
    <h2>Core Citizen Services</h2>
    <span style="font-size:13.5px;color:var(--text-muted);">Select any service card to open its dedicated page</span>
</div>

<div class="grid-3" style="margin-bottom:28px;">
    <div class="service-card">
        <div>
            <h3>🚆 Train Information</h3>
            <p>View train schedules and commuter reports for Joydebpur, Tongi, Mouchak, Dhirasrom, and Hi-Tech City stations.</p>
        </div>
        <a href="trains.php" class="btn btn-primary btn-sm">Open Train Information &rarr;</a>
    </div>

    <div class="service-card">
        <div>
            <h3>🚌 Bus Route Directory</h3>
            <p>Explore local and inter-district bus operators, major stops inside Gazipur, and estimated fare ranges.</p>
        </div>
        <a href="buses.php" class="btn btn-primary btn-sm">Open Bus Directory &rarr;</a>
    </div>

    <div class="service-card">
        <div>
            <h3>📢 Public Notice Board</h3>
            <p>Read verified community notices on vaccination campaigns, local elections, road maintenance, and events.</p>
        </div>
        <a href="notices.php" class="btn btn-primary btn-sm">Open Notice Board &rarr;</a>
    </div>

    <div class="service-card">
        <div>
            <h3>☎️ Helpline Directory</h3>
            <p>Access national emergency numbers and Gazipur service directories across hospitals, police, and fire stations.</p>
        </div>
        <a href="helplines.php" class="btn btn-primary btn-sm">Open Helpline Directory &rarr;</a>
    </div>

    <div class="service-card">
        <div>
            <h3>🌦️ Weather Information</h3>
            <p>Check temperature, humidity, wind speed, and rain probability across all eight Gazipur zones.</p>
        </div>
        <a href="weather.php" class="btn btn-primary btn-sm">Open Weather Page &rarr;</a>
    </div>

    <div class="service-card">
        <div>
            <h3>🗺️ Gazipur District Map</h3>
            <p>Explore an interactive map view of key Gazipur administrative hubs, rail junctions, and industrial zones.</p>
        </div>
        <a href="map.php" class="btn btn-primary btn-sm">Open Gazipur Map &rarr;</a>
    </div>
</div>

<div class="grid-2">
    <div class="gh-card">
        <div class="gh-card-header">
            <span class="gh-card-title">Train Information Preview</span>
            <a href="trains.php" class="btn btn-outline btn-sm">View All Trains</a>
        </div>
        <div class="gh-card-body">
            <div class="table-responsive">
                <table class="gh-table">
                    <thead>
                        <tr><th>Train</th><th>Station</th><th>Departure</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trainsPreview as $t): ?>
                        <tr>
                            <td><a href="train_details.php?id=<?php echo (int)$t['id']; ?>" style="font-weight:600;color:var(--gh-green-dark);"><?php echo e($t['train_name']); ?></a></td>
                            <td><?php echo e($t['station_name']); ?></td>
                            <td><?php echo e($t['departure_time']); ?></td>
                            <td><span class="badge <?php echo $t['current_status'] === 'Delayed' ? 'badge-delayed' : 'badge-approved'; ?>"><?php echo e($t['current_status']); ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="gh-card">
        <div class="gh-card-header">
            <span class="gh-card-title">Bus Directory Preview</span>
            <a href="buses.php" class="btn btn-outline btn-sm">View All Buses</a>
        </div>
        <div class="gh-card-body">
            <div class="table-responsive">
                <table class="gh-table">
                    <thead>
                        <tr><th>Operator</th><th>Route</th><th>Fare Estimate</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($busesPreview as $b): ?>
                        <tr>
                            <td><a href="bus_details.php?id=<?php echo (int)$b['id']; ?>" style="font-weight:600;color:var(--gh-green-dark);"><?php echo e($b['operator_name']); ?></a></td>
                            <td><?php echo e($b['origin']); ?> &rarr; <?php echo e($b['destination']); ?></td>
                            <td><?php echo e($b['estimated_fare']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="gh-card">
        <div class="gh-card-header">
            <span class="gh-card-title">Latest Public Notices</span>
            <a href="notices.php" class="btn btn-outline btn-sm">All Notices</a>
        </div>
        <div class="gh-card-body">
            <?php foreach ($noticesPreview as $n): ?>
                <div style="padding-bottom:10px;margin-bottom:10px;border-bottom:1px solid var(--border-color);">
                    <span class="badge badge-approved"><?php echo e($n['category']); ?></span>
                    <a href="notice_details.php?id=<?php echo (int)$n['id']; ?>" style="font-weight:600;color:var(--text-main);margin-left:6px;"><?php echo e($n['title']); ?></a>
                    <div style="font-size:12.5px;color:var(--text-muted);margin-top:4px;">
                        Location: <?php echo e($n['location']); ?> | Date: <?php echo e(date('d M Y', strtotime($n['publication_date']))); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="gh-card">
        <div class="gh-card-header">
            <span class="gh-card-title">Helpline Directory Preview</span>
            <a href="helplines.php" class="btn btn-outline btn-sm">Open Directory</a>
        </div>
        <div class="gh-card-body">
            <div class="table-responsive">
                <table class="gh-table">
                    <thead>
                        <tr><th>Service Name</th><th>Contact</th><th>Verification</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($helplinesPreview as $h): ?>
                        <tr>
                            <td><strong><?php echo e($h['service_name']); ?></strong><br><small><?php echo e($h['location']); ?></small></td>
                            <td><strong><?php echo e($h['contact_number']); ?></strong></td>
                            <td><span class="badge <?php echo $h['is_verified'] ? 'badge-verified' : 'badge-demo'; ?>"><?php echo $h['is_verified'] ? 'Verified' : 'Demo Record'; ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="gh-card">
        <div class="gh-card-header">
            <span class="gh-card-title">Weather Information Preview</span>
            <a href="weather.php" class="btn btn-outline btn-sm">Full Weather Report</a>
        </div>
        <div class="gh-card-body">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
                <div>
                    <div style="font-size:26px;font-weight:700;color:var(--gh-green);">29.5°C — Joydebpur Sadar</div>
                    <p style="font-size:13.5px;color:var(--text-muted);">Partly Cloudy • Humidity: 74% • Wind: 12.0 km/h SE • Rain Chance: 25%</p>
                </div>
                <a href="weather.php" class="btn btn-primary btn-sm">View All 8 Zones &rarr;</a>
            </div>
        </div>
    </div>

    <div class="gh-card">
        <div class="gh-card-header">
            <span class="gh-card-title">Gazipur Geographical Map Preview</span>
            <a href="map.php" class="btn btn-outline btn-sm">Open Full Map</a>
        </div>
        <div class="gh-card-body" style="padding:0;">
            <iframe
                title="Gazipur Preview Map"
                src="https://www.openstreetmap.org/export/embed.html?bbox=90.3000%2C23.9200%2C90.4700%2C24.0600&layer=mapnik&marker=23.9999%2C90.4203"
                style="width:100%;height:175px;border:0;display:block;">
            </iframe>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
