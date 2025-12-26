<?php

header('Content-Type: application/json');

$configFile = __DIR__ . '/api-settings.json';

// Handle GET request - retrieve config
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get') {
    if (file_exists($configFile)) {
        $config = json_decode(file_get_contents($configFile), true);
        echo json_encode([
            'success' => true,
            'config' => $config
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'config' => [
                'api_key' => '',
                'affiliate_id' => '',
                'api_url' => 'https://api.clickdealer.com/api/v1/',
                'timeout' => 30
            ]
        ]);
    }
    exit;
}

// Handle POST request - save config
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    $apiKey = $_POST['api_key'] ?? '';
    $affiliateId = $_POST['affiliate_id'] ?? '';
    
    if (empty($apiKey) || empty($affiliateId)) {
        echo json_encode([
            'success' => false,
            'error' => 'API Key dan Affiliate ID harus diisi'
        ]);
        exit;
    }
    
    $config = [
        'api_key' => $apiKey,
        'affiliate_id' => $affiliateId,
        'api_url' => 'https://api.clickdealer.com/api/v1/',
        'timeout' => 30,
        'last_updated' => date('Y-m-d H:i:s')
    ];
    
    if (file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT))) {
        echo json_encode([
            'success' => true,
            'message' => 'Konfigurasi berhasil disimpan'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Gagal menyimpan konfigurasi. Periksa permission file.'
        ]);
    }
    exit;
}

// Default response for direct access (backward compatibility)
if (file_exists($configFile)) {
    $config = json_decode(file_get_contents($configFile), true);
    echo json_encode($config);
} else {
    echo json_encode([
        'api_key' => '',
        'affiliate_id' => '',
        'api_url' => 'https://api.clickdealer.com/api/v1/',
        'timeout' => 30
    ]);
}
?>
