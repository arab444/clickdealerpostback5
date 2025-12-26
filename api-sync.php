<?php
ob_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

@include_once __DIR__ . '/clickdealer-api.php';

$dataFile = __DIR__ . '/data.json';
$syncLogFile = __DIR__ . '/sync-log.json';

// Get request parameters
$action = $_GET['action'] ?? 'sync';
$startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-7 days'));
$endDate = $_GET['end_date'] ?? date('Y-m-d');

if (!class_exists('ClickDealerAPI')) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'error' => 'API class not found. Please ensure clickdealer-api.php exists.'
    ]);
    ob_end_flush();
    exit;
}

$api = new ClickDealerAPI();

// Check if API is configured
if (!$api->isConfigured()) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'error' => 'API not configured. Please set up API credentials in api-config.html'
    ]);
    ob_end_flush();
    exit;
}

switch ($action) {
    case 'sync':
        // Sync conversions from ClickDealer API
        $result = $api->getConversions($startDate, $endDate);
        
        if (!$result['success']) {
            ob_clean();
            echo json_encode($result);
            ob_end_flush();
            exit;
        }
        
        // Load existing data
        $existingData = [];
        if (file_exists($dataFile)) {
            $existingData = json_decode(file_get_contents($dataFile), true) ?: [];
        }
        
        $syncedCount = 0;
        $conversions = $result['data']['conversions'] ?? [];
        
        foreach ($conversions as $conversion) {
            // Check if already exists by click_id
            $exists = false;
            foreach ($existingData as $item) {
                if ($item['click_id'] === $conversion['click_id']) {
                    $exists = true;
                    break;
                }
            }
            
            if (!$exists) {
                // Add new conversion
                $existingData[] = [
                    'timestamp' => $conversion['conversion_date'] ?? date('Y-m-d H:i:s'),
                    'type' => 'lead',
                    'country' => $conversion['country'] ?? 'US',
                    'click_id' => $conversion['click_id'] ?? '',
                    'campaign_id' => $conversion['offer_id'] ?? '',
                    'revenue' => $conversion['payout'] ?? '0',
                    'ip' => $conversion['ip_address'] ?? '',
                    'source' => 'api_sync'
                ];
                $syncedCount++;
            }
        }
        
        // Save updated data
        file_put_contents($dataFile, json_encode($existingData, JSON_PRETTY_PRINT));
        
        // Log sync
        $syncLog = [
            'timestamp' => date('Y-m-d H:i:s'),
            'action' => 'sync_conversions',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_found' => count($conversions),
            'new_synced' => $syncedCount
        ];
        
        $logs = file_exists($syncLogFile) ? json_decode(file_get_contents($syncLogFile), true) : [];
        $logs[] = $syncLog;
        file_put_contents($syncLogFile, json_encode($logs, JSON_PRETTY_PRINT));
        
        ob_clean();
        echo json_encode([
            'success' => true,
            'synced' => $syncedCount,
            'total' => count($conversions),
            'message' => "Successfully synced {$syncedCount} new conversions"
        ]);
        break;
        
    case 'statistics':
        // Get statistics from API
        $result = $api->getStatistics($startDate, $endDate);
        ob_clean();
        echo json_encode($result);
        break;
        
    case 'offers':
        // Get offers list
        $result = $api->getOffers();
        ob_clean();
        echo json_encode($result);
        break;
        
    case 'validate':
        // Validate specific conversion
        $clickId = $_GET['click_id'] ?? '';
        if (empty($clickId)) {
            ob_clean();
            echo json_encode(['success' => false, 'error' => 'click_id required']);
            ob_end_flush();
            exit;
        }
        $result = $api->validateConversion($clickId);
        ob_clean();
        echo json_encode($result);
        break;
        
    default:
        ob_clean();
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}

ob_end_flush();
?>
