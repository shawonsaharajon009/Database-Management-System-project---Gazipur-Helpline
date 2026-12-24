<?php
require_once 'config/db.php';

$trains = $conn->query("SELECT * FROM trains ORDER BY departure_time ASC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Train Information — Gazipur Helpline';
$active_nav = 'trains';
include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h2>Gazipur Railway Station Train Information</h2>
        <p style="font-size:14px;color:var(--text-muted);">Train schedules and commuter updates for Joydebpur, Tongi, Mouchak, Dhirasrom, and Hi-Tech City.</p>
    </div>
    <a href="submit_train.php" class="btn btn-primary">+ Submit Train Status Report</a>
</div>

<div class="filter-bar">
    <div style="flex:2;min-width:220px;">
        <label for="trainSearchInput" style="font-size:13px;font-weight:600;display:block;margin-bottom:4px;">Search Train Name, Code, or Route</label>
        <input type="text" id="trainSearchInput" class="form-control" placeholder="Type e.g., Jamuna, Turag, Rajshahi..." oninput="ajaxSearchTrains()">
    </div>
    <div style="flex:1;min-width:180px;">
        <label for="trainStationSelect" style="font-size:13px;font-weight:600;display:block;margin-bottom:4px;">Station</label>
        <select id="trainStationSelect" class="form-control" onchange="ajaxSearchTrains()">
            <option value="All">All Gazipur Stations</option>
            <option value="Joydebpur Junction">Joydebpur Junction</option>
            <option value="Tongi Junction">Tongi Junction</option>
            <option value="Mouchak Station">Mouchak Station</option>
            <option value="Bangabandhu Hi-Tech City">Bangabandhu Hi-Tech City</option>
            <option value="Dhirasrom Station">Dhirasrom Station</option>
        </select>
    </div>
    <div style="flex:1;min-width:150px;">
        <label for="trainStatusSelect" style="font-size:13px;font-weight:600;display:block;margin-bottom:4px;">Status</label>
        <select id="trainStatusSelect" class="form-control" onchange="ajaxSearchTrains()">
            <option value="All">All Statuses</option>
            <option value="On Time">On Time</option>
            <option value="Delayed">Delayed</option>
            <option value="Arrived">Arrived</option>
            <option value="Departed">Departed</option>
        </select>
    </div>
    <div>
        <button type="button" class="btn btn-primary" onclick="ajaxSearchTrains()">Search</button>
    </div>
</div>

<div id="trainLoadingBox" class="loading-spinner">Searching train database...</div>

<div class="gh-card">
    <div class="gh-card-body">
        <div class="table-responsive">
            <table class="gh-table">
                <thead>
                    <tr>
                        <th>Train Name &amp; Code</th>
                        <th>Gazipur Station</th>
                        <th>Origin &rarr; Destination</th>
                        <th>Schedule</th>
                        <th>Platform</th>
                        <th>Current Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="trainTableBody">
                    <?php foreach ($trains as $t): ?>
                    <tr>
                        <td><strong><a href="train_details.php?id=<?php echo (int)$t['id']; ?>" style="color:var(--gh-green-dark);"><?php echo e($t['train_name']); ?> (<?php echo e($t['train_code']); ?>)</a></strong></td>
                        <td><?php echo e($t['station_name']); ?></td>
                        <td><?php echo e($t['origin']); ?> &rarr; <?php echo e($t['destination']); ?></td>
                        <td>Dep: <?php echo e($t['departure_time']); ?><br><small>Arr: <?php echo e($t['arrival_time']); ?></small></td>
                        <td>PF #<?php echo e($t['platform_no']); ?></td>
                        <td>
                            <span class="badge <?php echo $t['current_status'] === 'Delayed' ? 'badge-delayed' : 'badge-approved'; ?>"><?php echo e($t['current_status']); ?></span><br>
                            <small><?php echo (int)$t['delay_minutes'] > 0 ? (int)$t['delay_minutes'] . ' mins delay' : 'On Schedule'; ?></small>
                        </td>
                        <td><a href="train_details.php?id=<?php echo (int)$t['id']; ?>" class="btn btn-outline btn-sm">View Details</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
