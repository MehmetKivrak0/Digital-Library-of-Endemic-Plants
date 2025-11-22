# 🌿 Digital Library - Endemic Plants Project

A web-based digital library application for showcasing endemic plant species from different countries. Built for an Erasmus+ program to help international visitors learn about Turkey's and other countries' native flora.

## 📋 Features

- 🌍 **Country Selection**: Browse plants by country
- 🌿 **Plant Database**: View endemic plant species with images and descriptions
- ➕ **Add Plants**: Easy-to-use form for adding new plants
- 📱 **Mobile Responsive**: Works perfectly on phones, tablets, and desktops
- 🌐 **English Interface**: Fully internationalized for global visitors
- 📸 **Image Upload**: Support for plant photos

## 🚀 Installation Guide

### 🌐 Production Deployment (digital-library.free.nf)

**Deploy projeyi canlıya almak için:**
- 📖 **Hızlı Başlangıç:** `QUICK_START_FREE_NF.md` (25 dakika)
- 📖 **Detaylı Rehber:** `docs/FREE_NF_KURULUM.md` (tüm adımlar)
- 📋 **Kontrol Listesi:** `docs/DEPLOYMENT_CHECKLIST.md`

### 💻 Local Development (XAMPP)

#### Prerequisites
- XAMPP installed on your computer
- Web browser (Chrome, Firefox, Safari, etc.)

#### Setup Steps

1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL** services

2. **Create Database**
   - Open your browser and go to: `http://localhost/phpmyadmin`
   - Click on "SQL" tab
   - Copy and paste the entire content from `database.sql`
   - Click "Go" to execute

3. **Access the Application**
   - Open your browser
   - Go to: `http://localhost/digital-library/`

## 📱 Mobile Access for Visitors

### ⚠️ Important: For Mobile Data Access (Recommended!)

If visitors will use their **own mobile data** (not same WiFi), you need to make your site public.

#### 🎯 Best Solution: Use Ngrok (Free & Easy!)

**What is Ngrok?**
- Makes your local site accessible from anywhere
- Works with mobile data from any location
- No WiFi needed
- Perfect for events and meetings

**Quick Setup (2 minutes):**

1. **Download Ngrok:**
   - Go to: https://ngrok.com/download
   - Download for Windows
   - Extract `ngrok.exe` anywhere (e.g., `C:\ngrok\`)

2. **Start XAMPP:**
   - Apache: Running ✅
   - MySQL: Running ✅

3. **Run Ngrok:**
   - Open Command Prompt
   - Type: `cd C:\ngrok`
   - Type: `ngrok http 80`

4. **Get Your Public URL:**
   - Ngrok will show: `https://abc123.ngrok-free.app`
   - Your full URL: `https://abc123.ngrok-free.app/digital-library/`

5. **Share With Visitors:**
   - Send this URL via WhatsApp/Email
   - Or visit `access.php` to get QR code
   - Visitors can access from ANYWHERE! 🌍

**📖 Complete Guide:** See `MOBILE_ACCESS_GUIDE.md` for detailed instructions

---

### 📡 Local Network Access (Same WiFi Only)

If all visitors are on the same WiFi:

1. Open: `http://localhost/digital-library/access.php`
2. QR code and link will be displayed
3. Visitors scan or click the link
4. Works only on same WiFi network

**Limitations:**
- ❌ Doesn't work with mobile data
- ❌ Requires same WiFi network
- ✅ Good for small, local meetings

## 📱 How to Use

### Viewing Plants
1. Open the homepage
2. Click on any country card
3. Browse the list of endemic plants

### Adding a Plant
1. Select a country
2. Click "Add New Plant" button
3. Fill in the form:
   - **Plant Name** (required)
   - **Scientific Name** (optional)
   - **Description** (optional)
   - **Image** (optional, max 5MB)
4. Click "Save Plant"

## 📁 Project Structure

```
digital-library/
├── admin/              # Admin panel files
│   ├── admin_plants.php
│   └── admin_users.php
├── auth/               # Authentication files
│   ├── login.php
│   ├── logout.php
│   ├── session.php
│   ├── google_callback.php
│   └── auth_config.example.php
├── assets/             # Static files (CSS, JS)
│   └── styles.css
├── database/           # Database files
│   ├── database.sql
│   ├── database_add_admin.sql
│   ├── database_update_users.sql
│   └── update_countries.sql
├── docs/               # Documentation files
│   ├── README.md
│   ├── MOBILE_ACCESS_GUIDE.md
│   └── ADMIN_SETUP.md
├── uploads/            # Uploaded plant images
├── example_plants/     # Example plant images
├── index.php           # Homepage with country selection
├── country.php         # Country-specific plant list
├── add_plant.php       # Add new plant form
├── edit_plant.php      # Edit plant form
├── delete_plant.php    # Delete plant confirmation
├── search.php          # Search API endpoint
├── access.php          # Mobile access QR code page
└── config.php          # Database configuration
```

## 🎨 Technologies Used

- **PHP 7.4+**: Backend logic
- **MySQL**: Database management
- **HTML5**: Structure
- **CSS3**: Modern, responsive styling
- **JavaScript**: Form validation and UX enhancements

## 🌍 Pre-loaded Countries

The application comes with 5 Mediterranean countries:
- 🇹🇷 Turkey
- 🇪🇸 Spain
- 🇮🇹 Italy
- 🇬🇷 Greece
- 🇵🇹 Portugal

## 🔧 Configuration

If you need to change database settings, edit `config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'digital_library');
```

## 📝 Sample Turkish Plants

The database includes 2 sample Turkish endemic plants:
1. **Turkish Tulip** (Tulipa armena)
2. **Anatolian Orchid** (Ophrys anatolica)

## 🛠️ Troubleshooting

### Images not uploading?
- Check that `uploads/` folder exists and has write permissions
- Ensure image is less than 5MB
- Use supported formats: JPG, PNG, GIF, WebP

### Database connection error?
- Verify MySQL is running in XAMPP
- Check database name in `config.php`
- Ensure `database.sql` was executed successfully

### Can't access from phone?
- Ensure phone and computer are on same WiFi
- Check Windows Firewall allows connections
- Try using computer's IP address instead of localhost

## 📄 License

This project is created for educational purposes as part of an Erasmus+ program.

## 👥 Contributors

Developed for an international exchange program to showcase Turkey's endemic flora to visitors from around the world.

---

**Enjoy exploring the beautiful world of endemic plants! 🌱**

