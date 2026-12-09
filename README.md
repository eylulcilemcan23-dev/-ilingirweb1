# CilingirWeb v1.0.0 (sürüm adayı)

7/24 mobil çilingir hizmeti için Türkçe web sitesi ve işletme yönetim sistemi. Aşama 02, Laravel ve Filament altyapısına Blade ve Tailwind CSS ile hazırlanmış müşteri sitesini ekler. Yönetici paneli `/admin` yolundadır. Sağlık kontrolü `/up` yolundadır.

Önceki Next.js sürümüne Git geçmişindeki `17fa905` commit’inden erişilebilir.

## Üretim kurulumu (müşteri teslimi)

Hazır kurulum paketi ve belgeler:

- [Sunucu gereksinimleri (minimum / önerilen)](docs/SUNUCU-GEREKSINIMLERI.md)
- [Hosting kurulum rehberi](docs/HOSTING-KURULUM.md): cPanel, SSH'lı ve SSH'sız kurulum, HTTPS, belge kökü, cron, izinler.
- [Müşteri kullanım kılavuzu](docs/KULLANIM-KILAVUZU.md)
- [Yayın öncesi kontrol listesi](docs/YAYIN-KONTROL-LISTESI.md)
- [Yedekleme ve geri yükleme](docs/YEDEKLEME.md)
- Paket üretimi: `scripts/paket-olustur.sh v1.0.0` → `dist/CilingirWeb-v1.0.0.zip` (Composer bağımlılıkları, derlenmiş CSS/JS ve Filament dosyaları dahil; `.env`, test, demo ve geliştirme dosyaları hariç). Paket `scripts/paket-denetle.sh` ile gizli bilgi taramasından geçmeden oluşmaz.
- Sunucuda tek komut: `php artisan cilingirweb:kurulum --eposta=...` (SSH yoksa cPanel Cron ile bir kez).

Aşağıdaki bölümler geliştirme ortamı içindir.

## Gereksinimler

- PHP 8.3 veya üzeri ve Composer 2
- MySQL 8.4 LTS, `utf8mb4` karakter seti
- PHP eklentileri arasında PDO MySQL, DOM/XML, cURL, Fileinfo, Intl, Mbstring, OpenSSL ve Zip bulunmalı. Varsayılan testler için PDO SQLite gerekir.
- Derleme ortamında Node.js 22.12 veya üzeri ve npm

Composer ve npm kilit dosyaları, Laravel 12, Filament 5, Tailwind CSS 4 ve Vite 7'nin kurulan sürümlerini sabitler.

## Yerel kurulum

MySQL'de bir veritabanı ve yalnızca bu veritabanına yetkili bir uygulama kullanıcısı oluşturun. Proje kökünde aşağıdaki komutları çalıştırın.

```bash
cp .env.example .env
composer install
php artisan key:generate
```

`.env` dosyasındaki `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` ve `DB_PASSWORD` değerlerini düzenleyin. Normal geliştirme ortamında `APP_ENV=local` kullanın. Tarayıcı üzerinden açacağınız adresi `APP_URL` olarak kaydedin.

```bash
php artisan migrate
php artisan filament:assets
npm ci
npm run build
php artisan cilingirweb:admin-olustur
php artisan serve
```

`/admin/login` adresinden oturum açın. Yönetici komutu parolayı gizli ve iki kez alır. En az 15 karakter kullanın. Her yönetici için ayrı hesap oluşturun. Panelde açık kayıt ve web üzerinden parola sıfırlama kapalıdır.

## Geliştirme ve test

```bash
npm run dev
```

Uygulama sunucusunu ayrı bir terminalde çalıştırın. Değişiklikten sonra şu kontrolleri proje kökünden yürütün.

```bash
composer validate --strict
composer check-platform-reqs
composer audit --locked
vendor/bin/pint --test
php artisan test
npm run build
```

Varsayılan test veritabanı bellekteki SQLite'tır. MySQL doğrulaması için yalnızca testlere ayrılmış boş bir veritabanı oluşturun. Testler migration'ları yeniden çalıştırır ve verileri silebilir.

