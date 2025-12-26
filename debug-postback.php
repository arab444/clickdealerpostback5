<?php
header('Content-Type: text/html; charset=utf-8');

// File untuk menyimpan log debug
$logFile = __DIR__ . '/postback-debug.log';

// Tangkap semua data yang masuk
$timestamp = date('Y-m-d H:i:s');
$method = $_SERVER['REQUEST_METHOD'];
$fullUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

// Kumpulkan semua data
$logData = array(
    'timestamp' => $timestamp,
    'method' => $method,
    'full_url' => $fullUrl,
    'get_params' => $_GET,
    'post_params' => $_POST,
    'headers' => getallheaders(),
    'raw_input' => file_get_contents('php://input'),
    'server_info' => array(
        'REMOTE_ADDR' => $_SERVER['REMOTE_ADDR'] ?? '',
        'HTTP_USER_AGENT' => $_SERVER['HTTP_USER_AGENT'] ?? '',
        'REQUEST_URI' => $_SERVER['REQUEST_URI'] ?? ''
    )
);

// Tulis ke file log
$logEntry = "\n" . str_repeat('=', 80) . "\n";
$logEntry .= "POSTBACK REQUEST - " . $timestamp . "\n";
$logEntry .= str_repeat('=', 80) . "\n";
$logEntry .= "Method: " . $method . "\n";
$logEntry .= "Full URL: " . $fullUrl . "\n\n";
$logEntry .= "GET Parameters:\n" . print_r($_GET, true) . "\n";
$logEntry .= "POST Parameters:\n" . print_r($_POST, true) . "\n";
$logEntry .= "Headers:\n" . print_r(getallheaders(), true) . "\n";
$logEntry .= str_repeat('=', 80) . "\n\n";

@file_put_contents($logFile, $logEntry, FILE_APPEND);

// Tampilkan output HTML
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Postback - ClickDealer Tracker</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .timestamp {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }
        .section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        .section h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .param-table {
            width: 100%;
            border-collapse: collapse;
        }
        .param-table td {
            padding: 10px;
            border-bottom: 1px solid #e0e0e0;
        }
        .param-table td:first-child {
            font-weight: bold;
            color: #667eea;
            width: 200px;
        }
        .param-table td:last-child {
            color: #333;
            word-break: break-all;
        }
        .status {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 20px;
        }
        .status.success {
            background: #d4edda;
            color: #155724;
        }
        .status.warning {
            background: #fff3cd;
            color: #856404;
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert.info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .alert.warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #5568d3;
        }
        .log-section {
            background: #2d3748;
            color: #e2e8f0;
            padding: 20px;
            border-radius: 10px;
            font-family: monospace;
            font-size: 13px;
            line-height: 1.6;
            overflow-x: auto;
            max-height: 400px;
            overflow-y: auto;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
            color: #e83e8c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Debug Postback Tracker</h1>
        <div class="timestamp">Request diterima pada: <?php echo $timestamp; ?></div>

        <?php if (empty($_GET) && empty($_POST)): ?>
            <div class="alert warning">
                <strong>Peringatan!</strong> Tidak ada parameter GET atau POST yang diterima. 
                Ini mungkin request manual atau ClickDealer belum mengirim data.
            </div>
        <?php else: ?>
            <div class="status success">Request Diterima!</div>
        <?php endif; ?>

        <div class="alert info">
            <strong>URL Debug ini:</strong><br>
            <code><?php echo $fullUrl; ?></code><br><br>
            <strong>Gunakan URL ini di ClickDealer:</strong><br>
            <code><?php echo rtrim(str_replace('debug-postback.php', 'postback.php', $fullUrl), '?'); ?>?type=lead&country={country}&click_id={click_id}&campaign_id={campaign_id}&revenue={payout}</code>
        </div>

        <div class="section">
            <h2>GET Parameters (dari URL)</h2>
            <?php if (!empty($_GET)): ?>
                <table class="param-table">
                    <?php foreach ($_GET as $key => $value): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($key); ?></td>
                            <td><?php echo htmlspecialchars($value); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <div class="empty-state">Tidak ada parameter GET</div>
            <?php endif; ?>
        </div>

        <div class="section">
            <h2>POST Parameters</h2>
            <?php if (!empty($_POST)): ?>
                <table class="param-table">
                    <?php foreach ($_POST as $key => $value): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($key); ?></td>
                            <td><?php echo htmlspecialchars($value); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <div class="empty-state">Tidak ada parameter POST</div>
            <?php endif; ?>
        </div>

        <div class="section">
            <h2>Request Info</h2>
            <table class="param-table">
                <tr>
                    <td>Method</td>
                    <td><?php echo $method; ?></td>
                </tr>
                <tr>
                    <td>IP Address</td>
                    <td><?php echo $_SERVER['REMOTE_ADDR'] ?? 'Unknown'; ?></td>
                </tr>
                <tr>
                    <td>User Agent</td>
                    <td><?php echo $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'; ?></td>
                </tr>
                <tr>
                    <td>Full URL</td>
                    <td><?php echo $fullUrl; ?></td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h2>Log History (Semua Request)</h2>
            <?php if (file_exists($logFile)): ?>
                <div class="log-section">
                    <?php echo nl2br(htmlspecialchars(file_get_contents($logFile))); ?>
                </div>
            <?php else: ?>
                <div class="empty-state">Belum ada log request</div>
            <?php endif; ?>
        </div>

        <a href="index.html" class="btn">Lihat Dashboard</a>
        <a href="check-system.php" class="btn" style="background: #48bb78;">System Check</a>
    </div>

    <script>
        // Auto scroll log ke bawah
        const logSection = document.querySelector('.log-section');
        if (logSection) {
            logSection.scrollTop = logSection.scrollHeight;
        }
    </script>
</body>
</html>
