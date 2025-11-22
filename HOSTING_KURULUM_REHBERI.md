# 🚀 Digital Library - Kişisel Hosting Kurulum Rehberi

## Hosting Bilgileriniz

✅ **Main Domain:** zkgigs4p.infinityfree.com  
✅ **FTP Hostname:** ftpupload.net  
✅ **FTP Username:** if0_40296511  
✅ **MySQL Hostname:** sql313.infinityfree.com  
✅ **MySQL Username:** if0_40296511  
✅ **Hosting Volume:** vol14_6

---

## 📋 Kurulum Adımları

### ✅ Adım 1: Veritabanı Oluşturma (5 dakika)

1. **InfinityFree kontrol paneline** giriş yapın
2. **"MySQL Databases"** bölümüne gidin
3. **"Create Database"** butonuna tıklayın
4. **Database Name** olarak girin: `digital_library`
5. **"Create Database"** butonuna tıklayın
6. ⚠️ **ÖNEMLİ:** Oluşturulan veritabanının tam adı ve şifresi gösterilecek:
   - Database Name: `if0_40296511_digital_library` (örnek)
   - Database Password: (şifre gösterilecek - not alın!)

7. Bu şifreyi **config.php** dosyasına girmeniz gerekecek

---

### ✅ Adım 2: Veritabanını İçe Aktarma (3 dakika)

1. InfinityFree panelinde **"phpMyAdmin"** butonuna tıklayın
2. Giriş bilgileri:
   - **Username:** `if0_40296511`
   - **Password:** (yukarıda aldığınız şifre)
   - **Server:** `sql313.infinityfree.com`

3. Giriş yaptıktan sonra sol taraftan **`if0_40296511_digital_library`** veritabanını seçin
4. Üst menüden **"Import"** sekmesine tıklayın
5. **"Choose File"** butonuna tıklayın
6. **`database/database.sql`** dosyasını seçin
7. Sayfanın altındaki **"Go"** butonuna tıklayın
8. ✅ "Import has been successfully finished" mesajını göreceksiniz

---

### ✅ Adım 3: Dosyaları FileZilla ile Yükleme (10 dakika)

