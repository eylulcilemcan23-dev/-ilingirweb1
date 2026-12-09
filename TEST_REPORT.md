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
