<?php
/**
 * Google OAuth Configuration - EXAMPLE FILE
 * 
 * SETUP INSTRUCTIONS:
 * 1. Rename this file to auth_config.php
 * 2. Go to: https://console.cloud.google.com/
 * 3. Create a new project or select existing
 * 4. Go to Credentials → Create Credentials → OAuth 2.0 Client ID
 * 5. Application type: Web application
 * 6. Authorized redirect URIs: 
 *    - http://localhost/digital-library/auth/google_callback.php
 *    - https://your-ngrok-url.ngrok-free.dev/digital-library/auth/google_callback.php
 * 7. Copy Client ID and Client Secret below
 */

// Google OAuth Configuration
define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID_HERE');
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET_HERE');

// Redirect URI - Use appropriate one based on request
if (isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'ngrok') !== false) {
    // Mobile access via ngrok - CHANGE THIS to your ngrok URL
    define('GOOGLE_REDIRECT_URI', 'https://YOUR-NGROK-URL.ngrok-free.dev/digital-library/auth/google_callback.php');
} else {
    // Local access - use localhost
    define('GOOGLE_REDIRECT_URI', 'http://localhost/digital-library/auth/google_callback.php');
}

// Google OAuth URLs
define('GOOGLE_AUTH_URL', 'https://accounts.google.com/o/oauth2/v2/auth');
define('GOOGLE_TOKEN_URL', 'https://oauth2.googleapis.com/token');
define('GOOGLE_USER_INFO_URL', 'https://www.googleapis.com/oauth2/v2/userinfo');

/**
 * Generate Google OAuth Login URL
 */
function getGoogleLoginUrl() {
    $params = [
        'client_id' => GOOGLE_CLIENT_ID,
        'redirect_uri' => GOOGLE_REDIRECT_URI,
        'response_type' => 'code',
        'scope' => 'email profile',
        'access_type' => 'online',
        'prompt' => 'select_account'
    ];
    
    return GOOGLE_AUTH_URL . '?' . http_build_query($params);
}

/**
 * Check if Google OAuth is configured
 */
function isGoogleOAuthConfigured() {
    return GOOGLE_CLIENT_ID !== 'YOUR_GOOGLE_CLIENT_ID_HERE' && 
           GOOGLE_CLIENT_SECRET !== 'YOUR_GOOGLE_CLIENT_SECRET_HERE';
}

