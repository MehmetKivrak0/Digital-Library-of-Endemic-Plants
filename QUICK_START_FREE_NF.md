# 🚀 Digital Library - Free.nf Hızlı Başlangıç

**digital-library.free.nf** adresine deploy etmek için 5 basit adım!

---

## 📦 Adım 1: Hosting Hazırlığı (5 dk)

1. [InfinityFree](https://www.infinityfree.net/) hesabı aç
2. Subdomain oluştur: **digital-library.free.nf**
3. FTP bilgilerini not al

---

## 📤 Adım 2: Dosyaları Yükle (10 dk)

**FileZilla ile:**
1. FTP'ye bağlan
2. `htdocs/` klasörüne tüm dosyaları yükle
3. `uploads/` klasörü izinlerini **755** yap

---

## 🗄️ Adım 3: Veritabanı Kur (5 dk)

**InfinityFree Panelinde:**
1. MySQL Database oluştur
2. DB bilgilerini not al
3. phpMyAdmin'de `database/database.sql` import et

---

## ⚙️ Adım 4: Config Güncelle (2 dk)

**`config.php` dosyasını düzenle:**

```php
// Production kısmına kendi bilgilerinizi girin
define('DB_HOST', 'sql123.infinityfree.com');      // ← Buraya
define('DB_USER', 'if0_XXXXXXXX');                 // ← Buraya
define('DB_PASS', 'your_password');                // ← Buraya
define('DB_NAME', 'if0_XXXXXXXX_digital_library'); // ← Buraya
```

---

## 🔐 Adım 5: Google OAuth Ayarla (2 dk)

**Google Cloud Console'da:**
1. Credentials → OAuth 2.0 Client
2. Redirect URI ekle:
   ```
   https://digital-library.free.nf/auth/google_callback.php
   ```

---

## ✅ Test Et!

Site hazır: **https://digital-library.free.nf**

Test listesi:
- [ ] Ana sayfa açılıyor
- [ ] Ülkeler listeleniyor
- [ ] Google Login çalışıyor
- [ ] Admin paneli erişilebilir

---

## 🐛 Sorun mu var?

### Database bağlanmıyor
→ `config.php` bilgilerini kontrol et

### Resimler görünmüyor
→ `uploads/` klasörü izinleri 755 olmalı

### Google Login çalışmıyor
→ Redirect URI'yi doğru ekledin mi?

---

## 📚 Detaylı Rehber

Daha fazla bilgi için:
- **Detaylı Kurulum:** `docs/FREE_NF_KURULUM.md`
- **Kontrol Listesi:** `docs/DEPLOYMENT_CHECKLIST.md`

---

**🎉 Başarılar!**

Toplam Süre: ~25 dakika

