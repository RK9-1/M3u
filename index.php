<?php
// Simple Uptime Check for Render & UptimeRobot
header('Content-Type: application/json');

$response = [
    "status" => "online",
    "service" => "RK IPTV Portal",
    "timestamp" => date('Y-m-d H:i:s'),
    "message" => "System is live."
];

echo json_encode($response);
?>
