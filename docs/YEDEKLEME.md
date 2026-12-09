# Yedekleme ve geri yükleme

Yedek iki parçadan oluşur: **MySQL veritabanı** ve panelden yüklenen **site görselleri** (`storage/app/private/site-media`). İkisi birlikte alınmalı ve birlikte geri yüklenmelidir.

Betikler: `scripts/yedekle.sh` ve `scripts/geri-yukle.sh`. İkisi de cPanel'de bulunan `bash`, `mysqldump`, `mysql`, `gzip`, `tar` ve `sha256sum` araçlarıyla çalışır; Node.js veya ek paket gerektirmez.

## Güvenlik kuralları

- Yedekler **asla** `public_html`, `www`, proje dizini veya `public/` altında tutulmaz. Betik bu dizinlere yazmayı reddeder. Varsayılan yer `~/cilingirweb-yedekler` dizinidir (izin 700, dosyalar 600).
- Veritabanı parolası komut satırına veya cron satırına yazılmaz; yalnızca izni 600 olan kimlik dosyasında durur.
- Yedekler kişisel veri (müşteri adı, telefon, adres, konum) içerir. Bilgisayara indirilen kopyaları şifreli bir diskte saklayın, e-postayla göndermeyin.
- En az haftada bir yedeği hesap dışına (ör. şifreli harici disk) kopyalayın. Aynı sunucudaki yedek, sunucu kaybına karşı koruma sağlamaz.

## 1. Kimlik dosyası (bir kez)

cPanel **MySQL Databases** bölümünde yalnızca bu veritabanına yetkili kullanıcıyı kullanın. Terminalde:

```bash
cat > ~/.cilingirweb-yedek.cnf <<'CNF'
[client]
user=HESAP_cilingirweb
password=VERITABANI_PAROLASI
host=localhost

[cilingirweb]
database = HESAP_cilingirweb
CNF
chmod 600 ~/.cilingirweb-yedek.cnf
chmod +x ~/cilingirweb/scripts/*.sh
```

## 2. Elle yedek alma

```bash
~/cilingirweb/scripts/yedekle.sh
```

Her çalıştırma `~/cilingirweb-yedekler/cilingirweb-YYYYMMDD-HHMMSS/` altında `veritabani.sql.gz`, `site-media.tar.gz` ve `SHA256SUMS` dosyalarını üretir. 14 günden eski yedekler otomatik silinir (`CILINGIRWEB_SAKLA_GUN` ile değiştirilebilir).

## 3. cPanel cron görevi

cPanel > **Cron Jobs** > *Add New Cron Job*:

- Sıklık: her gün 03:17 (dakika `17`, saat `3`, diğerleri `*`)
- Komut:

```bash
/bin/bash $HOME/cilingirweb/scripts/yedekle.sh >> $HOME/cilingirweb-yedekler/yedek.log 2>&1
```

Cron e-posta adresi tanımlıysa hata çıktıları e-postayla da gelir. İlk geceden sonra `yedek.log` dosyasını ve yeni dizini kontrol edin.

## 4. Geri yükleme

1. **Önce deneyin:** cPanel'de boş bir deneme veritabanı (ör. `HESAP_cw_deneme`) açın, kimlik dosyasının bir kopyasında `database` satırını ona yönlendirin ve geri yüklemeyi orada deneyin:
   ```bash
   CILINGIRWEB_MYCNF=~/.cilingirweb-deneme.cnf ~/cilingirweb/scripts/geri-yukle.sh ~/cilingirweb-yedekler/cilingirweb-20261210-031700
   ```
2. Deneme başarılıysa canlı geri yükleme öncesinde **mevcut durumun da yedeğini alın** (`yedekle.sh`).
3. Canlı geri yükleme: `~/cilingirweb/scripts/geri-yukle.sh <yedek-dizini>`. Betik:
   - `SHA256SUMS` ile dosya bütünlüğünü doğrular; bozuk yedekte durur,
   - `EVET` yazılmadan işlem yapmaz,
   - siteyi bakım moduna alır (`php artisan down`), işlem bitince geri açar,
   - mevcut görselleri silmez; `site-media.onceki-TARİH` adıyla kenara alır.
4. Geri yükleme sonrası `/up`, ana sayfa ve `/admin` girişini kontrol edin. `php artisan migrate --status` ile şema uyumunu doğrulayın.

Not: `mysqldump` çıktısı yedekteki tabloları yeniden oluşturur; yedekten sonra eklenmiş **yeni tablolar** silinmez. Tam temiz geri yükleme için boş veritabanına yükleyip `.env` dosyasını o veritabanına yönlendirin.

## Doğrulama

v0.6.0'da betikler MySQL 8.4.13 üzerinde denendi: yedek alındı, veritabanına tablo eklenip görsel silindi, geri yükleme sonrası görsel geri geldi ve önceki klasör korundu. Yedek dizininin web köküne/proje içine verilmesi ve 600 dışı kimlik dosyası izinleri reddedildi.
