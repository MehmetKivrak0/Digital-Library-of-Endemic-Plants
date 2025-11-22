<?php
require_once '../config.php';

// KRİTİK: Session ayarlarını ilk ÖNCE yap!
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 86400,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

require_once 'auth_config.php';

// Check if we have an authorization code
if (!isset($_GET['code'])) {
    header('Location: login.php?error=no_code');
    exit;
}

$code = $_GET['code'];

// Exchange authorization code for access token
$token_data = [
    'code' => $code,
    'client_id' => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'grant_type' => 'authorization_code'
];

$ch = curl_init(GOOGLE_TOKEN_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_data));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // SSL sertifika kontrolünü devre dışı bırak (development için)
$response = curl_exec($ch);
$curl_error = curl_error($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Debug: Response'u logla
error_log("Google Token Response: " . $response);
error_log("HTTP Code: " . $http_code);

$token_response = json_decode($response, true);

if (!isset($token_response['access_token'])) {
    // Kullanıcıya detaylı hata göster
    echo "<h2>🔴 Token Hatası</h2>";
    echo "<pre>";
    echo "Google'dan token alınamadı!\n\n";
    
    echo "=== GÖNDERILEN BİLGİLER ===\n";
    echo "Client ID: " . substr(GOOGLE_CLIENT_ID, 0, 30) . "...\n";
    echo "Client Secret: " . substr(GOOGLE_CLIENT_SECRET, 0, 15) . "...\n";
    echo "Redirect URI: " . GOOGLE_REDIRECT_URI . "\n";
    echo "Auth Code: " . substr($code, 0, 20) . "...\n\n";
    
    echo "=== CURL BİLGİLERİ ===\n";
    echo "HTTP Kodu: " . $http_code . "\n";
    if (!empty($curl_error)) {
        echo "CURL Hatası: " . $curl_error . "\n";
    }
    echo "\n";
    
    echo "=== GOOGLE'DAN GELEN CEVAP ===\n";
    if (empty($response)) {
        echo "❌ BOŞ RESPONSE! Google sunucusuna ulaşılamıyor olabilir.\n";
        echo "WAMP'ın internet bağlantısı var mı kontrol edin.\n";
    } else {
        echo "Raw Response:\n";
        echo $response . "\n\n";
        
        if (is_array($token_response)) {
            echo "JSON Decoded:\n";
            print_r($token_response);
        }
    }
    
    echo "\n=== ÇÖZÜM ÖNERİLERİ ===\n";
    if (isset($token_response['error'])) {
        $error = $token_response['error'];
        $error_desc = $token_response['error_description'] ?? '';
        
        echo "Hata: $error\n";
        echo "Açıklama: $error_desc\n\n";
        
        if ($error === 'invalid_client') {
            echo "✓ Client ID veya Client Secret YANLISS!\n";
            echo "  - Google Cloud Console'da bilgileri kontrol edin\n";
            echo "  - auth_config.php dosyasını kontrol edin\n";
        } elseif ($error === 'redirect_uri_mismatch') {
            echo "✓ Redirect URI eşleşmiyor!\n";
            echo "  - Google Console'a ekleyin: " . GOOGLE_REDIRECT_URI . "\n";
        } elseif ($error === 'invalid_grant') {
            echo "✓ Authorization code zaten kullanılmış!\n";
            echo "  - Login sayfasına dönüp TEKRAR deneyin\n";
            echo "  - Bu sayfayı YENİLEMEYİN!\n";
        }
    } else {
        echo "1. WAMP'ın internet erişimi var mı?\n";
        echo "2. php_curl extension aktif mi?\n";
        echo "3. Firewall/Antivirus CURL'u engelliyor mu?\n";
    }
    
    echo "\n<a href='login.php' style='color: #059669; font-weight: bold;'>← Login Sayfasına Dön</a>";
    echo "</pre>";
    exit;
}

$access_token = $token_response['access_token'];

// Get user info from Google
$ch = curl_init(GOOGLE_USER_INFO_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $access_token
]);
$user_info_response = curl_exec($ch);
$user_info_http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$user_info = json_decode($user_info_response, true);

