# Sunucu gereksinimleri (CilingirWeb v1.0.0)

Paylaşımlı cPanel hosting için hazırlanmıştır. Sunucuda Node.js, npm veya Composer gerekmez; kurulum paketi hazır derlenmiş gelir.

## Minimum özellikler

Sitenin çalışması için gereken en düşük değerler. Bunların altında kurulum komutu durur veya site kararsız çalışır.

- **Kontrol paneli:** cPanel (File Manager, MySQL Databases, Cron Jobs, MultiPHP Manager)
- **PHP:** 8.3
- **PHP eklentileri:** ctype, curl, dom, fileinfo, filter, hash, iconv, intl, json, libxml, mbstring, openssl, pcre, pdo, pdo_mysql, session, tokenizer, xml, xmlreader, zip
- **PHP ayarları:** `memory_limit` 128 MB, `max_execution_time` 30 sn, `upload_max_filesize` 4 MB, `post_max_size` 8 MB
- **Veritabanı:** MySQL 8.0 (veya MariaDB 10.6), `utf8mb4` / `utf8mb4_unicode_ci`, 1 veritabanı + 1 kullanıcı
- **Disk:** 500 MB (açılmış uygulama ~150 MB, kayıtlar ve birkaç günlük yedek)
- **Web sunucusu:** Apache veya LiteSpeed, `.htaccess` ve `mod_rewrite` etkin
- **SSL:** Ücretsiz AutoSSL / Let's Encrypt (HTTPS zorunlu)
- **Cron:** En az 1 cron görevi (günlük yedek)
- **Erişim:** SSH gerekmez (kurulum cPanel Cron ile yapılabilir)

## Önerilen özellikler

Rahat çalışma, güvenli yedekleme ve kolay bakım için önerilen değerler.

- **Kontrol paneli:** cPanel + **Terminal / SSH erişimi**
- **PHP:** 8.4 (8.3 de desteklenir)
- **PHP eklentileri:** minimum listesine ek olarak OPcache etkin
- **PHP ayarları:** `memory_limit` 256 MB, `max_execution_time` 60 sn, `upload_max_filesize` 8 MB, `post_max_size` 16 MB
- **Veritabanı:** **MySQL 8.4 LTS** (testler bu sürümde yapıldı)
- **Disk:** 2 GB veya üzeri, SSD/NVMe (14 günlük yedek için yer)
- **Web sunucusu:** LiteSpeed veya Apache + HTTP/2
- **SSL:** AutoSSL + cPanel'de *Force HTTPS Redirect*
- **Cron:** Sınırsız veya en az 5 görev
- **Yedek:** Hosting firmasının ayrıca günlük hesap yedeği (JetBackup vb.)
- **Konum:** Türkiye'de veya Avrupa'da sunucu (ziyaretçilere düşük gecikme; KVKK yurt dışı aktarım değerlendirmesi için hukuki danışmanınıza danışın)
- **E-posta:** Alan adına bağlı e-posta hesabı (yönetici hesabı ve Search Console için)

## Gerekmeyenler

- Node.js, npm, Composer, Redis, kuyruk işçisi (queue worker), Laravel zamanlayıcısı (scheduler), VPS veya root erişimi.
