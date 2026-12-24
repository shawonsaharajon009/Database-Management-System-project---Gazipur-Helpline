<?php
require_once 'config/db.php';

$routes = $conn->query("SELECT * FROM bus_routes WHERE approval_status = 'Approved' ORDER BY operator_name ASC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Bus Directory — Gazipur Helpline';
$active_nav = 'buses';
include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h2>Gazipur Local &amp; Inter-District Bus Directory</h2>
        <p style="font-size:14px;color:var(--text-muted);">Search bus operators, major stops inside Gazipur, and estimated fares.</p>
    </div>
    <a href="submit_bus.php" class="btn btn-primary">+ Suggest New Bus Route</a>
</div>

<div class="filter-bar">
    <div style="flex:1;">
        <label for="busSearchInput" style="font-size:13px;font-weight:600;display:block;margin-bottom:4px;">Search Bus Operator, Stop, or Destination</label>
        <input type="text" id="busSearchInput" class="form-control" placeholder="Type e.g., Balaka, Konabari, Chowrasta, Motijheel..." oninput="ajaxSearchBuses()">
    </div>
    <div>
        <button type="button" class="btn btn-primary" onclick="ajaxSearchBuses()">Search Routes</button>
    </div>
</div>

<div id="busLoadingBox" class="loading-spinner">Searching bus directory...</div>

<div class="gh-card">
    <div class="gh-card-body">
        <div class="table-responsive">
            <table class="gh-table">
                <thead>
                    <tr>
                        <th>Bus Operator</th>
                        <th>Origin &rarr; Destination</th>
                        <th>Major Stops Inside Gazipur</th>
                        <th>Estimated Fare</th>
                        <th>Operating Hours</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="busTableBody">
                    <?php foreach ($routes as $r): ?>
                    <tr>
                        <td><strong><a href="bus_details.php?id=<?php echo (int)$r['id']; ?>" style="color:var(--gh-green-dark);"><?php echo e($r['operator_name']); ?></a></strong></td>
                        <td><?php echo e($r['origin']); ?> &rarr; <?php echo e($r['destination']); ?></td>
                        <td><small><?php echo e($r['major_stops']); ?></small></td>
                        <td><strong><?php echo e($r['estimated_fare']); ?></strong></td>
                        <td><small><?php echo e($r['operating_hours']); ?></small></td>
                        <td><a href="bus_details.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-outline btn-sm">Route Details</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
