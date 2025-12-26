<?php
// Simple postback endpoint without JavaScript dependency
// For ClickDealer server-to-server postback

// Prevent any output buffering
ob_start();

// Data file path
$dataFile = __DIR__ . '/data.json';

// Create data file if not exists
if (!file_exists($dataFile)) {
    @file_put_contents($dataFile, '[]');
    @chmod($dataFile, 0666);
}

// Get all parameters (support both GET and POST)
$params = array_merge($_GET, $_POST);

// Extract ClickDealer parameters
$type = isset($params['type']) ? $params['type'] : 'click';
$country = isset($params['country']) ? strtoupper($params['country']) : 'XX';
$click_id = isset($params['click_id']) ? $params['click_id'] : (isset($params['clickid']) ? $params['clickid'] : '');
$campaign_id = isset($params['campaign_id']) ? $params['campaign_id'] : (isset($params['offer_id']) ? $params['offer_id'] : '');
$revenue = isset($params['revenue']) ? floatval($params['revenue']) : (isset($params['payout']) ? floatval($params['payout']) : 0);

// Get IP address
$ip = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'Unknown');

// Create data entry
$data = array(
    'timestamp' => date('Y-m-d H:i:s'),
    'type' => $type,
    'country' => $country,
    'click_id' => $click_id,
    'campaign_id' => $campaign_id,
    'revenue' => number_format($revenue, 2, '.', ''),
    'ip' => $ip
);

// Read existing data
$existingData = array();
$jsonContent = @file_get_contents($dataFile);
if ($jsonContent !== false) {
    $decoded = json_decode($jsonContent, true);
    if (is_array($decoded)) {
        $existingData = $decoded;
    }
}

// Add new data
array_unshift($existingData, $data);

// Limit to 10000 records
if (count($existingData) > 10000) {
    $existingData = array_slice($existingData, 0, 10000);
}

// Save data
@file_put_contents($dataFile, json_encode($existingData));

// Clear output buffer
ob_end_clean();

// Send plain text response (no JSON, no HTML, no JavaScript required)
header('Content-Type: text/plain');
echo 'OK';
exit;
