<?php
ob_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$dataFile = __DIR__ . '/data.json';

// Auto-create data file if not exists
if (!file_exists($dataFile)) {
    @file_put_contents($dataFile, '[]');
    @chmod($dataFile, 0644);
}

// Read data with error handling
$jsonContent = @file_get_contents($dataFile);
if ($jsonContent !== false) {
    $data = json_decode($jsonContent, true);
    
    if (is_array($data)) {
        ob_clean();
        echo json_encode($data);
    } else {
        ob_clean();
        echo '[]';
    }
} else {
    ob_clean();
    echo '[]';
}

ob_end_flush();
?>
