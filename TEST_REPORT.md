# Aşama 03 test raporu

Temel commit `d003b1d`. Geliştirme dalı `feature/v0.3.0-admin-paneli`.

| Kontrol | Sonuç |
| --- | --- |
| PHP 8.4.28 ve SQLite | 14 test, 255 doğrulama geçti |
| PHP 8.4.28 ve MySQL 8.4.10 | 14 test, 255 doğrulama geçti |
| Filament CRUD ve ön yüz | Hizmet/bölge ekleme, düzenleme ve silme, yorum onayı ve yayından kaldırma, site ayarları, SEO ve sitemap geçti |
| Yetki ve hesap | Yönetici girişi, çıkış, deneme sınırı, misafir yönlendirmesi, yetkisiz hesap engeli ve mevcut parola doğrulaması geçti |
| Dosya güvenliği | WebP kabulü, PNG gibi adlandırılan SVG ve 2 MiB üzeri yükleme reddi, kayıt dosya yolu denetimi, hatalı MIME reddi ve güvenli yanıt başlığı geçti |
| Chromium | 1440 × 1000 masaüstü ve 390 × 844 mobil. Giriş, mobil menü, modal, SEO sekmesi, koyu tema ve müşteri sayfası gezinmesi geçti |
| Derleme ve statik kontroller | Pint, Composer doğrulaması, Vite üretim derlemesi, Laravel rota ve Blade önbelleği geçti |

## Tekrar çalıştırma

```bash
php artisan test
DB_CONNECTION=mysql DB_DATABASE=cilingirweb_test php artisan test
vendor/bin/pint --test
composer validate --strict
npm run build
```

MySQL komutunu ayrı ve harcanabilir bir test veritabanına yönlendirin. Tarayıcı kontrolü için test veritabanı ve geçici yöneticiyle `/admin` sayfasını açın.

cPanel üretim hesabında dağıtım yapılmadı. Cloud demosu izole SQLite ve geçici yönetici hesabıyla çalışır.

# Aşama 04 test raporu

Temel commit `a75d08b`, geliştirme dalı `feature/v0.4.0-servis-yonetimi`.

| Kontrol | Sonuç |
| --- | --- |
| Aşama 03 son doğrulama | PR #2 birleştirilmeden önce SQLite ve MySQL'de ayrı ayrı 14 test, 255 doğrulama; Pint ve üretim derlemesi geçti |
| Aşama 04 SQLite | 19 test, 366 doğrulama geçti |
| Aşama 04 MySQL 8.4.10 | 19 test, 366 doğrulama geçti |
| Talep ve müşteri | Form, makbuz, GPS doğrulaması, tekrar koruması, manuel açılış, telefon eşleştirme ve tarihsel adres geçti |
| Durum ve tahsilat | İzinli geçişler, iptal nedeni, geçmiş, tamamlanmış işe ücret ve ikinci tahsilat engeli geçti |
| Yetki | Misafir yönlendirmesi, müşteri ve servis detaylarına yetkisiz erişim engeli, honeypot, rate limit ve pasif servis denetimi geçti |
| Derleme | Pint ve üretim Vite derlemesi geçti |
| Chromium masaüstü ve mobil | 1440 × 1000 ve 390 × 844. Form gönderimi, masaüstünde isteğe bağlı GPS, kişisel veri içermeyen makbuz, panelin otomatik yenilenmesi, servis kabulü ve müşteri geçmişi geçti. CSRF anahtarı olmayan POST 419 ile reddedildi. |

Önizleme izole bir SQLite veritabanı ve sentetik kayıtlarla çalıştırıldı. Üretim cPanel hesabına dağıtım yapılmadı.

## v0.4.1 HTTPS düzeltmesi

- Vite manifestindeki CSS ve JavaScript dosyaları mevcuttu. Canlı uygulama portu bunları doğru MIME türleriyle HTTP 200 olarak döndürüyordu. Ters vekilin arkasında oluşan HTML, varlıklar ve form için HTTP adresleri yazıyordu.
- Canlı uygulama HTTPS `APP_URL` ile yeniden başlatıldı. Ana sayfa, hizmet listesi, hizmet detayı ve iletişim yanıtlarında CSS/JavaScript adresleri HTTPS olarak doğrulandı.
- İzole HTTPS ters vekilinde Chromium ile 1440 × 1000 masaüstü ve 390 × 844 mobil görünüm test edildi. CSS ve JavaScript 200, form POST 303 ve HTTPS onay sayfası başarılı. Karma içerik hatası gözlenmedi.
- Cloud Browser, canlı önizlemenin OpenAI oturum açma yönlendirmesinde otomatik güvenlik incelemesiyle engellendi. Oturum gerektiren gerçek adres üzerindeki tarayıcı kontrolü bu nedenle tamamlanamadı. Ekran görüntüleri yerel HTTPS testinden alındı.
- SQLite ve MySQL 8.4.10 üzerinde ayrı ayrı 19 test ve 366 doğrulama, Pint ve üretim derlemesi geçti. CSS/JavaScript kaynakları ve Blade tasarımı değişmedi.

