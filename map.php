<?php
require_once 'config/db.php';

$areas = [
    ['name' => 'Joydebpur Sadar', 'lat' => 23.9999, 'lng' => 90.4203, 'type' => 'Administrative Center & Rail Junction', 'info' => 'District headquarters, Rani Bilashmoni School, and main rail junction.'],
    ['name' => 'Chandna Chowrasta', 'lat' => 23.9896, 'lng' => 90.3812, 'type' => 'Major Highway Intersection', 'info' => 'Home to Jagroto Chowrangi monument and Dhaka-Mymensingh / Dhaka-Tangail highway split.'],
    ['name' => 'Tongi', 'lat' => 23.8915, 'lng' => 90.4023, 'type' => 'Industrial & Transit Gateway', 'info' => 'Southern gateway to Gazipur bordering Dhaka, featuring Tongi Junction and industrial zone.'],
    ['name' => 'Board Bazar', 'lat' => 23.9475, 'lng' => 90.3820, 'type' => 'Educational & Commercial Hub', 'info' => 'Location of National University Bangladesh and major highway bus stops.'],
    ['name' => 'Konabari', 'lat' => 24.0076, 'lng' => 90.3340, 'type' => 'Industrial Zone', 'info' => 'Major garments and manufacturing hub along the Tangail highway corridor.'],
    ['name' => 'Kaliakair', 'lat' => 24.0754, 'lng' => 90.2170, 'type' => 'Technology & Industrial Upazila', 'info' => 'Location of Bangabandhu Hi-Tech City, Chandra intersection, and UFTB campus.'],
    ['name' => 'Sreepur', 'lat' => 24.2005, 'lng' => 90.4678, 'type' => 'Northern Upazila & Eco-Tourism', 'info' => 'Includes Maona Chowrasta and Bhawal forest belt.'],
    ['name' => 'Rajendrapur', 'lat' => 24.0886, 'lng' => 90.4192, 'type' => 'Cantonment & National Park', 'info' => 'Bhawal National Park and Rajendrapur Railway Station.']
];

$page_title = 'Gazipur Map — Gazipur Helpline';
$active_nav = 'map';
include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h2>Gazipur District Geographical Map &amp; Major Areas</h2>
        <p style="font-size:14px;color:var(--text-muted);">Click any Gazipur location on the right to focus the interactive map and pin marker.</p>
    </div>
</div>

<div class="grid-sidebar">
    <div class="gh-card">
        <div class="gh-card-header">
            <span class="gh-card-title" id="activeMapZoneTitle">Selected Location: Joydebpur Sadar</span>
            <a href="https://www.openstreetmap.org/#map=11/24.0150/90.3850" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Open Larger Map</a>
        </div>
        <div class="gh-card-body" style="padding:0;">
            <iframe
                id="gazipurOsmFrame"
                class="map-frame-box"
                title="Gazipur District Interactive Map"
                src="https://www.openstreetmap.org/export/embed.html?bbox=90.3953%2C23.9749%2C90.4453%2C24.0249&layer=mapnik&marker=23.9999%2C90.4203">
            </iframe>
        </div>
    </div>

    <div class="gh-card">
        <div class="gh-card-header">
            <span class="gh-card-title">Major Locations in Gazipur (8 Zones)</span>
        </div>
        <div class="gh-card-body">
            <?php foreach ($areas as $idx => $a): ?>
                <div class="map-area-item <?php echo $idx === 0 ? 'active-zone' : ''; ?>"
                     onclick="focusGazipurZone(<?php echo $a['lat']; ?>, <?php echo $a['lng']; ?>, '<?php echo e($a['name']); ?>', this)">
                    <strong style="color:var(--gh-green-dark);"><?php echo e($a['name']); ?></strong>
                    <span class="badge badge-approved" style="font-size:11px;margin-left:6px;"><?php echo e($a['type']); ?></span>
                    <p style="font-size:12.5px;color:var(--text-muted);margin-top:4px;"><?php echo e($a['info']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
