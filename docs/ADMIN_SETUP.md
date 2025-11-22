# 👑 Admin System Setup Guide

## Overview
The admin system allows designated users to edit and delete ALL plants in the database, not just their own contributions.

## 🎯 Admin User
**Admin Email:** `ertugrul16taskiran@gmail.com`

This user has full control over:
- ✅ Edit any plant (regardless of who created it)
- ✅ Delete any plant (regardless of who created it)
- ✅ Add new plants
- ✅ View admin badge (👑 Admin) next to their name

---

## 📋 Setup Instructions

### Step 1: Update Database

Run the SQL file to add admin functionality:

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select `digital_library` database
3. Click "SQL" tab
4. Open `database_add_admin.sql` and copy its contents
5. Paste and click "Go"

**What this does:**
- Adds `is_admin` column to `users` table
- Sets `ertugrul16taskiran@gmail.com` as admin (if account exists)

### Step 2: Login with Admin Account

1. Go to: `http://localhost/digital-library/login.php`
2. Click "Continue with Google"
3. Login with `ertugrul16taskiran@gmail.com`

**First Login:**
- If this is the FIRST time this email logs in, admin status is automatically set
- The system recognizes the email and grants admin privileges

**Already Registered:**
- If the account already exists, you may need to run this SQL manually:

```sql
UPDATE users SET is_admin = 1 WHERE email = 'ertugrul16taskiran@gmail.com';
```

### Step 3: Verify Admin Status

After logging in, you should see:
- 👑 **Admin** badge next to your name in the header
- Edit/Delete buttons on ALL plants (not just yours)

---

## 🔧 Technical Details

### Files Modified:

1. **database_add_admin.sql** - New file for admin setup
2. **session.php** - Added `isAdmin()` function
3. **google_callback.php** - Auto-sets admin for designated email
4. **index.php** - Shows admin badge
5. **styles.css** - Admin badge styling with glow animation
6. **country.php** - Already works (uses `userOwnsPlant()`)
7. **edit_plant.php** - Already works (uses `userOwnsPlant()`)
8. **delete_plant.php** - Already works (uses `userOwnsPlant()`)

### How It Works:

```php
// Check if user owns a plant
function userOwnsPlant($plant_user_id) {
    // Admin can edit/delete ALL plants
    if (isAdmin()) {
        return true;  // Admin bypass!
    }
    
    // Normal users can only edit their own plants
    return (int)$plant_user_id === (int)$_SESSION['user_id'];
}
```

### Admin Session Data:
```php
$_SESSION['is_admin'] = 1;  // Admin user
$_SESSION['is_admin'] = 0;  // Normal user
```

---

## 🎨 Visual Features

### Admin Badge:
- **Appearance:** 👑 Admin
- **Color:** Golden gradient (#fbbf24 → #f59e0b)
- **Effect:** Glowing animation every 2 seconds
- **Location:** Next to username in header

### Button Visibility:
- **Admin:** Sees Edit/Delete on ALL plants
- **Normal User:** Sees Edit/Delete only on their own plants
- **Guest:** Sees no Edit/Delete buttons

---

## 🔒 Security Notes

✅ **Single Admin Email:** Only `ertugrul16taskiran@gmail.com` can be admin
✅ **Automatic Assignment:** Admin status set during Google OAuth login
✅ **Database Control:** Admin flag stored in database, not just session
✅ **Function-Level Security:** All ownership checks use `userOwnsPlant()`

---

## 🆕 Adding More Admins (Optional)

If you want to add more admin users in the future:

### Method 1: Via SQL
```sql
UPDATE users SET is_admin = 1 WHERE email = 'another@email.com';
```

### Method 2: Via Code
Edit `google_callback.php`, line 78:

```php
// Old (single admin):
$is_admin = ($user_info['email'] === 'ertugrul16taskiran@gmail.com') ? 1 : 0;

// New (multiple admins):
$admin_emails = ['ertugrul16taskiran@gmail.com', 'another@email.com'];
$is_admin = in_array($user_info['email'], $admin_emails) ? 1 : 0;
```

---

## 🧪 Testing Admin Features

### Test Checklist:

1. **Login as Admin:**
   - ✅ See 👑 Admin badge
   - ✅ Badge glows periodically

2. **View Country Page:**
   - ✅ See Edit/Delete buttons on ALL plants
   - ✅ Not just plants you created

3. **Edit Someone Else's Plant:**
   - ✅ Click Edit on any plant
   - ✅ Should allow editing
   - ✅ No "not owner" error

4. **Delete Someone Else's Plant:**
   - ✅ Click Delete on any plant
   - ✅ Should allow deletion
   - ✅ No permission error

5. **Login as Normal User:**
   - ❌ No admin badge
   - ❌ Can't edit others' plants
   - ✅ Can only edit own plants

---

## 🐛 Troubleshooting

### "No admin badge showing"
- Check if you logged in with `ertugrul16taskiran@gmail.com`
- Run SQL: `SELECT * FROM users WHERE email = 'ertugrul16taskiran@gmail.com';`
- Check if `is_admin = 1`

### "Can't edit other people's plants"
- Verify admin badge is showing
- Check browser console for JavaScript errors
- Try logging out and logging back in

### "Admin badge not glowing"
- Clear browser cache
- Check if `styles.css` has the `@keyframes glow` animation
- Try hard refresh (Ctrl+F5)

### "is_admin column doesn't exist"
- Run `database_add_admin.sql` again
- Check phpMyAdmin → digital_library → users table structure

---

## 📱 Admin on Mobile (Ngrok)

Admin features work perfectly via Ngrok:
- Login with admin email via mobile
- All admin features functional
- Badge displays on mobile layout
- Edit/Delete buttons responsive

---

## 🎉 Summary

**Admin System is Complete!**

- ✅ Database updated with admin column
- ✅ Admin detection function (`isAdmin()`)
- ✅ Auto-assignment for designated email
- ✅ Visual admin badge with animation
- ✅ Full edit/delete access to all plants
- ✅ Secure and scalable

**Admin:** ertugrul16taskiran@gmail.com 👑

---

*For support or questions, refer to this guide or check the code comments in `session.php` and `google_callback.php`.*

