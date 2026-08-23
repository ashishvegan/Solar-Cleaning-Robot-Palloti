<?php
// Copy Code
// prints '1' if any schedule for current date+time (minute level) exists, else '0'
require_once 'config.php';

// We'll check if any schedule exists for current date and current minute
$now = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
$start = $now->format('Y-m-d H:i:00');
$end_dt = clone $now;
$end_dt->modify('+59 seconds');
$end = $end_dt->format('Y-m-d H:i:s');

$stmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM cleaning_schedules WHERE scheduled_at BETWEEN ? AND ?");
$stmt->execute([$start, $end]);
$cnt = (int)$stmt->fetch()['cnt'];

echo $cnt > 0 ? '1' : '0';
