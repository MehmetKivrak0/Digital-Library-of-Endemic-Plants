# Digital Library - Deployment Kontrol Listesi

digital-library.free.nf'ye deploy etmeden önce bu kontrol listesini kullanın.

## ✅ Deploy Öncesi Kontrol

### 1. Dosya Hazırlığı

- [ ] Tüm dosyalar hazır (index.php, config.php, auth/, admin/, assets/, uploads/)
- [ ] `.htaccess` dosyası mevcut
- [ ] `database.sql` dosyası yerel bilgisayarda hazır
- [ ] Hassas dosyalar temizlendi (örn: `start-ngrok.bat` production'a gitmemeli)

### 2. Veritabanı Hazırlığı

- [ ] Yerel veritabanından export alındı
- [ ] SQL dosyası test edildi (syntax hataları yok)
- [ ] Admin kullanıcısı oluşturuldu (opsiyonel)

### 3. Config Dosyaları

- [ ] `config.php` - Production DB bilgileri hazır
- [ ] `auth_config.php` - Google OAuth bilgileri doğru
- [ ] Google Cloud Console'da redirect URI eklendi

---

## 📤 Deployment Adımları

### 1. Hosting Kurulumu (5-10 dakika)

```
1. InfinityFree hesabı aç
2. digital-library.free.nf subdomain'i oluştur
3. FTP bilgilerini not al:
   - FTP Host: ________________
   - Username: ________________
   - Password: ________________
```

### 2. FTP Upload (10-15 dakika)

```
FileZilla ile:
1. FTP'ye bağlan
2. htdocs/ klasörüne gir
3. Tüm proje dosyalarını yükle
4. uploads/ klasörü izinlerini 755 yap
```

### 3. Veritabanı Kurulumu (5-10 dakika)

```
InfinityFree Panel:
1. MySQL Database oluştur
2. DB bilgilerini not al:
   - Host: ________________
   - Name: ________________
   - User: ________________
   - Pass: ________________
3. phpMyAdmin'e gir
4. database.sql'i import et
```

### 4. Config Güncelleme (2-3 dakika)

```
FileZilla veya File Manager ile:
1. config.php dosyasını aç
2. Production DB bilgilerini gir:
   - DB_HOST: sql123.infinityfree.com
   - DB_USER: if0_XXXXXXXX
   - DB_PASS: your_password
   - DB_NAME: if0_XXXXXXXX_digital_library
3. Kaydet ve yükle
```

### 5. Google OAuth (2-3 dakika)

```
Google Cloud Console:
1. Projeyi aç
2. Credentials → OAuth 2.0 Client
3. Redirect URI ekle:
   https://digital-library.free.nf/auth/google_callback.php
4. Kaydet
```

---

## 🧪 Test Listesi

Deploy sonrası bu testleri yapın:

### Temel İşlevsellik

- [ ] Ana sayfa açılıyor (https://digital-library.free.nf)
- [ ] Ülkeler listeleniyor
- [ ] CSS stilleri yükleniyor
- [ ] Resimler görünüyor

### Giriş Sistemi

- [ ] Google Login butonu çalışıyor
- [ ] OAuth akışı tamamlanıyor
- [ ] Kullanıcı adı görünüyor
- [ ] Logout çalışıyor

### Admin İşlemleri (Admin kullanıcısıyla)

- [ ] Admin paneline erişim var
- [ ] Bitki ekleme çalışıyor
- [ ] Resim yükleme çalışıyor
- [ ] Bitki düzenleme çalışıyor
- [ ] Bitki silme çalışıyor

### Arama İşlemleri

- [ ] Genel arama çalışıyor
- [ ] Ülke araması çalışıyor
- [ ] Bitki araması çalışıyor
- [ ] Sonuçlar doğru gösteriliyor

---

## 🐛 Hızlı Hata Giderme

### Problem: "Database connection error"
```
Çözüm:
1. config.php'deki DB bilgilerini kontrol et
2. phpMyAdmin'e bağlanabildiğini test et
3. Database adının doğru olduğunu kontrol et
```

### Problem: "500 Internal Server Error"
```
Çözüm:
1. .htaccess dosyasını kontrol et
2. uploads/ klasörü izinlerini kontrol et (755)
3. PHP error_log'u kontrol et
```

### Problem: "Resimler görünmüyor"
```
Çözüm:
1. uploads/ klasörü izinleri: 755
2. Resimlerin FTP ile yüklendiğini kontrol et
3. Tarayıcı konsolunda 404 hatası var mı kontrol et
```

### Problem: "Google Login çalışmıyor"
```
Çözüm:
1. HTTPS aktif mi kontrol et
2. Google Console'da redirect URI'yi kontrol et
3. auth_config.php'deki bilgileri kontrol et
```

### Problem: "CSS yüklenmiyor"
```
Çözüm:
1. assets/styles.css dosyasının yüklendiğini kontrol et
2. .htaccess MIME type ayarlarını kontrol et
3. Tarayıcı cache'ini temizle (Ctrl+Shift+R)
```

---

## 📋 Deployment Zaman Çizelgesi

```
Toplam Süre: 30-45 dakika (ilk kez)

├─ Hosting Kurulumu       : 5-10 dk
├─ FTP Upload            : 10-15 dk
├─ Veritabanı Kurulumu   : 5-10 dk
├─ Config Güncelleme     : 2-3 dk
├─ Google OAuth          : 2-3 dk
└─ Test                  : 10-15 dk
```

---

## 🎯 Production Optimizasyonu

Deploy sonrası bu optimizasyonları yapabilirsiniz:

### Performans

- [ ] CloudFlare entegrasyonunu aktif et
- [ ] Resimleri optimize et (TinyPNG)
- [ ] Browser cache ayarlarını kontrol et (.htaccess)

### Güvenlik

- [ ] SSL sertifikası aktif (otomatik - 24-48 saat)
- [ ] database/ klasörü sunucuda yok
- [ ] .htaccess dosya koruma ayarları aktif

### Yedekleme

- [ ] Veritabanı yedeği al (phpMyAdmin → Export)
- [ ] uploads/ klasörünü yerel olarak yedekle
- [ ] config.php'nin yedeğini al

---

## 📝 Notlar

- **InfinityFree Limitleri:**
  - Günlük 50,000 hit
  - 5GB disk alanı
  - Unlimited bandwidth
  - PHP 8.2
  - MySQL 5.7

- **SSL Sertifikası:**
  - Otomatik Let's Encrypt
  - 24-48 saat içinde aktif olur
  - Yenileme otomatik

- **FTP Yükleme:**
  - FileZilla önerilir
  - Binary mode kullanın
  - Passive mode aktif olmalı

---

## ✅ Tamamlandı!

Tüm adımlar tamamlandıysa:

1. ✅ Site çalışıyor: https://digital-library.free.nf
2. ✅ Google Login çalışıyor
3. ✅ Admin paneli erişilebilir
4. ✅ Tüm işlevler test edildi

**Başarılar! 🎉**

---

**İletişim & Destek:**
- Proje Dokümantasyonu: `/docs` klasörü
- Detaylı Kurulum: `docs/FREE_NF_KURULUM.md`
- InfinityFree Forum: https://forum.infinityfree.net/

