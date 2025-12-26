<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Clear any output buffer to prevent whitespace before JSON
ob_clean();

$debugMode = true; // Set to false in production
$logFile = __DIR__ . '/postback-requests.log';

if ($debugMode) {
    $logEntry = date('Y-m-d H:i:s') . " - New Request\n";
    $logEntry .= "GET: " . json_encode($_GET) . "\n";
    $logEntry .= "POST: " . json_encode($_POST) . "\n";
    $logEntry .= "URL: " . (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : 'N/A') . "\n";
    $logEntry .= str_repeat('-', 80) . "\n";
    @file_put_contents($logFile, $logEntry, FILE_APPEND);
}

// Data file path
$dataFile = __DIR__ . '/data.json';

// Auto-create data file if not exists
if (!file_exists($dataFile)) {
    $created = @file_put_contents($dataFile, '[]');
    if ($created === false) {
        $error = array(
            'status' => 'error',
            'message' => 'Cannot create data.json. Please create empty data.json file manually with [] content and set permission to 644'
        );
        if ($debugMode) {
            @file_put_contents($logFile, date('Y-m-d H:i:s') . " - ERROR: " . $error['message'] . "\n", FILE_APPEND);
        }
        echo json_encode($error);
        exit;
    }
    @chmod($dataFile, 0644);
}

// Check if file is writable
if (!is_writable($dataFile)) {
    $error = array(
        'status' => 'error',
        'message' => 'data.json is not writable. Please set permission to 644'
    );
    if ($debugMode) {
        @file_put_contents($logFile, date('Y-m-d H:i:s') . " - ERROR: " . $error['message'] . "\n", FILE_APPEND);
    }
    echo json_encode($error);
    exit;
}

$params = array_merge($_GET, $_POST);

// Get parameters from ClickDealer postback
$type = isset($params['type']) ? $params['type'] : 'click';
$country = isset($params['country']) ? strtoupper($params['country']) : 'XX';
$click_id = isset($params['click_id']) ? $params['click_id'] : '';
$campaign_id = isset($params['campaign_id']) ? $params['campaign_id'] : '';
$revenue = isset($params['revenue']) ? floatval($params['revenue']) : 0;

$ip = '';
if (isset($params['ip'])) {
    $ip = $params['ip'];
} elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
} elseif (isset($_SERVER['REMOTE_ADDR'])) {
    $ip = $_SERVER['REMOTE_ADDR'];
} else {
    $ip = 'Unknown';
}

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

if ($debugMode) {
    @file_put_contents($logFile, date('Y-m-d H:i:s') . " - Processed Data: " . json_encode($data) . "\n\n", FILE_APPEND);
}

// Read existing data with error handling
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

// Keep only last 10000 records to prevent file from getting too large
if (count($existingData) > 10000) {
    $existingData = array_slice($existingData, 0, 10000);
}

// Save data with error handling
$saved = @file_put_contents($dataFile, json_encode($existingData));
if ($saved === false) {
    $error = array(
        'status' => 'error',
        'message' => 'Failed to save data. Check file permissions.'
    );
    if ($debugMode) {
        @file_put_contents($logFile, date('Y-m-d H:i:s') . " - ERROR: " . $error['message'] . "\n", FILE_APPEND);
    }
    echo json_encode($error);
    exit;
}

// Return success response
echo json_encode(array(
    'status' => 'success',
    'message' => 'Postback received',
    'data' => $data
));

exit;
