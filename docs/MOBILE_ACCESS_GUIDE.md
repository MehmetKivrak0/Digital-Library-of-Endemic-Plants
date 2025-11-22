# 📱 Mobile Data Access Guide - Digital Library

## Problem
Visitors won't be on the same WiFi. They need to access the site via their mobile data connection from anywhere.

## ✅ Solution: Make Your Site Public

You have several options to make your local XAMPP site accessible over the internet:

---

## 🎯 Option 1: Ngrok (RECOMMENDED - Easiest!)

### What is Ngrok?
- Free tool that creates a public URL for your local server
- No network configuration needed
- Works from anywhere in the world
- Perfect for temporary events like Erasmus meetings

### Setup Steps:

#### 1. Download Ngrok
- Go to: https://ngrok.com/download
- Create free account (optional but recommended)
- Download ngrok for Windows

#### 2. Extract and Setup
- Extract `ngrok.exe` to any folder (example: `C:\ngrok\`)
- No installation needed!

#### 3. Start Your XAMPP
- Open XAMPP Control Panel
- Start **Apache** (port 80)
- Start **MySQL**

#### 4. Run Ngrok
Open Command Prompt and run:
```bash
cd C:\ngrok
ngrok http 80
```

Or if you saved it elsewhere:
```bash
C:\path\to\ngrok.exe http 80
```

#### 5. Get Your Public URL
Ngrok will show something like:
```
Forwarding  https://abc123.ngrok-free.app -> http://localhost:80
```

**This is your public URL!** Share: `https://abc123.ngrok-free.app/digital-library/`

### 📱 Share With Visitors:
1. Copy the ngrok URL
2. Send via WhatsApp/Email: `https://abc123.ngrok-free.app/digital-library/`
3. Visitors can access from ANYWHERE with mobile data
4. No WiFi needed!

### ⚠️ Important Notes:
- ✅ URL changes each time you restart ngrok (free version)
- ✅ Session lasts as long as ngrok is running
- ✅ Keep your computer and XAMPP running during the event
- ✅ Free tier has 40 connections/minute (enough for small groups)

### 💡 Pro Tip:
- Start ngrok 30 minutes before visitors arrive
- Create a short URL using bit.ly or tinyurl for easier sharing
- Test the URL on your phone (using mobile data, not WiFi) before the event

---

## 🎯 Option 2: LocalTunnel (Free Alternative)

### Setup:
1. Install Node.js from: https://nodejs.org/
2. Open Command Prompt:
```bash
npm install -g localtunnel
lt --port 80 --subdomain digitalplants
```

3. Your URL: `https://digitalplants.loca.lt/digital-library/`

---

## 🎯 Option 3: Serveo (No Installation)

### Setup:
1. Download Putty or use Windows SSH
2. Run:
```bash
ssh -R 80:localhost:80 serveo.net
```

3. You'll get a public URL

---

## 🎯 Option 4: Mobile Hotspot (Simple but Limited)

### If you have unlimited mobile data:

1. **Create Hotspot on Your Laptop:**
   - Windows 10/11: Settings → Network → Mobile hotspot
   - Turn on hotspot

2. **Connect Visitors:**
   - All visitors connect to YOUR hotspot
   - They use your mobile data
   - Access via: `http://localhost/digital-library/` (might need your local IP)

⚠️ **Limitation:** Your data will be used by all visitors

---

## 🎯 Option 5: Deploy to Free Hosting (For Permanent Access)

If you want a permanent solution:

### InfinityFree (Free PHP Hosting):
1. Go to: https://infinityfree.com/
2. Create account
3. Upload your files via FTP
4. Import database via phpMyAdmin
5. Get permanent URL

### Other Free Hosts:
- 000webhost.com
- FreeHosting.com
- AwardSpace.com

⚠️ **Note:** Requires uploading files and configuring database

---

## 📋 Recommended Solution for Your Erasmus Event

### Best Choice: **Ngrok**

**Why?**
- ✅ Setup in 2 minutes
- ✅ No technical knowledge needed
- ✅ Works perfectly for temporary events
- ✅ Visitors can use mobile data from anywhere
- ✅ Secure HTTPS connection
- ✅ Free for small groups

### Step-by-Step for Event Day:

**30 Minutes Before Event:**
1. Start XAMPP (Apache + MySQL)
2. Run ngrok: `ngrok http 80`
3. Copy the URL shown (e.g., `https://abc123.ngrok-free.app`)
4. Test on your phone with mobile data
5. Create shortened link: https://abc123.ngrok-free.app/digital-library/ → bit.ly

**During Event:**
1. Share the link via WhatsApp group or QR code
2. Visitors open on their phones (mobile data works!)
3. Keep your laptop running with ngrok active

**After Event:**
- Press Ctrl+C in ngrok window to stop
- Close XAMPP if needed

---

## 🛠️ Quick Setup Script (Copy-Paste)

Save this as `start-public.bat`:

```batch
@echo off
echo Starting Digital Library Public Access...
echo.
echo Step 1: Make sure XAMPP Apache and MySQL are running!
echo Step 2: Running ngrok...
echo.
C:\ngrok\ngrok.exe http 80
```

Double-click to run!

---

## 🔒 Security Tips

1. **For Ngrok free version:** URL changes each session (good for privacy)
2. **Don't share admin passwords** in your code
3. **Event only:** Stop ngrok after your meeting
4. **Database:** Already local, safe on your computer

---

## 📱 Creating QR Code for Ngrok URL

After starting ngrok:

1. Copy your ngrok URL
2. Go to: https://www.qr-code-generator.com/
3. Paste your URL: `https://abc123.ngrok-free.app/digital-library/`
4. Generate QR code
5. Print or show on screen for visitors to scan

---

## ❓ Troubleshooting

### "This site can't be reached"
- ✅ Check XAMPP Apache is running
- ✅ Check ngrok is running
- ✅ Try accessing localhost first: `http://localhost/digital-library/`

### "Too many connections"
- ✅ Free ngrok: 40 connections/minute
- ✅ Wait 60 seconds or upgrade to paid plan

### Database connection error via ngrok
- ✅ Make sure MySQL is running in XAMPP
- ✅ Check `config.php` has correct database settings

---

## 💰 Cost Comparison

| Solution | Cost | Duration | Setup Time |
|----------|------|----------|------------|
| **Ngrok** | Free | Per session | 2 minutes |
| LocalTunnel | Free | Per session | 5 minutes |
| Mobile Hotspot | Your data | Per session | 2 minutes |
| InfinityFree | Free | Permanent | 30 minutes |

---

## 🎉 Summary

**For your Erasmus event, use Ngrok:**

1. Download ngrok
2. Run: `ngrok http 80`
3. Share the URL
4. Done!

**Your visitors can access from anywhere with mobile data! 🌍📱**


