# CilingirWeb proje devri

Codex, Claude ve MiMo yeni çalışmaya [AGENTS.md](AGENTS.md), [ROADMAP.md](ROADMAP.md) ve [PROJECT_STATUS.md](PROJECT_STATUS.md) dosyalarından başlamalıdır. SQLite ve MySQL doğrulaması [TEST_REPORT.md](TEST_REPORT.md) dosyasındadır.

## Çalıştırma

[README.md](README.md) üzerinden kurun. Aşama 03 dalında `php artisan migrate`, `php artisan filament:assets` ve `npm run build` çalıştırın. İlk yönetici için etkileşimli `php artisan cilingirweb:admin-olustur` komutu kullanılır. Yönetim paneli `/admin` adresindedir. Demo hizmetleri inceleme ortamına `php artisan db:seed --class=DemoServiceSeeder` ile eklenebilir.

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

Aşama 06, kullanıcı onayından sonra başlayabilir.