# Aşama 05 test raporu

Temel commit `d0d0a2c`, geliştirme dalı `feature/v0.5.0-finans-yonetimi`.

| Kontrol | Sonuç |
| --- | --- |
| PR #3 son teknik doğrulama | SQLite ve MySQL'de 19 test, 366 doğrulama. Vite manifest dosyaları, HTTPS varlık ve form adresleri, üretim derlemesi ve Pint geçti. |
| v0.5.0 SQLite | 23 test, 444 doğrulama geçti. |
| v0.5.0 MySQL 8.4.10 | 23 test, 444 doğrulama geçti. |
| Eşzamanlı tahsilat | İki ayrı PHP süreci aynı tamamlanmış servisi aynı anda tahsil etmeyi denedi. Her iki veritabanında bir kayıt oluştu, diğer deneme mükerrer olarak reddedildi. |
| Finans kuralları | Manuel tekrar gönderim, gider düzenleme, gelir/gider/net hesapları, geçersiz tutar, yetki, bekleyen ve iptal servisler, tahsilat düzeltmesi, geri alma ve yeniden tahsilat doğrulandı. |
| Geçmiş veri | v0.4.1 demo veritabanındaki mevcut tamamlanmış tahsilat migration sonrası bir gelir kaydına taşındı. |
| Chromium | 1440 × 1000 ve 390 × 844. Dönemler, özel tarih aralığı, hareket listesi, gelir/gider açma ve gider düzenleme formu geçti. |
| Statik kontroller | Pint, Vite üretim derlemesi, Laravel rota ve Blade önbelleği geçti. |

Demo sentetik gelir-gider kayıtları ile izole SQLite üzerinde çalışır. Üretim cPanel hesabına dağıtım yapılmadı.

# Aşama 06 test raporu

Temel commit `bc0860e`, geliştirme dalı `feature/v0.6.0-guvenlik-seo`. Test ortamı: PHP 8.3.6 (CLI), Composer 2, Node.js 22, MySQL 8.4.13 (Docker), Chromium 1243 (Playwright), Lighthouse 12.

| Kontrol | Sonuç |
| --- | --- |
| Devir doğrulaması (`bc0860e`, değişiklik öncesi) | SQLite'ta 24 test, 454 doğrulama geçti. Pint, Composer doğrulaması ve Vite derlemesi geçti. |
| v0.6.0 SQLite (PHP 8.3) | 34 test geçti, 1 test atlandı, 552 doğrulama. Atlanan: `FinanceConcurrencyTest` (aşağıdaki not). |
| v0.6.0 MySQL 8.4.13 | 35 test, 559 doğrulama geçti. Eşzamanlı tahsilat testi ayrıca 3 kez art arda geçti. |
| Yeni güvenlik/SEO testleri (11) | Güvenlik başlıkları, HSTS, panel `no-store`; 2FA kodsuz/yanlış kodla giriş reddi ve doğru kodla giriş; sır ve kurtarma kodlarının şifreli saklanması; zorunlu 2FA yönlendirmesi; giriş deneme sınırı; demo indeks engeli; Locksmith/Service JSON-LD (adres/puan yok); geçersiz Google değerlerinin basılmaması; KVKK metni yokken formun kapalı olması ve yayın kontrolü hatası; pasif iletişim düğmeleri; Türkçe 404; üretimde demo seeder engeli; XSS kaçışı, kötü niyetli slug ve medya yol geçişi. |
| Servis ve finans regresyonu | Önceki 24 testin tamamı (servis talebi, tahsilat, düzeltme, finans dönemleri, yetki) her iki veritabanında geçti. |
| Statik kontroller | `vendor/bin/pint --test`, `composer validate --strict`, `route:cache`, `view:cache`, `config:cache` geçti. |
| Güvenlik denetimi | `composer audit`: açık yok. `npm audit`: 0 açık. |
| Üretim derlemesi | `npm run build` geçti. Site CSS 32,8 KB (gzip 6,6 KB), JS 3,0 KB (gzip 1,3 KB). |
| Chromium | Masaüstü 1440 × 1000 ve iPhone 13: ana sayfa, iletişim, bölgeler, hizmet detayı, 404, panel finans, site ayarları SEO sekmesi, Hesap Güvenliği ve 2FA QR kurulum penceresi. Mobil menü aç/kapat ve Escape çalıştı. Konsolda yalnız 404 sayfasının beklenen 404 kaydı vardı. |
| Lighthouse (mobil) | Canlı modda ana sayfa 99/100/100/100, hizmet ve bölge sayfaları 100/100/100/100; CLS 0. Ayrıntı: `docs/GUVENLIK-SEO-PERFORMANS.md`. |
| Yedekleme | `yedekle.sh` → `geri-yukle.sh` MySQL 8.4 üzerinde uçtan uca denendi; bütünlük, görsel geri yükleme, eski görsellerin korunması, web kökü ve 600 dışı izin reddi doğrulandı. |

