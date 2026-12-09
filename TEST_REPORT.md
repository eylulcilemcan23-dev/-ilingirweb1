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
