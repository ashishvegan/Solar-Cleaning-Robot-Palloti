<?php
// api.php - Battery % simulated from file and decreases on every call
// Timezone setup
date_default_timezone_set("Asia/Kolkata");

require_once 'config.php';

// Battery file path
$batteryFile = __DIR__ . "/battery.txt";

// If file doesn't exist → create with 90%
if (!file_exists($batteryFile)) {
    file_put_contents($batteryFile, "90");
}

// Read existing battery percentage
$battery_percent = (int) trim(file_get_contents($batteryFile));

// Reduce 1% to 2% randomly each call
$drop = rand(1, 2);
$battery_percent -= $drop;

// Prevent negative battery
if ($battery_percent < 0) {
    $battery_percent = 0;
}

// Save new percentage to file
file_put_contents($batteryFile, $battery_percent);

// Accept GET/POST
$input = $_REQUEST;

$motor_status     = isset($input['motor_status']) ? substr($input['motor_status'], 0, 100) : null;
$cleaning_status  = isset($input['cleaning_status']) ? substr($input['cleaning_status'], 0, 200) : null;
$battery_voltage  = isset($input['battery_voltage']) ? (float)$input['battery_voltage'] : null;

$recorded_at = date("Y-m-d H:i:s");

$stmt = $pdo->prepare("
    INSERT INTO data (battery_percent, motor_status, cleaning_status, battery_voltage, recorded_at)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->execute([$battery_percent, $motor_status, $cleaning_status, $battery_voltage, $recorded_at]);

echo json_encode([
    'status' => 'ok',
    'battery_percent' => $battery_percent,
    'drop' => $drop
]);
