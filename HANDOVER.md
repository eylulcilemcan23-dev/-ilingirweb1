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

Bir sonraki aşamaya kullanıcı onayıyla geçin. Servis talebi Aşama 04 kapsamındadır.
