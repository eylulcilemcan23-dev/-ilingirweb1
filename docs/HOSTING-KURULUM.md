# CilingirWeb v1.0.0 hosting kurulum rehberi

Bu rehber, cPanel kullanan paylaşımlı hosting için yazılmıştır. Kurulum paketi `CilingirWeb-v1.0.0.zip` içinde Composer bağımlılıkları, derlenmiş CSS/JavaScript ve yönetim paneli dosyaları hazır gelir. **Sunucuda Node.js, npm veya Composer gerekmez.**

## 1. Hosting gereksinimleri

Minimum ve önerilen özelliklerin ayrı listesi: [SUNUCU-GEREKSINIMLERI.md](SUNUCU-GEREKSINIMLERI.md).

| | Minimum | Önerilen |
| --- | --- | --- |
| PHP | 8.3 | 8.4 |
| MySQL | 8.0 | 8.4 LTS (MariaDB 10.6+ de çalışır, ancak testler MySQL 8.4'te yapıldı) |
| Disk | 500 MB (açılmış uygulama ~150 MB + kayıtlar + yedekler) | 2 GB ve üzeri (14 günlük yedekle) |
| Bellek (PHP `memory_limit`) | 128 MB | 256 MB |
| `max_execution_time` | 30 sn | 60 sn |
| `upload_max_filesize` / `post_max_size` | 4 MB / 8 MB | 8 MB / 16 MB |
| SSL | Ücretsiz AutoSSL / Let's Encrypt | Aynı |
| Cron | cPanel Cron Jobs | Aynı |
| SSH / Terminal | Gerekmez | Kolaylık sağlar |

**Gerekli PHP eklentileri** (cPanel > *Select PHP Version* veya *MultiPHP INI Editor*):
`ctype, curl, dom, fileinfo, filter, hash, iconv, intl, json, libxml, mbstring, openssl, pcre, pdo, pdo_mysql, session, tokenizer, xml, xmlreader, zip`

Kurulum komutu bu eklentileri ve dosya izinlerini kendisi denetler. Eksik varsa hiçbir değişiklik yapmadan durur.

**MySQL:** `utf8mb4` karakter seti, `utf8mb4_unicode_ci` karşılaştırması. Veritabanı kullanıcısına yalnızca bu veritabanında **ALL PRIVILEGES** verin.

## 2. Klasör düzeni

```
/home/HESAP/
├── cilingirweb/          ← uygulama (ZIP içeriği). Herkese açık DEĞİL.
│   ├── public/           ← alan adının belge kökü buraya yönlendirilir
│   ├── storage/          ← kayıtlar, yüklenen görseller (yazılabilir olmalı)
│   ├── .env              ← gizli ayarlar (siz oluşturacaksınız)
│   └── ...
├── cilingirweb-yedekler/ ← otomatik yedekler (herkese açık DEĞİL)
└── public_html/          ← (yalnızca Yöntem B'de kullanılır)
```

**Yöntem A (önerilen):** cPanel > *Domains* > alan adı > *Manage* > **Document Root** = `cilingirweb/public`.

**Yöntem B (belge kökü değiştirilemiyorsa):** `cilingirweb/public` içindeki **tüm** dosyaları (gizli `.htaccess` dahil) `public_html` içine kopyalayın. Ardından `public_html/index.php` dosyasını paketteki `kurulum/public_html-index.php` ile değiştirin. Uygulama klasörünün adı `cilingirweb` olmalı ve `public_html` ile aynı seviyede durmalıdır. Güncellemelerde `public/build`, `public/css`, `public/js`, `public/fonts` klasörlerini yeniden kopyalayın.

> `.env`, `storage` veya uygulama klasörünü **asla** `public_html` içine koymayın.

## 3. Ortak hazırlık (SSH olsun olmasın)

1. **SSL:** cPanel > *SSL/TLS Status* > alan adı için **AutoSSL**'i çalıştırın. `https://` adresinin kilit simgesiyle açıldığını görün.
2. **PHP:** cPanel > *MultiPHP Manager* > alan adı için PHP 8.3 veya 8.4. *Select PHP Version* > *Extensions* bölümünde yukarıdaki eklentileri işaretleyin.
3. **Veritabanı:** cPanel > *MySQL Databases*: veritabanı oluşturun (`HESAP_cilingirweb`), güçlü parolalı kullanıcı oluşturun, kullanıcıyı veritabanına **ALL PRIVILEGES** ile ekleyin.
4. **Dosyalar:** cPanel > *File Manager* > `/home/HESAP` dizinine `CilingirWeb-v1.0.0.zip` dosyasını yükleyin > sağ tık **Extract**. `cilingirweb` klasörü oluşur. Ardından ZIP dosyasını silin.
5. **.env:** `cilingirweb/.env.uretim.example` dosyasını kopyalayıp adını `.env` yapın. *Edit* ile açın ve doldurun:
   - `APP_URL=https://alanadiniz.com.tr`
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`: 3. adımdaki değerler
   - `APP_KEY` alanını **boş bırakın**; kurulum komutu üretir.
   Sonra *Permissions*: `.env` → **600**.
6. **Belge kökü:** Yöntem A veya B.
7. **İzinler:** klasörler **755**, dosyalar **644**; `storage` ve `bootstrap/cache` altındaki klasörler PHP kullanıcısı tarafından yazılabilir olmalıdır (cPanel'de varsayılan 755 yeterlidir; "Permission denied" görürseniz bu iki klasöre 775 verin). **777 kullanmayın.**

## 4a. Kurulum — SSH / Terminal VARSA

cPanel > *Terminal* (veya SSH):

```bash
cd ~/cilingirweb
php -v                                   # 8.3 veya üzeri olmalı
php artisan cilingirweb:kurulum --eposta=sizin@alanadiniz.com.tr --ad="Ad Soyad"
```

Komut sırasıyla: gereksinimleri denetler → `APP_KEY` üretir → tabloları oluşturur (migration) → demo kayıtlarını siler → **ilk yöneticiyi** oluşturur → önbellekleri hazırlar → yayın kontrol listesini yazdırır.

İlk yöneticinin geçici parolası ekrana yazılmaz; yalnızca `storage/app/private/ilk-yonetici-bilgisi.txt` dosyasına (izin 600) yazılır:

```bash
cat storage/app/private/ilk-yonetici-bilgisi.txt
```

> Kendi parolanızı belirlemek isterseniz kurulumdan önce `php artisan migrate --force` ve ardından `php artisan cilingirweb:admin-olustur` (etkileşimli, en az 15 karakter) kullanabilirsiniz; sonra `cilingirweb:kurulum` mevcut yöneticiyi korur.

## 4b. Kurulum — SSH / Terminal YOKSA

cPanel > *Cron Jobs* ile komutu **bir kez** çalıştırın:

1. *Cron Email* alanına kendi e-postanızı yazın (komut çıktısı gelir; parola içermez).
2. *Add New Cron Job*: sıklık **Once Per Minute** (`* * * * *`), komut:
   ```
   cd $HOME/cilingirweb && /usr/local/bin/php artisan cilingirweb:kurulum --eposta=sizin@alanadiniz.com.tr >> $HOME/cilingirweb/storage/logs/kurulum.log 2>&1
   ```
   PHP yolu hostinge göre değişebilir (`/usr/local/bin/php`, `/opt/cpanel/ea-php83/root/usr/bin/php`). *MultiPHP Manager* veya hosting desteğinden doğru yolu öğrenin.
3. 2 dakika bekleyin, sonra **cron görevini silin.** (Komut tekrar çalışsa da zarar vermez: ikinci yönetici oluşturmaz.)
4. *File Manager* ile `cilingirweb/storage/logs/kurulum.log` dosyasını açın; “Kurulum tamamlandı” yazmalıdır.
5. `cilingirweb/storage/app/private/ilk-yonetici-bilgisi.txt` dosyasını açıp geçici parolayı alın.

## 5. İlk giriş ve iki aşamalı doğrulama (zorunlu)

1. Telefonunuza **Google Authenticator**, **Microsoft Authenticator** veya benzeri bir uygulama kurun.
2. `https://alanadiniz.com.tr/admin/login` adresinde e-posta ve geçici parolayla giriş yapın.
3. Panel sizi **İki faktörlü kimlik doğrulamayı kur** ekranına yönlendirir: **Kur** → QR kodu uygulamayla okutun → 6 haneli kodu ve geçici parolayı girin → **İleri**.
4. Ekrana gelen **8 kurtarma kodunu** indirin veya yazdırın, güvenli bir yerde saklayın (telefon kaybolursa tek giriş yolu budur) → **Doğrulama uygulamasını etkinleştir**.
5. Sağ üst menü > **Hesap Güvenliği**: geçici parolayı en az 15 karakterlik kendi parolanızla değiştirin.
6. `storage/app/private/ilk-yonetici-bilgisi.txt` dosyasını **silin**.

## 6. Otomatik yedekleme

Ayrıntı: [YEDEKLEME.md](YEDEKLEME.md). Özet:

1. File Manager'da ana dizinde (`/home/HESAP`) `.cilingirweb-yedek.cnf` dosyası oluşturun (izin **600**):
   ```
   [client]
   user=HESAP_cilingirweb
   password=VERITABANI_PAROLASI
   host=localhost

   [cilingirweb]
   database = HESAP_cilingirweb
   ```
2. `cilingirweb/scripts/yedekle.sh` dosyasına izin **755** verin.
3. *Cron Jobs* > her gün 03:17 (`17 3 * * *`):
   ```
   /bin/bash $HOME/cilingirweb/scripts/yedekle.sh >> $HOME/cilingirweb-yedekler/yedek.log 2>&1
   ```
4. Ertesi gün `~/cilingirweb-yedekler/` altında tarihli klasör oluştuğunu kontrol edin. Haftada bir yedeği bilgisayarınıza indirip şifreli bir diskte saklayın.

Uygulamanın kendisi zamanlanmış görev (Laravel scheduler) veya kuyruk işçisi **gerektirmez**; tek cron görevi yedeklemedir.

## 7. Yayına alma

1. Panelde **Site Ayarları**: işletme adı, telefon, WhatsApp, çalışma saatleri, KVKK aydınlatma metni.
2. **Hizmetler** ve **Hizmet Bölgeleri**: gerçek kayıtlar.
3. Yayın kontrolü (SSH: `php artisan cilingirweb:yayin-kontrol`; SSH yoksa kurulum cron'unu bir kez daha çalıştırın, çıktının sonu kontrol listesidir). Tüm maddeler **[TAMAM]** olmalı.
4. [YAYIN-KONTROL-LISTESI.md](YAYIN-KONTROL-LISTESI.md) maddelerini işaretleyin.
5. Google Search Console'a alan adını ekleyin; doğrulama kodunu Site Ayarları > SEO'ya girin; `https://alanadiniz.com.tr/sitemap.xml` adresini gönderin.

## 8. .env değişikliği sonrası

`.env` dosyasını değiştirdiğinizde ayar önbelleğini yenileyin: SSH ile `php artisan optimize`; SSH yoksa kurulum cron'unu bir kez çalıştırın (komut önbelleği de yeniler).

## 9. Güncelleme (sonraki sürümler)

1. Önce yedek alın (`scripts/yedekle.sh`).
2. `.env` ve `storage/` klasörüne **dokunmadan** diğer dosyaları yeni paketteki dosyalarla değiştirin.
3. SSH: `php artisan cilingirweb:kurulum` (veya `migrate --force` + `optimize`). SSH yoksa kurulum cron'u.

## 10. Sorun giderme

| Belirti | Çözüm |
| --- | --- |
| Beyaz sayfa / 500 | `storage/logs/laravel-TARİH.log` dosyasına bakın. Çoğunlukla `.env` veritabanı bilgisi veya izin hatasıdır. `APP_DEBUG`'ı açmayın; üretimde zaten kapalı tutulur. |
| CSS yok, sayfa düz görünüyor | `APP_URL` tarayıcıdaki adresle aynı olmalı (https dahil). Yöntem B'de `build` klasörünün `public_html` içinde olduğunu kontrol edin. |
| “419 Oturum süresi doldu” | `APP_URL` ve `SESSION_SECURE_COOKIE=true` yalnızca HTTPS ile kullanılmalı; site `http://` açılıyorsa SSL'i etkinleştirin. |
| “Permission denied” | `storage` ve `bootstrap/cache` klasörlerine 775 verin. |
| Kurulum “[EKSİK] PHP eklentisi” diyor | *Select PHP Version* > *Extensions* bölümünden ilgili eklentiyi açın. |
| Telefon kayboldu, 2FA kodu yok | Kurtarma kodlarından biriyle girin (“Kurtarma kodu kullan”). Kod da yoksa: hosting desteği veya geliştiriciyle iletişime geçin (HANDOVER.md'deki prosedür). |
