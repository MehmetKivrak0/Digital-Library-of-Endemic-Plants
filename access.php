<?php
session_start();
require_once 'config.php';

// Generate or retrieve session token
if (!isset($_SESSION['access_token'])) {
    $_SESSION['access_token'] = bin2hex(random_bytes(16));
    $_SESSION['access_time'] = time();
}

// Get server information for link generation
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$base_path = rtrim(dirname($_SERVER['PHP_SELF']), '/');
$full_url = $protocol . '://' . $host . $base_path . '/index.php';

// For mobile data access, show local IP
$local_ip = gethostbyname(gethostname());
$local_url = 'http://' . $local_ip . $base_path . '/index.php';

// Check if accessed via ngrok or public domain
$is_public = (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) || 
              strpos($host, 'ngrok') !== false || 
              strpos($host, 'loca.lt') !== false ||
              strpos($host, '.com') !== false);
              
$display_url = $is_public ? $full_url : $local_url;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Link - Digital Library</title>
    <link rel="stylesheet" href="assets/styles.css">
    <style>
        .access-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .access-card {
            background: var(--bg-primary);
            border-radius: var(--radius-lg);
            padding: 40px;
            box-shadow: var(--shadow-xl);
            text-align: center;
            animation: fadeInUp 0.6s ease-out;
        }
        
        .qr-section {
            margin: 32px 0;
            padding: 24px;
            background: var(--bg-secondary);
            border-radius: var(--radius-md);
        }
        
        .qr-code {
            max-width: 250px;
            height: 250px;
            margin: 0 auto;
            background: white;
            padding: 16px;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-md);
        }
        
        .link-box {
            background: var(--bg-tertiary);
            padding: 16px 20px;
            border-radius: var(--radius-md);
            margin: 20px 0;
            border: 1.5px solid var(--border-color);
        }
        
        .link-text {
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            color: var(--text-dark);
            word-break: break-all;
            font-weight: 500;
        }
        
        .copy-btn {
            margin-top: 12px;
            padding: 10px 24px;
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .copy-btn:hover {
            background: #5558e3;
            transform: translateY(-2px);
        }
        
        .instruction {
            text-align: left;
            margin: 24px 0;
            padding: 20px;
            background: var(--primary-light);
            border-radius: var(--radius-md);
            border-left: 4px solid var(--primary-color);
        }
        
        .instruction h3 {
            font-size: 1rem;
            margin-bottom: 12px;
            color: var(--primary-dark);
        }
        
        .instruction ol {
            margin-left: 20px;
            color: var(--text-medium);
            font-size: 0.9375rem;
        }
        
        .instruction li {
            margin: 8px 0;
        }
        
        .access-icon {
            font-size: 4rem;
            margin-bottom: 16px;
        }
        
        .stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 24px;
        }
        
        .stat-card {
            background: var(--bg-secondary);
            padding: 20px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .stat-label {
            font-size: 0.875rem;
            color: var(--text-medium);
            margin-top: 4px;
        }
    </style>
</head>
<body>
    <div class="access-container">
        <div class="access-card">
            <div class="access-icon">📱</div>
            <h1 style="font-size: 1.875rem; margin-bottom: 12px; font-weight: 600;">Share Access Link</h1>
            <p style="color: var(--text-medium); margin-bottom: 24px;">Share this link with visitors to access the Digital Library</p>
            
            <div class="qr-section">
                <h3 style="margin-bottom: 16px; font-size: 1.125rem;">📷 Scan QR Code</h3>
                <div class="qr-code" id="qrcode"></div>
                <p style="margin-top: 12px; color: var(--text-light); font-size: 0.875rem;">Scan with phone camera</p>
            </div>
            
            <div class="instruction">
                <h3>🌐 Access Options:</h3>
                <ol>
                    <?php if ($is_public): ?>
                    <li><strong>✅ Public Access Active!</strong> - Works with mobile data from anywhere</li>
                    <li>Share the link below or QR code with visitors</li>
                    <li>They can access from any location, any network</li>
                    <?php else: ?>
                    <li><strong>⚠️ Local Network Only</strong> - WiFi required</li>
                    <li>For mobile data access, use <strong>Ngrok</strong> (see guide)</li>
                    <li>Current link works only on same WiFi network</li>
                    <?php endif; ?>
                </ol>
            </div>
            
            <?php if (!$is_public): ?>
            <div class="instruction" style="border-left-color: #f59e0b; background: #fef3c7;">
                <h3>📡 Need Mobile Data Access?</h3>
                <p style="margin: 8px 0; color: var(--text-medium);">
                    <strong>Use Ngrok to make your site public!</strong><br>
                    Read <code>MOBILE_ACCESS_GUIDE.md</code> for complete setup instructions.
                </p>
                <p style="margin: 8px 0; font-size: 0.875rem; color: var(--text-medium);">
                    Quick start: Download ngrok, run <code>ngrok http 80</code>, and share the URL!
                </p>
            </div>
            <?php endif; ?>
            
            <h3 style="margin: 24px 0 12px; font-size: 1rem;">🔗 Share this link:</h3>
            
            <?php if ($is_public): ?>
                <div style="padding: 16px; background: #d1fae5; border-radius: var(--radius-md); margin-bottom: 16px;">
                    <div style="font-weight: 600; color: #059669; margin-bottom: 4px;">✅ Public URL Active</div>
                    <div style="font-size: 0.875rem; color: var(--text-medium);">This link works with mobile data from anywhere!</div>
                </div>
            <?php else: ?>
                <div style="padding: 16px; background: #fef3c7; border-radius: var(--radius-md); margin-bottom: 16px;">
                    <div style="font-weight: 600; color: #d97706; margin-bottom: 4px;">⚠️ Local Network Only</div>
                    <div style="font-size: 0.875rem; color: var(--text-medium);">Use Ngrok for mobile data access</div>
                </div>
            <?php endif; ?>
            
            <div class="link-box">
                <div class="link-text" id="linkText"><?php echo htmlspecialchars($display_url); ?></div>
                <button class="copy-btn" onclick="copyLink()">📋 Copy Link</button>
            </div>
            
            <?php
            $conn = getDBConnection();
            $plants_count = $conn->query("SELECT COUNT(*) FROM plants")->fetchColumn();
            $countries_count = $conn->query("SELECT COUNT(*) FROM countries")->fetchColumn();
            ?>
            
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $countries_count; ?></div>
                    <div class="stat-label">Countries</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $plants_count; ?></div>
                    <div class="stat-label">Plants</div>
                </div>
            </div>
            
            <div style="margin-top: 32px;">
                <a href="index.php" class="btn btn-primary">🌿 Open Library</a>
            </div>
        </div>
    </div>
    
    <!-- QR Code Generator -->
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        // Generate QR Code
        const qrcode = new QRCode(document.getElementById("qrcode"), {
            text: "<?php echo htmlspecialchars($display_url); ?>",
            width: 218,
            height: 218,
            colorDark: "#059669",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
        
        // Copy link function
        function copyLink() {
            const linkText = document.getElementById('linkText').textContent;
            navigator.clipboard.writeText(linkText).then(() => {
                const btn = event.target;
                const originalText = btn.textContent;
                btn.textContent = '✅ Copied!';
                btn.style.background = 'var(--success-color)';
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.background = 'var(--secondary-color)';
                }, 2000);
            }).catch(err => {
                alert('Link: ' + linkText);
            });
        }
        
        // Auto-refresh IP every 30 seconds
        setInterval(() => {
            location.reload();
        }, 30000);
    </script>
</body>
</html>

