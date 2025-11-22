# Digital Library - Free.nf Kurulum Rehberi

Bu rehber, Digital Library projesini **digital-library.free.nf** adresinde yayına almak için gereken tüm adımları içerir.

## 📋 İçindekiler

1. [Hosting Hesabı Oluşturma](#1-hosting-hesabı-oluşturma)
2. [Dosyaları Yükleme](#2-dosyaları-yükleme)
3. [Veritabanı Kurulumu](#3-veritabanı-kurulumu)
4. [Config Dosyalarını Güncelleme](#4-config-dosyalarını-güncelleme)
5. [Google OAuth Ayarları](#5-google-oauth-ayarları)
6. [Test ve Sorun Giderme](#6-test-ve-sorun-giderme)

---

## 1. Hosting Hesabı Oluşturma

### InfinityFree (free.nf) Hesabı Açma

1. **https://www.infinityfree.net/** adresine gidin
2. **"Sign Up"** butonuna tıklayın
3. Email adresinizi girin ve hesap oluşturun
4. Email'inizi doğrulayın

### Subdomain Oluşturma

1. InfinityFree kontrol paneline giriş yapın
2. **"Create Account"** veya **"Add Website"** seçeneğine tıklayın
3. Domain seçeneklerinden **"Use a subdomain"** seçin
4. Subdomain olarak **`digital-library.free.nf`** girin
5. Hesabı oluşturun

---

## 2. Dosyaları Yükleme

### FTP Bilgilerini Alma

1. InfinityFree kontrol panelinde hesabınızı seçin
2. **"FTP Details"** bölümünü bulun
3. Şu bilgileri not alın:
   - **FTP Hostname:** (örn: `ftpupload.net`)
   - **FTP Username:** (örn: `if0_XXXXXXXX`)
   - **FTP Password:** (panelde gösterilir)

### FileZilla ile Dosya Yükleme

1. **FileZilla** indirin ve kurun: https://filezilla-project.org/
2. FileZilla'yı açın ve FTP bilgilerini girin:
   - Host: `ftpupload.net`
   - Username: FTP username
   - Password: FTP password
   - Port: `21`
3. **"Quickconnect"** butonuna tıklayın
4. Sağ tarafta **`htdocs`** klasörünü bulun ve çift tıklayın
5. Sol taraftan proje dosyalarınızı seçin ve `htdocs` içine sürükleyin

### ⚠️ Önemli Notlar

- **Tüm dosyaları `htdocs` klasörünün içine yükleyin** (alt klasör oluşturmayın)
- Şu dosya ve klasörleri yüklediğinizden emin olun:
  - ✅ `index.php`
  - ✅ `config.php`
  - ✅ `auth/` klasörü
  - ✅ `admin/` klasörü
  - ✅ `assets/` klasörü
  - ✅ `uploads/` klasörü (boş olsa bile)
  - ✅ `.htaccess` dosyası
  - ❌ `database/` klasörünü YÜKLEMEYİN (güvenlik)

---

## 3. Veritabanı Kurulumu

### Veritabanı Oluşturma

1. InfinityFree kontrol panelinde **"MySQL Databases"** bölümüne gidin
2. **"Create Database"** butonuna tıklayın
3. Database adı girin (örn: `digital_library`)
4. Oluşturulduktan sonra şu bilgileri not alın:
   - **Database Host:** (örn: `sql123.infinityfree.com`)
   - **Database Name:** (örn: `if0_XXXXXXXX_digital_library`)
   - **Database Username:** (örn: `if0_XXXXXXXX`)
   - **Database Password:** (panelde gösterilir)

### phpMyAdmin ile Veritabanını İçe Aktarma

1. InfinityFree panelinde **"phpMyAdmin"** seçeneğine tıklayın
2. Veritabanı bilgilerinizle giriş yapın
3. Sol taraftan oluşturduğunuz veritabanını seçin
4. Üst menüden **"Import"** sekmesine tıklayın
5. **"Choose File"** butonuna tıklayın ve `database/database.sql` dosyasını seçin
6. Sayfanın altındaki **"Go"** butonuna tıklayın
7. ✅ "Import has been successfully finished" mesajını görmelisiniz

### Admin Kullanıcısı Ekleme (Opsiyonel)

Eğer sisteme ilk admin kullanıcısını eklemek istiyorsanız:

1. phpMyAdmin'de **"SQL"** sekmesine tıklayın
2. `database/database_add_admin.sql` dosyasındaki kodu kopyalayıp yapıştırın
3. Email adresini kendi email'iniz ile değiştirin
4. **"Go"** butonuna tıklayın

---

## 4. Config Dosyalarını Güncelleme

### config.php Dosyasını Düzenleme

1. FileZilla veya InfinityFree'nin **File Manager** üzerinden `config.php` dosyasını açın
2. Production veritabanı bilgilerini güncelleyin:

```php
} else {
    // Production için (digital-library.free.nf)
    define('DB_HOST', 'sql123.infinityfree.com');           // ← Buraya kendi bilgilerinizi girin
    define('DB_USER', 'if0_XXXXXXXX');                      // ← Buraya kendi bilgilerinizi girin
    define('DB_PASS', 'YOUR_DATABASE_PASSWORD');            // ← Buraya kendi bilgilerinizi girin
    define('DB_NAME', 'if0_XXXXXXXX_digital_library');      // ← Buraya kendi bilgilerinizi girin
}
```

3. Dosyayı kaydedin ve sunucuya yükleyin

### Uploads Klasörü İzinleri

1. FileZilla'da `uploads/` klasörüne sağ tıklayın
2. **"File permissions..."** seçeneğine tıklayın
3. Numeric value: **`755`** girin
4. **"Recurse into subdirectories"** işaretleyin
5. **OK** butonuna tıklayın

---

## 5. Google OAuth Ayarları

### Google Cloud Console'da Redirect URI Ekleme

1. **https://console.cloud.google.com/** adresine gidin
2. Projenizi seçin
3. **Credentials** bölümüne gidin
4. OAuth 2.0 Client ID'nize tıklayın
5. **"Authorized redirect URIs"** bölümüne şunu ekleyin:
   ```
   https://digital-library.free.nf/auth/google_callback.php
   ```
6. **"Save"** butonuna tıklayın

### ⚠️ Önemli

- Proje otomatik olarak doğru redirect URI'yi kullanacaktır
- Google OAuth işleminin çalışması için HTTPS gereklidir
- InfinityFree otomatik olarak SSL sertifikası sağlar (24-48 saat içinde aktif olur)

---

## 6. Test ve Sorun Giderme

### İlk Test

1. Tarayıcınızda **https://digital-library.free.nf** adresine gidin
2. Ana sayfanın yüklendiğini kontrol edin
3. Ülke listesinin göründüğünü kontrol edin
4. Google Login butonunu test edin

### Yaygın Sorunlar ve Çözümleri

#### ❌ "Veritabanı bağlantı hatası"

**Çözüm:**
- `config.php` dosyasındaki veritabanı bilgilerini kontrol edin
- phpMyAdmin'de veritabanına bağlanabildiğinizi kontrol edin
- Database host'unuzun doğru olduğundan emin olun

#### ❌ "500 Internal Server Error"

**Çözüm:**
- `.htaccess` dosyasının doğru yüklendiğinden emin olun
- `uploads/` klasörünün izinlerini kontrol edin (755 olmalı)
- PHP hata loglarını kontrol edin (InfinityFree panelinden)

#### ❌ "Resimler yüklenmiyor"

**Çözüm:**
- `uploads/` klasörünün 755 izinlerine sahip olduğundan emin olun
- FileZilla ile resimleri `uploads/` klasörüne yükleyin
- `example_plants/` klasöründeki resimleri `uploads/` klasörüne kopyalayın

#### ❌ "Google Login çalışmıyor"

**Çözüm:**
- SSL sertifikasının aktif olduğundan emin olun (https)
- Google Cloud Console'da redirect URI'nin doğru eklendiğini kontrol edin
- Tarayıcı konsolunda hata olup olmadığını kontrol edin

#### ❌ "CSS/Stil yüklenmiyor"

**Çözüm:**
- Tarayıcıda sayfa kaynağını görüntüleyin (Ctrl+U)
- CSS dosya yollarının doğru olduğunu kontrol edin
- `.htaccess` dosyasının MIME type ayarlarını kontrol edin

---

## 📊 Performans Optimizasyonu

### Resim Optimizasyonu

1. Yüklediğiniz resimleri optimize edin:
   - JPEG resimleri %80-85 kalitede kaydedin
   - PNG resimleri TinyPNG ile sıkıştırın
   - Maksimum boyut: 1920x1080px

### Cache Ayarları

- `.htaccess` dosyası zaten cache ayarlarını içerir
- InfinityFree'nin CloudFlare entegrasyonunu aktif edin (opsiyonel)

---

## 🔒 Güvenlik Tavsiyeleri

1. **Hassas dosyaları koruyun:**
   - `.htaccess` dosyası zaten `config.php` ve diğer hassas dosyaları korumaktadır
   - `database/` klasörünü sunucuya yüklemeyin

2. **Güçlü veritabanı şifresi kullanın:**
   - InfinityFree otomatik oluşturulan şifreyi kullanır

3. **Google OAuth bilgilerini güvende tutun:**
   - `auth_config.php` dosyasındaki Client ID ve Secret'i paylaşmayın

4. **Düzenli yedekleme:**
   - Veritabanını düzenli olarak yedekleyin (phpMyAdmin → Export)
   - Uploads klasörünü yerel bilgisayarınızda yedekleyin

---

## 🚀 Sonraki Adımlar

Kurulum tamamlandıktan sonra:

1. ✅ Tüm sayfaları test edin
2. ✅ Google Login'i test edin
3. ✅ Admin paneline giriş yapın (eğer admin kullanıcısı eklediyseniz)
4. ✅ Bitki ekleme/düzenleme/silme işlemlerini test edin
5. ✅ Resim yükleme işlemini test edin
6. ✅ Arama fonksiyonunu test edin

---

## 📞 Destek

Sorun yaşarsanız:

1. Bu dokümanı tekrar okuyun
2. InfinityFree destek forumlarına bakın: https://forum.infinityfree.net/
3. Proje dokümantasyonunu kontrol edin: `docs/` klasörü

---

## ✨ Tebrikler!

Projeniz artık **https://digital-library.free.nf** adresinde canlıda! 🎉

---

**Son Güncelleme:** 30 Ekim 2025