```bash
DB_CONNECTION=mysql DB_DATABASE=cilingirweb_test php artisan test
```

Test sunucusu veya kullanıcısı farklıysa `DB_HOST`, `DB_PORT`, `DB_USERNAME` ve `DB_PASSWORD` değerlerini test ortamından verin. Üretim veritabanı kimlik bilgilerini test ortamına aktarmayın.

## cPanel kurulumu

1. MultiPHP Manager üzerinden alan adı ve terminalde PHP 8.3 veya üstünü seçin. Yukarıdaki PHP eklentilerini etkinleştirin. Alan adı için AutoSSL veya geçerli bir TLS sertifikası kullanın.
2. Uygulama dosyalarını web kökünün dışına yerleştirin. cPanel **Domains** bölümünde alan adının belge kökünü uygulamanın `public/` dizinine yönlendirin. Örneğin, uygulama `/home/HESAP/cilingirweb` altındaysa belge kökü `/home/HESAP/cilingirweb/public` olur. Ana alan adının belge kökü değiştirilemiyorsa barındırma sağlayıcısından yapılandırmasını isteyin. Apache veya LiteSpeed sunucusunda `public/.htaccess` yönlendirmelerinin çalıştığını kontrol edin.
3. cPanel'de MySQL veritabanı ve kullanıcı oluşturun. Hesap ön ekli tam adları `.env` dosyasına girin. Üretimde `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://alan-adiniz.example`, `SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true`, `SITE_DEMO=false` ve `LOG_LEVEL=warning` kullanın. Üretimde `APP_DEBUG=true` yazılsa bile uygulama hata ayrıntılarını göstermez. `storage/` ve `bootstrap/cache/` dizinlerine PHP kullanıcısının yazabildiğini doğrulayın.
4. İlk kurulumda `php artisan key:generate` çalıştırın ve anahtarı dağıtımlar arasında koruyun. Aşağıdaki üretim komutlarını uygulayın. Mevcut bir üretim veritabanına migration uygulamadan önce yedek alın.

   ```bash
   composer install --no-dev --prefer-dist --optimize-autoloader
   composer check-platform-reqs --no-dev
   php artisan migrate --force
   php artisan filament:assets
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. Node.js barındırmada kurulu değilse `npm ci` ve `npm run build` komutlarını derleme ortamında çalıştırıp üretilen `public/build/` dizinini dağıtıma ekleyin. Filament varlıklarının `public/css/filament/`, `public/js/filament/` ve `public/fonts/filament/` altında bulunduğunu kontrol edin.
6. İlk yöneticiyi cPanel Terminal veya SSH üzerinden `php artisan cilingirweb:admin-olustur` ile oluşturun. HTTPS üzerinden `/up` yanıtını ve `/admin/login` oturum açma/çıkış akışını doğrulayın. Üretimde ilk girişte iki aşamalı doğrulama kurulumu istenir.
7. Yayından önce `php artisan cilingirweb:yayin-kontrol` çalıştırın. Komut eksik bir madde bildirirse yayına geçmeyin.
8. Yedekleme cron görevini [docs/YEDEKLEME.md](docs/YEDEKLEME.md) rehberine göre kurun.

Saat dilimi `Europe/Istanbul`, uygulama dili `tr` ve yedek dil `en` olarak ayarlanır. `.env`, üretilen anahtarlar, yerel veritabanları ve derleme çıktıları Git dışında tutulur.

## Müşteri sitesi ve demo içeriği
Sürümün kapsamı, doğrulama sonuçları ve Aşama 03 başlangıç noktası için [proje devir belgesine](DEVIR.md) bakın.

Aşama 02 ile müşteri sitesi `/` adresinde açılır. Demo hizmetleri yerel veya inceleme ortamına yüklemek için migration'dan sonra şu komutu çalıştırın.

```bash
php artisan db:seed --class=DemoServiceSeeder
npm run build
```

Seeder, mevcut hizmet kayıtlarını ezmez. Hizmetler `services` tablosunda başlık, URL adı, açıklama, sıralama, yayın ve demo alanlarıyla saklanır. Gösterim aynı Eloquent sorgusundan beslenir. Bir sonraki yönetim aşamasında Filament düzenleme ekranı bu tabloya bağlanabilir.

- `SITE_NAME`, `SITE_LOGO`, `SITE_NAVY` ve `SITE_GOLD` marka görünümünü ayarlar. Logo için uygulamadan erişilebilen bir görsel yolu veya HTTPS adresi kullanın. Renkleri altı haneli hex olarak girin ve metin kontrastını doğrulayın.
- `SITE_PHONE` ve `SITE_WHATSAPP` alanlarına (veya panelde Site Ayarları > İşletme) uluslararası biçimde gerçek iletişim numaralarını girin. Numara girilmemişse ilgili **Hemen Ara** veya **WhatsApp** düğmesi pasif görünür ve bağlantı içermez.
- Örnek hizmetler ve bölgeler `SITE_DEMO=true` ile gösterilir ve sayfalara indeksleme engeli eklenir. İletişim, gerçek servis kapsamı ve işletme aydınlatma metni hazırlandığında `SITE_DEMO=false` kullanın. Demo hizmetler bu durumda gizlenir.
- Servis formu talepleri kaydeder. Konum paylaşımı isteğe bağlıdır ve HTTPS veya localhost ile tarayıcı izni gerektirir. Ziyaretçi koordinatları gönderimden önce kaldırabilir. Harita sağlayıcısı yalnızca ziyaretçi dış bağlantıyı açtığında çağrılır.
- `public/images/door.webp` ana kapı görselidir. Hizmet kartları için aynı stilde dört WebP görseli üretildi. Üçüncü taraf stok görsel kullanılmadı.

## Yönetim paneli

Aşama 03, `/admin` altında hizmet, bölge, yorum, site ayarları ve SEO yönetimini ekler. Parola değişimine yönetici hesap menüsünden erişilir. Yorumlar ancak onaylanıp yayımlandığında sitede görünür. Görseller en fazla 2 MiB ve 4096 × 4096 piksel boyutunda JPEG, PNG veya WebP olarak yüklenebilir.

Kurulumun ardından mevcut veritabanında `php artisan migrate` çalıştırın ve müşteri sitesi ile Filament teması için `npm run build` çıktısını dağıtın. Veritabanı ve `storage/app/private/site-media` klasörünü birlikte yedekleyin. Ayrıntılar [devir belgesinde](HANDOVER.md) yer alır.

## Servis ve müşteri yönetimi

Aşama 04 için `php artisan migrate` çalıştırın ve güncel Vite varlıklarını dağıtın. Üretimde HTTPS, `APP_DEBUG=false`, doğru işletme bilgileri ve işletmeye özgü KVKK aydınlatma metniyle çalışın. `SITE_DEMO=true` inceleme ortamında yalnızca sentetik kayıtlar kullanın.

- Servis talepleri müşteri sitesinden veya paneldeki **Telefon Talebi Oluştur** işlemiyle alınır. Site ayarlarındaki servis anahtarı kapalıyken iki kanal da yeni kayıt oluşturamaz.
- Telefon numarası normalleştirilerek müşteriyle eşleştirilir. Müşteri kartı düzenlenebilir ve önceki talebin adresi tarihsel kayıt olarak korunur.
- Panel bildirimi, gösterge paneli ve servis listesi yaklaşık 10 saniyede bir yenilenir. Bildirimler uygulamanın veritabanındadır ve kuyruk işçisi, SMS ya da dış bildirim servisi gerektirmez.
- Ücret TL olarak girilir ve kuruş cinsinden saklanır. Tahsilat yalnızca tamamlanan işler için kaydedilir. Tahsil edilmiş kayıt ikinci kez tahsil edilemez.
- Veritabanı, depolama alanı ve yedeklere erişimi yetkili işletme hesaplarıyla sınırlayın. [Devir belgesi](HANDOVER.md) ve [test raporu](TEST_REPORT.md) ek işletim ayrıntılarını içerir.

## HTTPS önizlemesi ve ters vekil

TLS dıştaki vekil sunucuda sonlanıyorsa `APP_URL` değerini tarayıcıda açılan tam HTTPS adresine ayarlayın. Laravel, HTTPS olarak yapılandırılan bu adresi Vite varlıkları, işlem bağlantıları ve yönlendirmeler için kullanır. Ayrı bir HTTPS varlık sunucusu yoksa `ASSET_URL` boş kalmalıdır. HTTPS önizlemesinde `SESSION_SECURE_COOKIE=true` kullanın.

`npm run build` sonrasında `public/build/manifest.json` ile `public/build/assets/` dizinini birlikte dağıtın. Ortam değişkenlerini güncellediğinizde eski yapılandırma önbelleğini temizleyip uygulama sürecini yeniden başlatın.

## Finans ve kazanç takibi

`/admin/finans` günlük, haftalık, aylık ve yıllık görünüm ile özel tarih aralığını içerir. Tarih filtresi kayda alınmış gelir ve giderleri etkiler. Bekleyen tahsilat kutusu güncel açık bakiyeyi gösterir. Tutarı henüz girilmemiş tamamlanmış servisler bekleyen iş sayısına dahil edilir.

`/admin/finans-hareketleri` ekranından manuel gelir eklenebilir, gider eklenip düzenlenebilir. Servisten gelen gelir satırı, ilgili servisin **Tahsilatı Düzelt** işlemiyle yönetilir. Tahsilatı geri alıp beklemeye döndürmek, gelir satırını rapor dışında bırakır. Düzeltme nedeni ve önceki/sonraki değerler servis ayrıntısında görülebilir.

Mevcut veritabanında migration, daha önce tahsil edilmiş tamamlanan servisleri gelir tablosuna taşır. Üretim migration'ından önce veritabanını yedekleyin. Finans ekranları işletme içi takiptir. [Devir belgesi](HANDOVER.md) ve [test raporu](TEST_REPORT.md) teknik ayrıntıları içerir.

## Güvenlik, SEO ve performans (v0.6.0)

Ayrıntılı teknik rapor: [docs/GUVENLIK-SEO-PERFORMANS.md](docs/GUVENLIK-SEO-PERFORMANS.md). Yedekleme ve geri yükleme: [docs/YEDEKLEME.md](docs/YEDEKLEME.md).

- **İki aşamalı doğrulama:** Yönetici hesap menüsündeki **Hesap Güvenliği** sayfasından Google Authenticator benzeri bir uygulamayla kurulur. Kurulumda 8 tek kullanımlık kurtarma kodu verilir; kodlar veritabanında şifrelenmiş ve özetlenmiş olarak tutulur. `ADMIN_MFA_REQUIRED` üretimde varsayılan olarak `true`'dur; kurulum yapmamış yönetici panele giremez.
- **Yayın kontrolü:** `php artisan cilingirweb:yayin-kontrol` üretim ayarlarını, işletme bilgilerini, gerçek hizmet/bölge kayıtlarını ve KVKK metnini denetler.
- **KVKK kilidi:** `SITE_DEMO=false` iken Site Ayarları > İçerik'te en az 200 karakterlik aydınlatma metni girilmeden servis formu kapalıdır ve site arama motorlarına kapalı kalır.
- **SEO:** Panelde Site Ayarları > SEO sekmesinde sayfa başlıkları, açıklamalar, Search Console doğrulama kodu ve isteğe bağlı Google Analytics kimliği girilir. Analytics yalnızca ziyaretçi onay verirse yüklenir. Yapılandırılmış veri, fiziksel dükkânı olmayan mobil çilingire uygun olarak `Locksmith` türünde ve adres/puan içermeden, hizmet bölgeleri `areaServed` alanıyla üretilir.
- `.env` değişkenleri: `ADMIN_MFA_REQUIRED`, `GOOGLE_SITE_VERIFICATION`, `GOOGLE_ANALYTICS_ID` (panel değerleri önceliklidir).
