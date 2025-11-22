# 🔐 Google OAuth Setup Guide

## Step 1: Create Google Cloud Project

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Name it: "Digital Library" or similar

## Step 2: Enable Google+ API

1. In the left menu, go to **APIs & Services** → **Library**
2. Search for "Google+ API"
3. Click on it and press **"Enable"**

## Step 3: Create OAuth 2.0 Credentials

1. Go to **APIs & Services** → **Credentials**
2. Click **"Create Credentials"** → **"OAuth 2.0 Client ID"**
3. If prompted, configure the consent screen first:
   - User Type: **External**
   - App name: **Digital Library**
   - User support email: Your email
   - Developer contact: Your email
   - Click **Save and Continue**

4. Back to Create OAuth Client:
   - Application type: **Web application**
   - Name: **Digital Library Web Client**

5. **Add Authorized Redirect URIs:**
   
   Add BOTH of these:
   ```
   http://localhost/digital-library/google_callback.php
   ```
   
   And if using ngrok:
   ```
   https://YOUR-NGROK-URL.ngrok-free.dev/digital-library/google_callback.php
   ```
   
   Example:
   ```
   https://exhaustedly-daemonic-elisha.ngrok-free.dev/digital-library/google_callback.php
   ```

6. Click **"Create"**

## Step 4: Copy Your Credentials

After creating, you'll see:
- **Client ID** (looks like: `123456789-abcdefg.apps.googleusercontent.com`)
- **Client Secret** (looks like: `GOCSPX-xxxxxxxxxxxxxxx`)

## Step 5: Update auth_config.php

1. Open `auth_config.php` in your project
2. Replace these lines:

```php
define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID_HERE');
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET_HERE');
```

With your actual credentials:

```php
define('GOOGLE_CLIENT_ID', '123456789-abcdefg.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', 'GOCSPX-xxxxxxxxxxxxxxx');
```

3. Save the file

## Step 6: Update Database

Run the SQL in `database_update_users.sql`:

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select `digital_library` database
3. Click "SQL" tab
4. Copy and paste content from `database_update_users.sql`
5. Click "Go"

## Step 7: Test!

1. Go to: `http://localhost/digital-library/login.php`
2. Click "Continue with Google"
3. Select your Google account
4. Authorize the app
5. You should be redirected back and logged in! ✅

## Troubleshooting

### Error: redirect_uri_mismatch

- Check that your redirect URI in Google Console EXACTLY matches your callback URL
- Include `/digital-library/google_callback.php` at the end
- Check http vs https
- For ngrok, update the redirect URI whenever ngrok URL changes

### Error: access_denied

- Make sure your Google account email is added to test users (if app is in testing mode)
- Or publish your app (make it public in consent screen settings)

### Database Error

- Make sure you ran `database_update_users.sql`
- Check that `users` table exists
- Check that `plants` table has `user_id` column

## Security Notes

✅ **Never commit `auth_config.php` with real credentials to Git**
✅ Keep your Client Secret private
✅ Use environment variables in production
✅ Ngrok URLs change - update redirect URIs when they do

## For Production (Real Domain)

When you deploy to a real domain:

1. Update redirect URI in Google Console to your production URL
2. Example: `https://yourdomain.com/digital-library/google_callback.php`
3. No need to change code - it detects the domain automatically

---

**Need help?** Check the error messages or refer to [Google OAuth Documentation](https://developers.google.com/identity/protocols/oauth2/web-server)


