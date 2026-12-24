<?php
require_once 'config/db.php';

$zonesWeather = [
    ['zone' => 'Joydebpur Sadar', 'temp' => '29.5°C', 'condition' => 'Partly Cloudy', 'humidity' => '74%', 'wind' => '12.0 km/h SE', 'rain' => '25%'],
    ['zone' => 'Chandna Chowrasta', 'temp' => '30.2°C', 'condition' => 'Warm & Humid', 'humidity' => '78%', 'wind' => '14.5 km/h S', 'rain' => '35%'],
    ['zone' => 'Kaliakair (Hi-Tech City)', 'temp' => '28.4°C', 'condition' => 'Mostly Clear', 'humidity' => '70%', 'wind' => '10.2 km/h E', 'rain' => '15%'],
    ['zone' => 'Tongi Industrial Area', 'temp' => '31.0°C', 'condition' => 'Hazy Sunshine', 'humidity' => '80%', 'wind' => '16.0 km/h SE', 'rain' => '45%'],
    ['zone' => 'Board Bazar', 'temp' => '30.0°C', 'condition' => 'Cloudy Intervals', 'humidity' => '76%', 'wind' => '13.0 km/h S', 'rain' => '30%'],
    ['zone' => 'Konabari', 'temp' => '29.8°C', 'condition' => 'Overcast', 'humidity' => '79%', 'wind' => '15.0 km/h SE', 'rain' => '40%'],
    ['zone' => 'Sreepur / Maona', 'temp' => '27.9°C', 'condition' => 'Pleasant Breeze', 'humidity' => '68%', 'wind' => '9.5 km/h NE', 'rain' => '10%'],
    ['zone' => 'Rajendrapur Forest Belt', 'temp' => '28.1°C', 'condition' => 'Clear Sky', 'humidity' => '69%', 'wind' => '11.0 km/h E', 'rain' => '15%']
];

$page_title = 'Weather Information — Gazipur Helpline';
$active_nav = 'weather';
include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h2>Gazipur Regional Weather Information</h2>
        <p style="font-size:14px;color:var(--text-muted);">Temperature, humidity, wind speed, and rain probability across Gazipur sub-districts.</p>
    </div>
</div>

<div class="grid-4">
    <?php foreach ($zonesWeather as $w): ?>
    <div class="gh-card">
        <div class="gh-card-header">
            <span class="gh-card-title"><?php echo e($w['zone']); ?></span>
        </div>
        <div class="gh-card-body">
            <div style="font-size:28px;font-weight:700;color:var(--gh-green);margin-bottom:4px;"><?php echo e($w['temp']); ?></div>
            <div style="font-weight:600;color:#334155;margin-bottom:10px;"><?php echo e($w['condition']); ?></div>
            <div style="font-size:13.5px;color:var(--text-muted);">
                <div><strong>Humidity:</strong> <?php echo e($w['humidity']); ?></div>
                <div><strong>Wind:</strong> <?php echo e($w['wind']); ?></div>
                <div><strong>Rain Probability:</strong> <?php echo e($w['rain']); ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>
