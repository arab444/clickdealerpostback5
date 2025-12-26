<?php
/**
 * System Health Check
 * Cek status sistem dan troubleshoot masalah
 */

header('Content-Type: text/html; charset=utf-8');

$checks = [];
$hasError = false;

// 1. Check PHP Version
$phpVersion = phpversion();
$checks[] = [
    'name' => 'PHP Version',
    'status' => version_compare($phpVersion, '5.6.0', '>='),
    'message' => "PHP $phpVersion",
    'fix' => 'Upgrade hosting atau gunakan hosting lain yang support PHP 5.6+'
];

// 2. Check if data.json exists
$dataFile = 'data.json';
$checks[] = [
    'name' => 'data.json exists',
    'status' => file_exists($dataFile),
    'message' => file_exists($dataFile) ? 'File ditemukan' : 'File tidak ada',
    'fix' => 'Buat file data.json manual dengan isi []'
];

// 3. Check if data.json is readable
if (file_exists($dataFile)) {
    $checks[] = [
        'name' => 'data.json readable',
        'status' => is_readable($dataFile),
        'message' => is_readable($dataFile) ? 'Bisa dibaca' : 'Tidak bisa dibaca',
        'fix' => 'Set permission file ke 644 atau 666'
    ];
}

// 4. Check if data.json is writable
if (file_exists($dataFile)) {
    $checks[] = [
        'name' => 'data.json writable',
        'status' => is_writable($dataFile),
        'message' => is_writable($dataFile) ? 'Bisa ditulis' : 'Tidak bisa ditulis',
        'fix' => 'Set permission file ke 666 via File Manager'
    ];
}

// 5. Check data.json content
if (file_exists($dataFile) && is_readable($dataFile)) {
    $content = file_get_contents($dataFile);
    $data = json_decode($content, true);
    $checks[] = [
        'name' => 'data.json valid',
        'status' => $data !== null,
        'message' => $data !== null ? 'Format JSON valid' : 'Format JSON tidak valid',
        'fix' => 'Edit data.json, isi dengan [] (kurung siku kosong)'
    ];
    
    if ($data !== null) {
        $checks[] = [
            'name' => 'Total records',
            'status' => true,
            'message' => count($data) . ' records',
            'fix' => ''
        ];
    }
}

// 6. Check if postback.php exists
$checks[] = [
    'name' => 'postback.php exists',
    'status' => file_exists('postback.php'),
    'message' => file_exists('postback.php') ? 'File ditemukan' : 'File tidak ada',
    'fix' => 'Re-upload file postback.php'
];

// 7. Check if get_data.php exists
$checks[] = [
    'name' => 'get_data.php exists',
    'status' => file_exists('get_data.php'),
    'message' => file_exists('get_data.php') ? 'File ditemukan' : 'File tidak ada',
    'fix' => 'Re-upload file get_data.php'
];

// 8. Check JSON extension
$checks[] = [
    'name' => 'JSON extension',
    'status' => function_exists('json_encode'),
    'message' => function_exists('json_encode') ? 'Available' : 'Not available',
    'fix' => 'Hubungi support hosting untuk enable JSON extension'
];

// 9. Check disk space (if possible)
if (function_exists('disk_free_space')) {
    $freeSpace = disk_free_space('.');
    $checks[] = [
        'name' => 'Disk space',
        'status' => $freeSpace > 1048576, // 1MB
        'message' => round($freeSpace / 1048576, 2) . ' MB free',
        'fix' => 'Hapus file tidak terpakai atau upgrade hosting'
    ];
}

// Check if any error
foreach ($checks as $check) {
    if (!$check['status']) {
        $hasError = true;
        break;
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Health Check - ClickDealer Tracker</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .status-ok {
            background: #d4edda;
            color: #155724;
        }
        
        .status-error {
            background: #f8d7da;
            color: #721c24;
        }
        
        .check-item {
            display: flex;
            align-items: flex-start;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            background: #f8f9fa;
        }
        
        .check-icon {
            font-size: 24px;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .check-content {
            flex: 1;
        }
        
        .check-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .check-message {
            color: #666;
            font-size: 14px;
        }
        
        .check-fix {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
            padding: 8px;
            background: #fff3cd;
            border-radius: 4px;
            border-left: 3px solid #ffc107;
        }
        
        .actions {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-top: 20px;
            border-radius: 4px;
        }
        
        .info-box p {
            color: #0c5460;
            line-height: 1.6;
            margin-bottom: 10px;
        }
        
        .info-box p:last-child {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>System Health Check</h1>
            <p class="subtitle">Diagnostic dan troubleshooting sistem postback tracker</p>
            
            <?php if ($hasError): ?>
                <div class="status-badge status-error">ADA MASALAH DITEMUKAN</div>
            <?php else: ?>
                <div class="status-badge status-ok">SEMUA SISTEM NORMAL</div>
            <?php endif; ?>
            
            <div class="checks">
                <?php foreach ($checks as $check): ?>
                    <div class="check-item">
                        <div class="check-icon">
                            <?php echo $check['status'] ? '✅' : '❌'; ?>
                        </div>
                        <div class="check-content">
                            <div class="check-name"><?php echo $check['name']; ?></div>
                            <div class="check-message"><?php echo $check['message']; ?></div>
                            <?php if (!$check['status'] && !empty($check['fix'])): ?>
                                <div class="check-fix">
                                    <strong>Solusi:</strong> <?php echo $check['fix']; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (!$hasError): ?>
                <div class="info-box">
                    <p><strong>Sistem Berjalan Normal!</strong></p>
                    <p>Semua komponen berfungsi dengan baik. Anda bisa langsung menggunakan postback tracker.</p>
                </div>
            <?php endif; ?>
            
            <div class="actions">
                <a href="index.html" class="btn btn-primary">Buka Dashboard</a>
                <a href="test_postback.php" class="btn btn-success">Test Postback</a>
                <a href="setup.php" class="btn btn-warning">Setup Wizard</a>
                <a href="check-system.php" class="btn" style="background: #6c757d; color: white;">Refresh Check</a>
            </div>
        </div>
        
        <div class="card">
            <h2 style="color: #667eea; margin-bottom: 15px; font-size: 20px;">Quick Actions</h2>
            
            <div style="margin-bottom: 15px;">
                <strong>Test Postback Manual:</strong>
                <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin-top: 5px; font-family: monospace; font-size: 12px; word-break: break-all;">
                    <?php echo 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/postback.php?type=lead&country=ID&click_id=TEST123&campaign_id=CAMP001&revenue=5.50'; ?>
                </div>
                <a href="postback.php?type=lead&country=ID&click_id=TEST<?php echo time(); ?>&campaign_id=CAMP001&revenue=5.50" 
                   class="btn btn-success" 
                   style="margin-top: 10px; font-size: 14px; padding: 8px 16px;">
                    Klik Untuk Test
                </a>
            </div>
            
            <div style="margin-bottom: 15px;">
                <strong>Your Postback URL for ClickDealer:</strong>
                <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin-top: 5px; font-family: monospace; font-size: 11px; word-break: break-all;">
                    <?php echo 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/postback.php?type=lead&country={country}&click_id={click_id}&campaign_id={campaign_id}&revenue={payout}&ip={ip}'; ?>
                </div>
            </div>
            
            <div>
                <strong>Documentation:</strong>
                <div style="margin-top: 10px;">
                    <a href="README.md" style="color: #667eea; text-decoration: none;">README.md</a> |
                    <a href="CARA-DEPLOY.md" style="color: #667eea; text-decoration: none;">CARA-DEPLOY.md</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
