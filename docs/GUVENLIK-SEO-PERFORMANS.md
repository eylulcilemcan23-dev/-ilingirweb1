# v0.6.0 Güvenlik, SEO ve performans raporu

Temel commit `bc0860e`, dal `feature/v0.6.0-guvenlik-seo`. Tarih 09.12.2026. Hazırlayan: Claude (Codex devri sonrası).

## Güvenlik

| Konu | Durum | Uygulama |
| --- | --- | --- |
| Yönetici erişimi | ✅ | `User::canAccessPanel()` + Filament kalıcı kimlik doğrulama (önceki aşamalardan). Normal kullanıcı panelde 403 alır (test). |
| İki aşamalı doğrulama | ✅ Yeni | Filament 5 `AppAuthentication` (TOTP). 8 kurtarma kodu; kodlar `Hash` ile özetlenir, sır ve kodlar `encrypted` cast ile şifreli saklanır, `$hidden` ile serileştirilmez. Kurulum ve kapatma mevcut parola ister. `ADMIN_MFA_REQUIRED` (üretimde varsayılan açık) kurulumu zorunlu kılar. Açma/kapatma işlem geçmişine yazılır (sır değeri yazılmaz). |
| Brute force | ✅ | Giriş: Filament 5 deneme/dakika sınırı (test: 6 hatalı denemeden sonra doğru parola da reddedilir). 2FA kodu: Filament deneme sınırı. Servis formu: IP başına 5/dk, honeypot, tek kullanımlık form anahtarı, 2 dk tekrar denetimi. |
| CSRF | ✅ | Laravel/Filament CSRF; geçersiz token 419 ve Türkçe hata sayfası. |
| XSS | ✅ | Blade kaçışı; JSON-LD `JSON_HEX_TAG/AMP/QUOT/APOS` ile kodlanır (test: `<script>` başlıklı hizmet kaçışlı). Google kodları sıkı regex ile doğrulanmadan basılmaz. |
| SQL injection | ✅ | Tüm sorgular Eloquent/parametreli; ham SQL yok. Kötü niyetli slug 404 döner (test). |
| Dosya yükleme | ✅ | Önceki aşamadan: tür/boyut/piksel/MIME denetimi, rastgele UUID adı, özel disk, yol değişikliği engeli. `/medya` dizin geçişi 404 (test). |
| Güvenlik başlıkları | ✅ Yeni | `X-Content-Type-Options`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy`, `Permissions-Policy` (yalnız kendi konum izni), `COOP`, `CSP frame-ancestors/base-uri/form-action/object-src`, HTTPS'te `HSTS`. `/admin` ve makbuz: `no-store` + `X-Robots-Tag: noindex`. Tam `script-src` CSP, Filament/Livewire satır içi betikleri nedeniyle uygulanmadı. |
| Oturum/çerez | ✅ | `SESSION_ENCRYPT=true`, `SameSite=lax`, HTTPOnly; üretimde `SESSION_SECURE_COOKIE=true` yayın kontrolünde zorunlu. |
| APP_DEBUG | ✅ Yeni | Üretimde `APP_DEBUG=true` girilse bile çalışma anında kapatılır; yayın kontrolü ayrıca uyarır. |
| Kişisel veri | ✅ | Demo kapalıyken nihai KVKK metni (≥200 karakter) yoksa form kapalı ve POST 503. Hata günlüklerine SQL parametresi yazılmaz (önceden). Analytics onaysız yüklenmez, IP anonimleştirilir. |
| Bağımlılık denetimi | ✅ | `composer audit`: açık yok. `npm audit`: 0 açık. |

## SEO

| Konu | Durum |
| --- | --- |
| Dinamik başlık/açıklama | Panel SEO sekmesi + hizmet SEO alanları; açıklama 160 karaktere kısaltılır. Bölge sayfası açıklaması gerçek ilçelerden üretilir. |
| Canonical | Sorgu parametresiz `url()->current()` (test: `?utm_source` atılır). |
| Sitemap | Hizmetler `lastmod` ile; yalnızca indekslenebilir modda dolu. |
| Robots.txt | `/admin`, `/servis-talebi` engelli; demo/KVKK eksikken `Disallow: /`. |
| Open Graph / Twitter | `og:site_name`, `og:image`, `twitter:card` eklendi. |
| Yapılandırılmış veri | `Locksmith` (LocalBusiness alt türü), `areaServed` = aktif bölgeler, telefon/e-posta/logo/sosyal yalnız girilmişse. **Adres, koordinat, puan, yorum üretilmez.** Hizmet sayfalarında `Service` + `provider`. Demo modda hiç basılmaz. |
| Hizmet/bölge sayfaları | Hizmet sayfasında bölge listesi ve diğer hizmetlere iç bağlantı; bölgeler sayfasında “fiziksel dükkân yok, adrese gelinir” açıklaması ve hizmet bağlantıları. |
| Search Console | Panelde doğrulama kodu alanı (meta etiketi). |
| Google Analytics | İsteğe bağlı GA4 kimliği; çerez onayı bandı, onaysız yükleme yok, demo modda kapalı. |
| Demo indeks engeli | `noindex, nofollow`, boş sitemap, `Disallow: /`. |

## Performans

| Konu | Sonuç |
| --- | --- |
| Görseller | Tümü WebP. Ana görsel için 800 px (41 KB) mobil varyant + `srcset/sizes` eklendi (1200 px 115 KB). Kart ve hizmet görsellerinde `loading="lazy"`, `decoding="async"`, sabit boyut. |
| Düzen kayması | Mobil menünün JS yüklenene kadar açık kalması CLS 0.29'a yol açıyordu; `html.js` sınıfıyla ilk boyamada kapalı geliyor → CLS 0. |
| CSS/JS | Vite üretim derlemesi: site CSS 32.8 KB (gzip 6.6), JS 3 KB (gzip 1.3). |
| Veritabanı | `services(is_published, position)`, `service_regions(is_active, position)`, `customer_reviews(is_published, created_at)`, `admin_activities(created_at)` dizinleri. |
| HTTPS/Vite | `APP_URL` HTTPS ise `URL::forceHttps` (v0.4.1) + HSTS; manifest ve varlıklar derlemede doğrulandı. |

### Lighthouse (mobil, Lighthouse 12, yerel sunucu)

| Sayfa | Mod | Performans | Erişilebilirlik | En iyi uygulama | SEO | LCP | CLS |
| --- | --- | --- | --- | --- | --- | --- | --- |
| `/` | Canlı | 99 | 100 | 100 | 100 | 1,8 sn | 0 |
| `/hizmetler/ev-kapisi-acma` | Canlı | 100 | 100 | 100 | 100 | 1,1 sn | 0 |
| `/hizmet-bolgeleri` | Canlı | 100 | 100 | 100 | 100 | 1,2 sn | 0 |
| `/` | Demo | 99 | 100 | 100 | 69* | 1,9 sn | 0 |
| `/iletisim` | Demo | 100 | 100 | 100 | 66* | 1,1 sn | 0 |

\* Demo modda SEO puanı bilinçli `noindex` nedeniyle düşüktür. “Canlı” ölçüm sentetik işletme bilgileri ve `SITE_DEMO=false` ile yapıldı. Gerçek sunucuda ağ gecikmesine göre değerler değişebilir.

## Bilinen sınırlar

- SQLite eşzamanlılık testi PHP 8.3'te atlanır (Laravel `IMMEDIATE` işlem kipini yalnızca PHP 8.4+'ta uygular). Üretim MySQL'dir; test MySQL 8.4'te her çalıştırmada geçti.
- Canlı demo bağlantısı yok: bu ortamdan herkese açık adres yayınlanamıyor, gerçek hosting kurulumu kapsam dışı.
- cPanel ortamında `mysqldump` sürümü ve izinleri sağlayıcıya göre farklılık gösterebilir; ilk cron çalışması kontrol edilmelidir.
