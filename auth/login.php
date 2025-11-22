<?php
require_once '../config.php';
require_once 'session.php';
require_once 'auth_config.php';

// If already logged in, redirect to home
if (isLoggedIn()) {
    header('Location: ../index.php');
    exit;
}

$redirect_url = isset($_GET['redirect']) ? $_GET['redirect'] : '../index.php';
$google_login_url = getGoogleLoginUrl($redirect_url);
$is_configured = isGoogleOAuthConfigured();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Digital Library</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-card {
            background: var(--bg-primary);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            max-width: 450px;
            width: 100%;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 48px 32px;
            text-align: center;
        }
        
        .login-logo {
            font-size: 4rem;
            margin-bottom: 16px;
            animation: float 3s ease-in-out infinite;
        }
        
        .login-content {
            padding: 48px 32px;
        }
        
        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 14px 24px;
            background: white;
            color: var(--text-dark);
            border: 2px solid var(--border-color);
            border-radius: var(--radius-md);
            font-size: 1rem;
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
        }
        
        .google-btn:hover {
            background: var(--bg-secondary);
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .google-icon {
            width: 24px;
            height: 24px;
        }
        
        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 32px 0;
            color: var(--text-light);
            font-size: 0.875rem;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-color);
        }
        
        .features {
            margin-top: 32px;
            padding-top: 32px;
            border-top: 1px solid var(--border-color);
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 12px 0;
            color: var(--text-medium);
            font-size: 0.9375rem;
        }
        
        .feature-icon {
            font-size: 1.5rem;
        }
        
        .setup-notice {
            background: #fef3c7;
            border: 1.5px solid #f59e0b;
            border-radius: var(--radius-md);
            padding: 20px;
            margin-bottom: 24px;
        }
        
        .setup-notice h4 {
            color: #d97706;
            margin-bottom: 8px;
        }
        
        .setup-notice p {
            color: var(--text-medium);
            font-size: 0.9375rem;
            line-height: 1.6;
        }
        
        .setup-notice code {
            background: white;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.875rem;
            color: #dc2626;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">🌿</div>
                <h1 style="font-size: 1.875rem; margin-bottom: 8px; font-weight: 600;">Welcome Back</h1>
                <p style="font-size: 1rem; opacity: 0.95; font-weight: 300;">Sign in to Digital Library</p>
            </div>
            
            <div class="login-content">
                <?php if (!$is_configured): ?>
                    <div class="setup-notice">
                        <h4>⚙️ Google OAuth Setup Required</h4>
                        <p>
                            To enable Google login, please configure your Google OAuth credentials in <code>auth_config.php</code>.
                            <br><br>
                            <strong>Quick Setup:</strong><br>
                            1. Visit <a href="https://console.cloud.google.com/" target="_blank" style="color: #059669;">Google Cloud Console</a><br>
                            2. Create OAuth 2.0 credentials<br>
                            3. Add redirect URI: <code><?php echo GOOGLE_REDIRECT_URI; ?></code><br>
                            4. Update <code>auth_config.php</code> with your credentials
                        </p>
                    </div>
                <?php endif; ?>
                
                <a href="<?php echo htmlspecialchars($google_login_url); ?>" class="google-btn" <?php echo !$is_configured ? 'onclick="alert(\'Please configure Google OAuth first. See auth_config.php\'); return false;"' : ''; ?>>
                    <svg class="google-icon" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Continue with Google
                </a>
                
                <div class="divider">
                    <span>Why sign in?</span>
                </div>
                
                <div class="features">
                    <div class="feature-item">
                        <span class="feature-icon">➕</span>
                        <span>Add endemic plants to the library</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">✏️</span>
                        <span>Edit your plant contributions</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">🔒</span>
                        <span>Secure authentication with Google</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">🌍</span>
                        <span>Contribute to global plant knowledge</span>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 32px;">
                    <a href="../index.php" style="color: var(--text-light); text-decoration: none; font-size: 0.9375rem;">
                        ← Continue as guest (view only)
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>