if (!isset($user_info['id'])) {
    // Debug: User info hatası
    echo "<h2>🔴 Kullanıcı Bilgisi Hatası</h2>";
    echo "<pre>";
    echo "Google'dan kullanıcı bilgisi alınamadı!\n\n";
    
    echo "=== KULLANILAN TOKEN ===\n";
    echo "Access Token: " . substr($access_token, 0, 30) . "...\n";
    echo "HTTP Kodu: " . $user_info_http_code . "\n\n";
    
    echo "=== GOOGLE'DAN GELEN CEVAP ===\n";
    echo "Raw Response:\n";
    echo $user_info_response . "\n\n";
    
    if (is_array($user_info)) {
        echo "JSON Decoded:\n";
        print_r($user_info);
    }
    
    echo "\n=== ÇÖZÜM ===\n";
    echo "Google+ API veya People API'nin etkin olması gerekiyor.\n";
    echo "Google Cloud Console → APIs & Services → Library\n";
    echo "- 'Google+ API' veya 'People API' arayın ve enable edin\n\n";
    
    echo "<a href='login.php' style='color: #059669; font-weight: bold;'>← Login Sayfasına Dön</a>";
    echo "</pre>";
    exit;
}

// Save or update user in database
$conn = getDBConnection();

try {
    // Check if user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE google_id = ?");
    $stmt->execute([$user_info['id']]);
    $existing_user = $stmt->fetch();
    
    if ($existing_user) {
        // Update existing user
        $stmt = $conn->prepare("UPDATE users SET email = ?, name = ?, picture = ?, last_login = CURRENT_TIMESTAMP WHERE google_id = ?");
        $stmt->execute([
            $user_info['email'],
            $user_info['name'],
            $user_info['picture'] ?? null,
            $user_info['id']
        ]);
        $user_id = $existing_user['id'];
        $is_admin = $existing_user['is_admin'] ?? 0;
    } else {
        // Create new user
        // Check if this email should be admin
        $is_admin = ($user_info['email'] === 'ertugrul16taskiran@gmail.com') ? 1 : 0;
        
        $stmt = $conn->prepare("INSERT INTO users (google_id, email, name, picture, is_admin) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $user_info['id'],
            $user_info['email'],
            $user_info['name'],
            $user_info['picture'] ?? null,
            $is_admin
        ]);
        $user_id = $conn->lastInsertId();
    }
    
    // Set session
    $_SESSION['user_id'] = $user_id;
    $_SESSION['google_id'] = $user_info['id'];
    $_SESSION['email'] = $user_info['email'];
    $_SESSION['name'] = $user_info['name'];
    $_SESSION['picture'] = $user_info['picture'] ?? '';
    $_SESSION['is_admin'] = $is_admin;
    
    // Session'ı kaydet
    session_write_close();
    
    // Redirect URL
    $redirect = '../index.php';
    if (isset($_GET['state']) && !empty($_GET['state'])) {
        $state = $_GET['state'];
        if (strpos($state, 'http://') === false && strpos($state, 'https://') === false) {
            $redirect = $state;
        }
    }
    
    // JavaScript ile redirect (daha güvenilir)
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Giriş Başarılı</title>
        <meta http-equiv="refresh" content="0;url=<?php echo htmlspecialchars($redirect); ?>">
    </head>
    <body>
        <p>Giriş başarılı! Yönlendiriliyorsunuz...</p>
        <script>window.location.href = '<?php echo htmlspecialchars($redirect); ?>';</script>
    </body>
    </html>
    <?php
    exit;
    
} catch (PDOException $e) {
    error_log('Database error in Google callback: ' . $e->getMessage());
    header('Location: login.php?error=database');
    exit;
}
