# Değişiklik günlüğü

## v1.0.0-rc1 · Onaylandı (sürüm adayı; final etiketi gerçek hosting testinden sonra)

- `php artisan cilingirweb:kurulum`: hosting gereksinim denetimi, `APP_KEY` üretimi, migration, demo kayıtlarının silinmesi, ilk yöneticinin rastgele geçici parolayla (yalnızca 600 izinli özel dosyada) oluşturulması, önbellekler ve yayın kontrolü. Tekrar çalıştırılması güvenlidir; SSH'sız hostingde cPanel Cron ile çalışır.
- Yayın kontrolüne eklenenler: tüm yöneticilerde 2FA, demo kayıt yokluğu, ilk yönetici parola dosyasının silinmesi.
- `scripts/paket-olustur.sh` ve `scripts/paket-denetle.sh`: cPanel kurulum ZIP'i ve gizli bilgi taraması.
- `.env.uretim.example` ve belge kökü değiştirilemeyen hostingler için `kurulum/public_html-index.php`.
- Hosting kurulum rehberi, müşteri kullanım kılavuzu, yayın öncesi kontrol listesi.
- Düzeltmeler: kurtarma kodları penceresindeki çevrilmemiş “or” → “veya”; ilk 2FA kurulumunda gereksiz “Kurtarma kodları yenilendi” kaydı.

## v0.6.0 · Onaylandı

- Yöneticiler için uygulama tabanlı iki aşamalı doğrulama ve 8 kurtarma kodu. Üretimde varsayılan olarak zorunlu (`ADMIN_MFA_REQUIRED`). Profil sayfası **Hesap Güvenliği** oldu.
- Güvenlik başlıkları (nosniff, çerçeve engeli, Referrer/Permissions-Policy, temel CSP, HTTPS'te HSTS); panel ve makbuz sayfalarında önbellek ve indeksleme engeli.
- Üretimde `APP_DEBUG` zorla kapatılır. Demo seeder üretimde çalışmaz. `php artisan cilingirweb:yayin-kontrol` komutu.
- Demo kapalıyken nihai KVKK metni girilmeden servis formu kapalı ve site indekslenmez.
- Telefon/WhatsApp numarası yoksa iletişim düğmeleri pasif.
- Locksmith + Service yapılandırılmış verisi (adres/puan/yorum olmadan, hizmet bölgeleriyle), og:site_name, twitter kartı, sitemap `lastmod`, Search Console doğrulama ve onaya bağlı Google Analytics alanları. Robots.txt servis talebi yollarını engeller.
- Hizmet ve bölge sayfalarında bölge/iç bağlantı içerikleri.
- Mobil ana görsel varyantı (`srcset`), görsellerde lazy loading, mobil menü kaynaklı düzen kaymasının giderilmesi, liste sorguları için veritabanı dizinleri.
- Türkçe 403/404/405/419/429/500/503 sayfaları.
- `scripts/yedekle.sh` ve `scripts/geri-yukle.sh`; cPanel cron rehberi.
- Düzeltme: Site ayarlarında SSS anahtarı yokken ana sayfanın hata vermesi.

## v0.5.0 · Onaylandı

- Tamamlanan ve tahsil edilen servisten otomatik, tekil gelir kaydı. Önceki tahsilatlar migration ile taşınır.
- Manuel gelir, gider ekleme/düzenleme ve kategoriler.
- Dönem ve özel tarih filtreleri, gelir-gider grafikleri, ödeme yöntemi dağılımı ve güncel bekleyen tahsilatlar.
- Kuruş bazlı hesaplar, işlemsel tahsilat ve önceki/sonraki değerleri tutan düzeltme geçmişi.

## v0.4.1

- TLS sonlandıran ters vekil arkasında Vite CSS/JavaScript, form ve yönlendirme adresleri için yapılandırılan HTTPS kökeni kullanılır.

## v0.4.0 · İnceleme

- Doğrulanan servis talebi formu, isteğe bağlı GPS ve oturuma bağlı teslim makbuzu.
- Eşsiz telefonla müşteri eşleştirme, müşteri geçmişi ve telefonla açılan servis kayıtları.
- Yönetici servis durumları, iptal nedeni, notlar, harita ve telefon kısayolları.
- Veritabanı bildirimleri, otomatik panel yenilemesi, günlük istek ve tahsilat göstergeleri.
- Tamamlanan işlerde kuruş bazlı ödeme bilgisi ve mükerrer tahsilat koruması.

## v0.3.0

- Türkçe, açık ve koyu temalı Filament kontrol paneli. Gerçek veri tabanı sayaçları, servis durumu, hızlı işlemler ve yönetici geçmişi.
- Hizmet, bölge ve yorum yönetimi. Hizmet görselleri, isteğe bağlı fiyat, yayın durumu, sıralama ve SEO.
- Marka, iletişim, çalışma saatleri, ana sayfa, SSS, hakkımızda, alt bilgi ve KVKK içeriği düzenleme.
- Sayfa ve hizmet meta verileri, paylaşım görselleri, dinamik sitemap ve robots.txt.
- Tür, boyut ve dosya yolu denetimli görsel yükleme. Mevcut parola doğrulamalı yönetici parola değişimi ve değer içermeyen işlem kaydı.
- Müşteri sitesinde kayıt temelli içerik, yayınlanmış yorum yokken gizli yorum bölümü ve demo verilerinin kayıt olarak yönetimi.

## v0.2.1

- Profesyonel Blade ve Tailwind müşteri sitesi. Mobil iletişim çubuğu, hizmet görselleri ve gönderimi kapalı servis formu.

## v0.1.0

- Laravel, MySQL, Filament yönetici girişi, Türkçe ve cPanel kurulum altyapısı.
