# CilingirWeb proje devri

Proje Aşama 06'dan itibaren Claude tarafından sürdürülür. Codex, Claude ve MiMo yeni çalışmaya [AGENTS.md](AGENTS.md), [ROADMAP.md](ROADMAP.md) ve [PROJECT_STATUS.md](PROJECT_STATUS.md) dosyalarından başlamalıdır. SQLite ve MySQL doğrulaması [TEST_REPORT.md](TEST_REPORT.md) dosyasındadır.

## Çalıştırma

[README.md](README.md) üzerinden kurun. Güncel dalda `php artisan migrate`, `php artisan filament:assets` ve `npm run build` çalıştırın. İlk yönetici için etkileşimli `php artisan cilingirweb:admin-olustur` komutu kullanılır. Yönetim paneli `/admin` adresindedir. Demo hizmetleri inceleme ortamına `php artisan db:seed --class=DemoServiceSeeder` ile eklenebilir.

## Veri ve yetki

- Yönetici yetkisi `User::canAccessPanel()` ve içerik politikalarından gelir. Filament Livewire güncellemelerinde panel kimlik doğrulaması uygulanır. Parola değişimi hesap menüsündedir ve mevcut parolayı gerektirir.
- Hizmetler `services`, bölgeler `service_regions`, onay bekleyen veya yayımlanan yorumlar `customer_reviews` tablosundadır. Site ayarları `site_settings` tablosundaki tek kayıtta tutulur; düzenleme yoksa mevcut ortam ve varsayılan değerler kullanılır.
- Paylaşılacak site görselleri `storage/app/private/site-media` altında saklanır. Uygulama bunları MIME doğrulamalı `/medya/` adreslerinden yayınlar. Veritabanı yedeğiyle birlikte bu klasörü de yedekleyin. Artık kullanılmayan görseller, kullanım ilişkisi teyit edildikten sonra bakım sırasında kaldırılabilir.
- Yönetici geçmişi işlem adı, işlem yapan hesap, kayıt türü/numarası ve zaman içerir. Yorum ve hizmet içeriği düz metin olarak kaçışlı gösterilir.
- `SITE_DEMO=true` demo kayıtlarını gösterir ve indekslemeyi kapatır. Gerçek bilgiler tamamlandığında demo modu kapatılabilir. SEO sekmesinden indeksleme ayrıca kapatılabilir.

## Servis ve tahsilat devri

Müşteriler `customers`, talep anındaki iletişim/adres kopyaları ve tahsilat `service_requests`, durum geçmişi `service_request_events`, panel bildirimleri `notifications` tablolarındadır. `ServiceIntake` iki giriş kanalının doğrulamasını ve müşteri eşleştirmesini, `ServiceWorkflow` izinli geçişleri ve kilitli tahsilat güncellemesini yönetir.

Web formu CSRF, oturuma bağlı bir defalık kayıt anahtarı, iki dakikalık içerik tekrarı denetimi, gizli spam alanı ve IP başına dakika sınırı uygular. GPS koordinatları çift olarak ve aralık denetimiyle kaydedilir. Talep ve müşteri ayrıntılarının tek erişim alanı yetkili paneldir. Genel SQL hata kayıtları sorgu parametresi içermez.

Tahsilat tamamlanan işte kaydedilir. Tutar kuruş cinsindendir, yöntem nakit/kart/havale, tahsilat zamanı `paid_at` alanındadır. Aşama 05'te tahsil edilmiş servis, gerekçeli düzeltme işlemiyle değiştirilebilir. Düzeltme geçmişi servis ayrıntısındadır.

## Finans devri

- `finance_entries` otomatik gelir ve manuel hareketlerin ortak tablosudur. `service_request_id` eşsizdir. Servis geliri ve tahsilat aynı transaction içinde güncellenir. Migration önceki tamamlanmış ve tahsil edilmiş servisleri bu tabloya taşır.
- `payment_corrections` düzeltmenin yapan hesabını, tarihini, gerekçesini ve önceki/sonraki tutar, yöntem ve tahsilat zamanını tutar. Aynı kaydı açık tutan iki ekran arasında eski düzeltme sürümü reddedilir.
- Tahsilat geri alınırsa finans satırı rapor dışında kalır. Servis yeniden tahsil edilirse aynı hareket satırı yeni tahsilatla güncellenir. Tutarla birlikte ödeme yöntemini düzeltmek, ilk tahsilat tarihini korur.
- Para birimi TL, kalıcı hesap birimi kuruştur. PHP hesaplamaları tam sayıda kalır. Gün, hafta, ay ve yıl sınırları uygulamanın `Europe/Istanbul` saat dilimini kullanır.
- SQLite `IMMEDIATE` işlemleriyle yazmaları sıraya alır. MySQL servis kaydını satır düzeyinde kilitler. İki ayrı süreçle mükerrer tahsilat kontrolü [TEST_REPORT.md](TEST_REPORT.md) dosyasında belgelenir.

## Aşama 06 devri: güvenlik, SEO, performans (v0.6.0)