1. **FileZilla** programını açın (yoksa indir: https://filezilla-project.org/)

2. Bağlantı bilgilerini girin:
   - **Host:** `ftpupload.net`
   - **Username:** `if0_40296511`
   - **Password:** (InfinityFree panelinde gösterilen FTP şifresi)
   - **Port:** `21`

3. **"Quickconnect"** butonuna tıklayın

4. Sağ tarafta (sunucu) **`htdocs`** klasörünü bulun ve çift tıklayın

5. Sol taraftan (bilgisayarınız) proje klasörünüzü açın:
   ```
   C:\wamp64\www\digital-library-main\
   ```

6. **Şu dosya ve klasörleri seçin ve sürükleyin:**
   ```
   ✅ index.php
   ✅ config.php
   ✅ country.php
   ✅ add_plant.php
   ✅ edit_plant.php
   ✅ delete_plant.php
   ✅ search.php
   ✅ access.php
   ✅ .htaccess
   ✅ auth/ (klasör)
   ✅ admin/ (klasör)
   ✅ assets/ (klasör)
   ✅ uploads/ (klasör - boş bile olsa)
   ```

7. **❌ YÜKLEMEYIN:**
   ```
   ❌ database/ (güvenlik riski)
   ❌ docs/ (gerek yok)
   ❌ example_plants/ (isteğe bağlı)
   ❌ start-ngrok.bat (gerek yok)
   ❌ .git/ (varsa)
   ```

8. Yükleme tamamlanana kadar bekleyin (~5-10 dakika)

---

### ✅ Adım 4: config.php Dosyasını Güncelleme (2 dakika)

**ÖNEMLİ:** Şu anda config.php dosyasında şifre eksik!

#### Seçenek 1: Yüklemeden Önce Düzenle (Önerilen)

1. Bilgisayarınızda `config.php` dosyasını açın
2. Satır 25'i bulun:
   ```php
   define('DB_PASS', 'YOUR_DATABASE_PASSWORD');
   ```
3. `YOUR_DATABASE_PASSWORD` yerine veritabanı şifrenizi yazın:
   ```php
   define('DB_PASS', 'sizin_sifreniz_buraya');
   ```
4. Dosyayı kaydedin
5. FileZilla ile tekrar yükleyin (üzerine yazacak)

#### Seçenek 2: Sunucuda Düzenle

1. InfinityFree panelinde **"Online File Manager"** açın
2. `htdocs/config.php` dosyasını bulun
3. Sağ tıklayıp **"Edit"** seçin
4. Satır 25'i bulun ve şifreyi girin
5. Kaydedin

---

### ✅ Adım 5: uploads/ Klasörü İzinlerini Ayarlama (1 dakika)

1. FileZilla'da `htdocs/uploads/` klasörüne sağ tıklayın
2. **"File permissions..."** seçin
3. Numeric value: **`755`** girin
4. **"Recurse into subdirectories"** işaretleyin
5. **"OK"** butonuna tıklayın

---

### ✅ Adım 6: Google OAuth Ayarları (2 dakika)

1. **https://console.cloud.google.com/** adresine gidin
2. Projenizi seçin
3. Sol menüden **"Credentials"** seçin
4. OAuth 2.0 Client ID'nize tıklayın
5. **"Authorized redirect URIs"** bölümüne şu URL'leri ekleyin:
   ```
   http://zkgigs4p.infinityfree.com/auth/google_callback.php
   https://zkgigs4p.infinityfree.com/auth/google_callback.php
   ```
   
   Eğer custom domain varsa:
   ```
   https://digital-library.free.nf/auth/google_callback.php
   ```

6. **"Save"** butonuna tıklayın

---

### ✅ Adım 7: Test Etme (5 dakika)

1. Tarayıcınızda şu adresi açın:
   ```
   http://zkgigs4p.infinityfree.com
   ```

2. **Kontrol Listesi:**
   - [ ] Ana sayfa açılıyor
   - [ ] Ülkeler listeleniyor
   - [ ] CSS stilleri düzgün görünüyor
   - [ ] Google Login butonu var
   - [ ] Bir ülkeye tıklayınca bitki listesi açılıyor

3. **Google Login Test:**
   - [ ] "Login" butonuna tıklayın
   - [ ] Google hesap seçimi açılıyor
   - [ ] Giriş yapabiliyorsunuz
   - [ ] Kullanıcı adınız görünüyor

4. **Admin Kullanıcısı Ekle (İsteğe Bağlı):**
   - phpMyAdmin'e giriş yapın
   - "SQL" sekmesine tıklayın
   - `database/database_add_admin.sql` dosyasındaki kodu kopyalayın
   - Email adresini kendi email'iniz ile değiştirin
   - "Go" butonuna tıklayın

---

## 🐛 Sorun Giderme

### ❌ "Veritabanı bağlantı hatası"

**Çözüm:**
1. `config.php` dosyasını kontrol edin
2. Veritabanı şifresinin doğru olduğundan emin olun
3. phpMyAdmin'e aynı bilgilerle bağlanabildiğinizi test edin

**Test için phpMyAdmin bilgileri:**
- Host: `sql313.infinityfree.com`
- Username: `if0_40296511`
- Password: (veritabanı şifreniz)

---

### ❌ "500 Internal Server Error"

**Çözüm:**
1. `.htaccess` dosyasının yüklendiğini kontrol edin
2. `uploads/` klasörünün izinlerini kontrol edin (755)
3. InfinityFree panelinde "Error Logs" bölümünü kontrol edin

---

### ❌ "Resimler yüklenmiyor"

**Çözüm:**
1. `uploads/` klasörünün var olduğunu kontrol edin
2. Klasör izinlerinin 755 olduğunu kontrol edin
3. Örnek resimler için `example_plants/` klasöründeki resimleri `uploads/` klasörüne kopyalayın

---

### ❌ "Google Login çalışmıyor"

**Çözüm:**
1. SSL sertifikasının aktif olup olmadığını kontrol edin (24-48 saat sürebilir)
2. Google Console'da redirect URI'nin doğru eklendiğini kontrol edin
3. Şu redirect URI'yi eklediğinizden emin olun:
   ```
   http://zkgigs4p.infinityfree.com/auth/google_callback.php
   ```

---

### ❌ "CSS yüklenmiyor / Sayfa düzgün görünmüyor"

**Çözüm:**
1. `assets/styles.css` dosyasının yüklendiğini kontrol edin
2. Browser cache'ini temizleyin (Ctrl + Shift + R)
3. Tarayıcı konsolunda (F12) hata var mı kontrol edin

---

## 📊 İlerleme Takibi

```
[✅] 1. Veritabanı oluşturuldu
[✅] 2. Veritabanı import edildi
[✅] 3. Dosyalar FTP ile yüklendi
[✅] 4. config.php güncellendi
[✅] 5. uploads/ izinleri ayarlandı
[✅] 6. Google OAuth yapılandırıldı
[✅] 7. Test tamamlandı
```

---

## 🎯 Sonraki Adımlar

### Örnek Bitkiler Ekleme

1. FileZilla'da `example_plants/` klasöründeki resimleri seçin
2. `htdocs/uploads/` klasörüne kopyalayın
3. phpMyAdmin'de veritabanınızı açın
4. `database/import_turkish_plants.php` içeriğini kullanarak bitkileri ekleyin

### Custom Domain Bağlama (İsteğe Bağlı)

1. InfinityFree panelinde "Addon Domains" bölümüne gidin
2. `digital-library.free.nf` domain'ini ekleyin
3. DNS ayarlarını yapın

---

## ✅ Tamamlandı!

Projeniz artık canlıda! 🎉

**Site Adresi:** http://zkgigs4p.infinityfree.com

**SSL Aktif Olunca:** https://zkgigs4p.infinityfree.com (24-48 saat içinde)

---

## 📞 Destek

Sorun yaşarsanız:
1. Bu rehberi tekrar okuyun
2. `docs/FREE_NF_KURULUM.md` detaylı rehbere bakın
3. InfinityFree destek forumlarına bakın: https://forum.infinityfree.net/

---

**Son Güncelleme:** 30 Ekim 2025  
**Hosting:** InfinityFree (zkgigs4p.infinityfree.com)