Not: Laravel 12, SQLite için `IMMEDIATE` işlem kipini yalnızca PHP 8.4+'ta uygular. PHP 8.3'te SQLite eşzamanlılık testi kararsız olduğundan (değişiklik öncesi kodda da 6 denemede 2 hata) bu kombinasyonda atlanır. Üretim veritabanı MySQL'dir ve test MySQL'de satır kilidiyle her çalıştırmada geçmektedir. PHP 8.4 Docker imajına eklenti kurulumu bu ortamın ağ kısıtı nedeniyle yapılamadı.

Gerçek hosting dağıtımı yapılmadı. Ekran görüntüleri `docs/ekran-goruntuleri/` altındadır ve yalnızca sentetik veriler içerir.

# Aşama 07 test raporu (v1.0.0 sürüm adayı)

Temel commit `7c99c8d` (PR #5 birleştirmesi), geliştirme dalı `feature/v1.0.0-production-ready`. Ortam: PHP 8.3.6, MySQL 8.4.13 (Docker), Node.js 22, Chromium 1243.

| Kontrol | Sonuç |
| --- | --- |
| Regresyon SQLite (PHP 8.3) | 38 test geçti, 1 bilinçli atlama (SQLite eşzamanlılık, PHP < 8.4), 584 doğrulama. |
| Regresyon MySQL 8.4.13 | 39 test, 591 doğrulama geçti (servis, tahsilat, eşzamanlı tahsilat, finans, güvenlik, SEO, kurulum). |
| Yeni kurulum testleri (4) | Yönetici e-postası olmadan kurulumun reddi; tek yönetici, 24 karakterli parola yalnız 0600 dosyada ve konsolda yok; demo bölgelerinin silinmesi; tekrar çalıştırmada ikinci yönetici oluşmaması; eksik PHP eklentisinde hiçbir değişiklik yapılmaması; gereksinim listesi; yayın kontrolünde 2FA maddesi; işlem geçmişi kayıtları; “veya” çevirisi. |
| Kurulum paketi | `scripts/paket-olustur.sh` → ~35 MB ZIP. `public/build` (CSS/JS manifest), `public/css|js|fonts/filament`, `vendor` (geliştirme bağımlılıkları hariç), `.env.uretim.example`, `kurulum/public_html-index.php` mevcut. |
| Gizli bilgi denetimi | `scripts/paket-denetle.sh` geçti: `.env`, veritabanı, log, anahtar/sertifika, kimlik dosyası yok; vendor içindeki üçüncü taraf test anahtarları ve 113 `.git` dizini temizlendi (denetim bunları ilk denemede yakaladı). |
| Temiz kurulum (ZIP → boş MySQL 8.4) | `.env.uretim.example` → `.env`, `cilingirweb:kurulum --eposta=…`: gereksinimler [TAMAM], `APP_KEY` üretildi, 6 demo bölge silindi, 1 yönetici, parola dosyası 0600. İkinci çalıştırma yönetici oluşturmadı. |
| Üretim modu tarayıcı testi | `/`, `/hizmetler`, `/iletisim`, `/up`, `/robots.txt`, `/admin/login` 200; `/olmayan` Türkçe 404; CSS/JS 200. Geçici parolayla giriş → zorunlu 2FA kurulum sayfası; 2FA kurulmadan `/admin/finans` açılmadı; QR sırrı + TOTP kodu + parola → 8 kurtarma kodu → etkinleştirme → Kontrol Paneli 200. Sır veritabanında şifreli. |
| Belge kökü Yöntem B (`public_html`) | `kurulum/public_html-index.php` ile site, panel, Vite ve Filament varlıkları 200. |
| Statik ve güvenlik | Pint, `composer validate --strict`, `composer audit` (açık yok), `npm audit` (0 açık), betik söz dizimi. |

Gerçek cPanel hosting üzerinde kurulum yapılmadı (kapsam dışı). PHP yolu, `mysqldump` sürümü, AutoSSL ve cron davranışı gerçek hostingde Aşama 08'de doğrulanacaktır. v1.0.0 final etiketi bu testlerden sonra oluşturulacaktır.