- **2FA:** `App\Models\User` Filament `HasAppAuthentication` ve `HasAppAuthenticationRecovery` sözleşmelerini uygular. `users.app_authentication_secret` ve `app_authentication_recovery_codes` şifreli (`encrypted`) ve `$hidden`. Panel ayarı `AdminPanelProvider::multiFactorAuthentication()`; zorunluluk `config('site.admin_mfa_required')` (`ADMIN_MFA_REQUIRED`, üretimde varsayılan açık). Zorunluluk rota kaydında okunduğu için değişiklikten sonra `php artisan config:cache` yenilenmelidir. Yönetici telefonunu kaybederse kurtarma koduyla girer; kod da yoksa SSH'tan `php artisan tinker` ile ilgili kullanıcının iki alanı `null` yapılır ve yeni kurulum istenir.
- **Başlıklar:** `App\Http\Middleware\SecurityHeaders` tüm web yanıtlarına eklenir (`bootstrap/app.php`). Tam `script-src` CSP yok; Livewire/Filament satır içi betikleri bozulur.
- **Yayın kilidi:** `App\Support\LaunchReadiness` → `canCollectPersonalData()` (form/POST), `isIndexable()` (robots, sitemap, meta robots), `checks()` (`cilingirweb:yayin-kontrol`). KVKK metni en az 200 karakter olmalıdır.
- **Yapılandırılmış veri:** `App\Support\StructuredData`. Mobil işletme olduğundan adres ve koordinat bilerek yok; puan/yorum üretilmez. Yeni alan eklerken yalnızca panelde girilen gerçek veriyi kullanın.
- **Google:** `google_site_verification` ve `google_analytics_id` site ayarlarında (öncelikli) veya `.env`'de. Analytics `resources/js/app.js` içindeki onay bandından sonra yüklenir.
- **İletişim düğmeleri:** `components/site/actions.blade.php`; numara yoksa `aria-disabled` pasif düğme.
- **Hata sayfaları:** `resources/views/errors/*.blade.php`, veritabanına bağlı değildir (500/503'te de çalışır).
- **Performans:** mobil menü ilk boyamada `html.js` sınıfıyla kapalı gelir; `door-800.webp` mobil varyant; liste dizinleri `2026_12_10_000000` migration'ında.
- **Yedek:** `scripts/yedekle.sh`, `scripts/geri-yukle.sh`, rehber `docs/YEDEKLEME.md`.
- **Test notu:** `FinanceConcurrencyTest` SQLite + PHP < 8.4'te atlanır; MySQL'de her zaman çalıştırın.

## Aşama 07 devri: üretim paketi ve teslim (v1.0.0 sürüm adayı)

- **Kurulum komutu:** `App\Console\Commands\Install` (`cilingirweb:kurulum`). Sıra: `HostRequirements` denetimi → `APP_KEY` yoksa `key:generate` → `migrate --force` → `SITE_DEMO=false` ise `is_demo` hizmet/bölgeleri siler → hiç yönetici yoksa `--eposta` ile rastgele 24 karakterli parolalı yönetici ve `storage/app/private/ilk-yonetici-bilgisi.txt` (0600) → üretimde `optimize` → `cilingirweb:yayin-kontrol`. Parola konsola yazılmaz (cron e-postasına sızmasın diye). Tekrar çalıştırılması güvenlidir.
- **Gereksinimler:** `App\Support\HostRequirements` (PHP 8.3+, `composer check-platform-reqs --no-dev` eklentileri + `pdo_mysql`, `curl`, `xml`; yazılabilir dizinler; `public/build` ve Filament dosyaları). Yeni Composer bağımlılığı eklerken bu listeyi güncelleyin.
- **Paket:** `scripts/paket-olustur.sh SÜRÜM` commit'lenmiş dosyalardan (`git archive`) üretir; `--no-dev` Composer, `npm run build`, `filament:assets`, vendor içindeki `.git`/test/fixture dizinlerini temizler, `scripts/paket-denetle.sh` ile tarar. `dist/` Git dışıdır. Paket ~35 MB, açılmış ~150 MB.
- **Belge kökü değiştirilemeyen hosting:** `kurulum/public_html-index.php` (`$app->usePublicPath(__DIR__)`), uygulama `~/cilingirweb` adında olmalı.
- **Çeviri düzeltmesi:** `lang/vendor/filament-panels/tr/auth/multi-factor/recovery-codes-modal-content.php` (Filament güncellemesinde kontrol edin).
- **Etiketler:** Claude oturumu GitHub'a etiket gönderemiyor (proxy 403). Etiketleri depo sahibi Releases sayfasından oluşturur.
- **Durum:** Aşama 07 onaylandı, PR #6 `337deb0` ile birleştirildi. Paket `CilingirWeb-v1.0.0-rc1.zip`, SHA-256 `001cadff3d227d9df78f36a46a449f814b547b5535dfd077646bf494c1ee19bb`.
- **Eksik etiket:** `v0.6.0` (`7c99c8d`) depo sahibi tarafından oluşturulmalı.
- **Kalan (Aşama 08, onay bekliyor):** gerçek hosting kurulumu ve canlı testler; ardından aynı commit'ten `scripts/paket-olustur.sh v1.0.0` ile final paket ve `v1.0.0` etiketi. Yeni özellik geliştirilmeyecek.
