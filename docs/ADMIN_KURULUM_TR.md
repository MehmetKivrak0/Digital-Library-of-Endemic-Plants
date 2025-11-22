# 👑 Admin Sistemi - Hızlı Kurulum Kılavuzu

## 📌 Özet
**ertugrul16taskiran@gmail.com** hesabı artık admin olarak ayarlandı ve sitedeki **TÜM** bitkileri düzenleyip silebilir!

---

## ⚡ Hızlı Kurulum (3 Adım)

### 1️⃣ Database'i Güncelle

**phpMyAdmin'i aç:**
```
http://localhost/phpmyadmin
```

**Adımlar:**
1. Sol taraftan `digital_library` veritabanını seç
2. Üstten "SQL" sekmesine tıkla
3. `database_add_admin.sql` dosyasını aç ve içeriği kopyala
4. phpMyAdmin'e yapıştır
5. "Go" butonuna tıkla

✅ Bu işlem `users` tablosuna `is_admin` kolonunu ekleyecek.

---

### 2️⃣ Admin Hesabıyla Giriş Yap

**Giriş sayfasına git:**
```
http://localhost/digital-library/login.php
```

**Adımlar:**
1. "Continue with Google" butonuna tıkla
2. `ertugrul16taskiran@gmail.com` ile giriş yap
3. Hesabı yetkilendir

✅ İlk girişte otomatik olarak admin yetkisi verilecek!

---

### 3️⃣ Admin Olduğunu Doğrula

Ana sayfaya git ve kontrol et:

**Göreceklersin:**
- ✨ İsmin yanında **👑 Admin** rozeti (parlayan animasyonlu)
- ✅ Herhangi bir ülkeye git
- ✅ **TÜM** bitkilerde "Edit" ve "Delete" butonları göreceksin
- ✅ Başkalarının eklediği bitkileri düzenleyip silebilirsin!

---

## 🎯 Admin Yetkileri

### ✅ Yapabileceklerin:
1. **Tüm bitkileri düzenle** - Kim eklerse eklesin
2. **Tüm bitkileri sil** - Kendi eklediğin veya başkasının
3. **Yeni bitki ekle** - Normal kullanıcılar gibi
4. **Admin badge** - İsmin yanında 👑 Admin yazacak

### ❌ Normal Kullanıcılar:
- Sadece kendi ekledikleri bitkileri düzenleyebilir/silebilir
- Başkalarının bitkilerine müdahale edemez
- Admin badge'i yok

---

## 🎨 Admin Badge Görünümü

```
[Profil Fotoğrafı] Ertuğrul Taşkıran [👑 Admin] [Logout]
```

**Özellikler:**
- Altın sarısı gradient renk
- 2 saniyede bir parlama efekti
- Mobilde de görünür
- Responsive tasarım

---

## 🧪 Test Etme

### Test 1: Admin Badge
1. Giriş yap
2. Üst kısımda isminin yanında **👑 Admin** badge'ini gör

### Test 2: Başkasının Bitkisini Düzenle
1. Herhangi bir ülkeye git (örn: Turkey)
2. Senin EKLEMEDİĞİN bir bitkiyi seç
3. "✏️ Edit" butonunu gör
4. Tıkla ve düzenle
5. ✅ Başarılı olmalı!

### Test 3: Başkasının Bitkisini Sil
1. Bir bitkide "🗑️ Delete" butonuna tıkla
2. Onaylama sayfası gelecek
3. "Yes, Delete Plant" de
4. ✅ Başarılı olmalı!

---

## 🔧 Sorun Giderme

### Admin Badge Görünmüyor
**Çözüm:**
1. Çıkış yap (`logout.php`)
2. Tekrar `ertugrul16taskiran@gmail.com` ile giriş yap
3. Eğer hala görünmüyorsa, phpMyAdmin'de kontrol et:

```sql
SELECT * FROM users WHERE email = 'ertugrul16taskiran@gmail.com';
```

`is_admin` kolonu `1` olmalı. Değilse:

```sql
UPDATE users SET is_admin = 1 WHERE email = 'ertugrul16taskiran@gmail.com';
```

### Başkalarının Bitkilerini Düzenleyemiyorum
**Kontroller:**
1. Admin badge görünüyor mu?
2. Çıkış yapıp tekrar giriş yap
3. Tarayıcı cache'ini temizle (Ctrl+F5)

### "Not Owner" Hatası Alıyorum
**Çözüm:**
- `session.php` dosyasının güncel olduğundan emin ol
- `userOwnsPlant()` fonksiyonu `isAdmin()` kontrolü yapıyor olmalı

---

## 📱 Mobil (Ngrok) ile Admin

Ngrok üzerinden de admin özellikleri çalışır:

1. Ngrok'u çalıştır
2. Mobil cihazdan ngrok URL'ine gir
3. `ertugrul16taskiran@gmail.com` ile giriş yap
4. ✅ Tüm admin özellikleri aktif!

---

## 🔒 Güvenlik

**Sadece Bu Email Admin:**
- ✅ Sadece `ertugrul16taskiran@gmail.com`
- ✅ Başka kimse admin olamaz
- ✅ Google OAuth ile doğrulama
- ✅ Database'de `is_admin = 1` flag'i

**Otomatik Tanıma:**
- İlk giriş: Otomatik admin yetkisi
- Sonraki girişler: Database'den admin durumu okunur

---

## 🆕 Başka Admin Eklemek İstersan

### Yöntem 1: SQL ile
```sql
UPDATE users SET is_admin = 1 WHERE email = 'yeni@email.com';
```

### Yöntem 2: Kod ile
`google_callback.php` dosyasını aç, satır 78:

```php
// Eski (tek admin):
$is_admin = ($user_info['email'] === 'ertugrul16taskiran@gmail.com') ? 1 : 0;

// Yeni (çoklu admin):
$admin_emails = [
    'ertugrul16taskiran@gmail.com',
    'yeni@email.com',
    'baska@email.com'
];
$is_admin = in_array($user_info['email'], $admin_emails) ? 1 : 0;
```

---

## 📋 Değiştirilen Dosyalar

1. ✅ `database_add_admin.sql` - Yeni SQL dosyası
2. ✅ `session.php` - `isAdmin()` fonksiyonu eklendi
3. ✅ `google_callback.php` - Admin email tanıma
4. ✅ `index.php` - Admin badge eklendi
5. ✅ `styles.css` - Admin badge stilleri
6. ✅ `country.php` - Zaten çalışıyor
7. ✅ `edit_plant.php` - Zaten çalışıyor
8. ✅ `delete_plant.php` - Zaten çalışıyor

**Not:** `userOwnsPlant()` fonksiyonu artık admin'i bypass ediyor!

---

## 🎉 Tamamlandı!

**Admin sistemi hazır!**

Şimdi yapman gerekenler:
1. ✅ `database_add_admin.sql`'i çalıştır
2. ✅ Admin hesabıyla giriş yap
3. ✅ Admin badge'ini gör
4. ✅ Tüm bitkileri düzenle/sil

**Her şey otomatik çalışıyor!** 👑

---

*Sorular için: `ADMIN_SETUP.md` dosyasına (İngilizce detaylı versiyon) veya kod yorumlarına bak.*

