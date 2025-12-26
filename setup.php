<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - ClickDealer Postback Tracker</title>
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
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }
        
        .status-box {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .status-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .status-error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        .status-warning {
            background: #fff3cd;
            border: 1px solid #ffeeba;
            color: #856404;
        }
        
        .check-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .check-item:last-child {
            border-bottom: none;
        }
        
        .badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #28a745;
            color: white;
        }
        
        .badge-error {
            background: #dc3545;
            color: white;
        }
        
        .url-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #dee2e6;
            margin: 10px 0;
            word-break: break-all;
        }
        
        .url-box strong {
            display: block;
            margin-bottom: 8px;
            color: #495057;
        }
        
        .url-box code {
            background: white;
            padding: 8px 12px;
            border-radius: 4px;
            display: block;
            color: #e83e8c;
            font-size: 13px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin-top: 20px;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #5568d3;
        }
        
        .steps {
            counter-reset: step;
            margin-top: 30px;
        }
        
        .step {
            padding: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 15px;
            position: relative;
            padding-left: 60px;
        }
        
        .step::before {
            counter-increment: step;
            content: counter(step);
            position: absolute;
            left: 20px;
            top: 20px;
            background: #667eea;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .step h3 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .step p {
            color: #666;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Setup ClickDealer Postback Tracker</h1>
        <p class="subtitle">Verifikasi sistem dan konfigurasi postback URL</p>
        
        <?php
        $checks = array();
        $allGood = true;
        
        // Check PHP version
        $phpVersion = phpversion();
        $checks[] = array(
            'name' => 'PHP Version',
            'status' => version_compare($phpVersion, '5.6', '>='),
            'message' => "PHP $phpVersion"
        );
        
        // Check and create data.json
        $dataFile = __DIR__ . '/data.json';
        if (!file_exists($dataFile)) {
            $created = @file_put_contents($dataFile, '[]');
            if ($created !== false) {
                @chmod($dataFile, 0644);
            }
        }
        
        $checks[] = array(
            'name' => 'data.json exists',
            'status' => file_exists($dataFile),
            'message' => file_exists($dataFile) ? 'File exists' : 'File not found'
        );
        
        // Check writable
        $isWritable = is_writable($dataFile);
        $checks[] = array(
            'name' => 'data.json writable',
            'status' => $isWritable,
            'message' => $isWritable ? 'Can write data' : 'Cannot write - check permissions'
        );
        
        // Check required files
        $requiredFiles = array('index.html', 'postback.php', 'get_data.php', 'styles.css', 'script.js');
        foreach ($requiredFiles as $file) {
            $exists = file_exists(__DIR__ . '/' . $file);
            $checks[] = array(
                'name' => $file,
                'status' => $exists,
                'message' => $exists ? 'Found' : 'Missing'
            );
            if (!$exists) $allGood = false;
        }
        
        // Get current URL
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $dir = dirname($_SERVER['PHP_SELF']);
        $baseUrl = $protocol . '://' . $host . $dir;
        
        // Remove trailing slash
        $baseUrl = rtrim($baseUrl, '/');
        
        foreach ($checks as $check) {
            if (!$check['status']) $allGood = false;
        }
        ?>
        
        <div class="status-box <?php echo $allGood ? 'status-success' : 'status-error'; ?>">
            <strong>Status Sistem:</strong>
            <?php if ($allGood): ?>
                Semua pemeriksaan berhasil! Sistem siap digunakan.
            <?php else: ?>
                Ada masalah dengan setup. Periksa item yang error di bawah.
            <?php endif; ?>
        </div>
        
        <h2 style="margin: 30px 0 15px 0; color: #333;">System Checks</h2>
        <?php foreach ($checks as $check): ?>
        <div class="check-item">
            <span><?php echo htmlspecialchars($check['name']); ?>: <?php echo htmlspecialchars($check['message']); ?></span>
            <span class="badge <?php echo $check['status'] ? 'badge-success' : 'badge-error'; ?>">
                <?php echo $check['status'] ? 'OK' : 'ERROR'; ?>
            </span>
        </div>
        <?php endforeach; ?>
        
        <?php if ($allGood): ?>
        <h2 style="margin: 30px 0 15px 0; color: #333;">Postback URLs untuk ClickDealer</h2>
        
        <div class="url-box">
            <strong>Click Postback URL:</strong>
            <code><?php echo htmlspecialchars($baseUrl); ?>/postback.php?type=click&country={country}&click_id={click_id}&campaign_id={campaign_id}&ip={ip}</code>
        </div>
        
        <div class="url-box">
            <strong>Lead/Conversion Postback URL:</strong>
            <code><?php echo htmlspecialchars($baseUrl); ?>/postback.php?type=lead&country={country}&click_id={click_id}&campaign_id={campaign_id}&revenue={payout}&ip={ip}</code>
        </div>
        
        <div class="status-box status-warning">
            <strong>Catatan:</strong> Copy URL di atas dan paste ke ClickDealer dashboard di bagian Postback Settings. Parameter {country}, {click_id}, dll akan otomatis diganti oleh ClickDealer.
        </div>
        
        <div class="steps">
            <div class="step">
                <h3>Login ke ClickDealer</h3>
                <p>Masuk ke dashboard ClickDealer dengan akun affiliate Anda</p>
            </div>
            
            <div class="step">
                <h3>Buka Campaign Settings</h3>
                <p>Pilih campaign yang ingin ditrack, lalu masuk ke settings/configuration</p>
            </div>
            
            <div class="step">
                <h3>Tambahkan Postback URL</h3>
                <p>Paste URL di atas ke bagian Postback/Tracking URL. Gunakan Click URL untuk tracking clicks dan Lead URL untuk tracking conversions</p>
            </div>
            
            <div class="step">
                <h3>Test Postback</h3>
                <p>Kunjungi test_postback.php untuk generate data dummy dan pastikan sistem berjalan dengan baik</p>
            </div>
            
            <div class="step">
                <h3>Buka Dashboard</h3>
                <p>Akses index.html untuk melihat dashboard tracking real-time</p>
            </div>
        </div>
        
        <a href="test_postback.php" class="btn">Test Postback</a>
        <a href="index.html" class="btn">Buka Dashboard</a>
        <?php else: ?>
        <div class="status-box status-error" style="margin-top: 20px;">
            <strong>Troubleshooting:</strong>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li>Pastikan semua file sudah diupload</li>
                <li>Set permission data.json ke 644 atau 666</li>
                <li>Hubungi support hosting jika masih error</li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
