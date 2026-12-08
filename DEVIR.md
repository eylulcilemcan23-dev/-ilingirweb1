# CilingirWeb v0.2.1 proje devri

Güncel v0.3.0 devir bilgileri için [HANDOVER.md](HANDOVER.md) dosyasına bakın.
Aşama 01 Laravel ve Filament altyapısını, Aşama 02 Blade ve Tailwind müşteri sitesini kapsar. Yönetici girişi `/admin/login`, uygulama sağlık kontrolü `/up`, müşteri sitesi `/` adresindedir.

## Kurulum ve inceleme

Yerel kurulum, MySQL, cPanel, üretim derlemesi ve ortam değişkenleri [README.md](README.md) içinde belgelenir. Kod değişikliklerinde [AGENTS.md](AGENTS.md) kuralları geçerlidir. Aşama 02 incelemesi [PR #1](https://github.com/eylulcilemcan23-dev/-ilingirweb1/pull/1) üzerinden izlenebilir.

Müşteri sitesini örnek içerikle incelemek için migration sonrasında `php artisan db:seed --class=DemoServiceSeeder` ve `npm run build` çalıştırın. Demo verileri mevcut hizmetleri değiştirmez. Üretim yayını öncesinde gerçek işletme adı, iletişim kanalları, servis bölgeleri ve KVKK aydınlatma metni işletme tarafından sağlanmalıdır. Onaylanmış müşteri yorumları gelene kadar yorum bölümü yayınlanmaz.

## Son doğrulama

- SQLite ve MySQL 8.4 üzerinde 7 test ve 97 doğrulama.
- Chromium ile 320–1440 piksel aralığında beş görünüm. Mobil iletişim düğmelerinde dokunma alanı ve görünür klavye odağı, hizmet kartlarında yükseklik ve metin, ana sayfadan servis talebine klavyeyle erişim kontrol edildi.
- Üretim derlemesi ve Pint denetimi tamamlandı.

## Aşama 03 için başlangıç noktası

Hizmetler `App\Models\Service` Eloquent modeli ve `services` tablosu üzerinden sunulur. Filament hizmet yönetimi, onaydan sonra bu kayıtlara bağlanabilir. Yayın durumu ile demo durumu ayrı alanlardır. Yönetici yetki sınırı `User::canAccessPanel()` içinde uygulanır. Marka ve iletişim bilgileri `config/site.php` ile ortam değişkenlerinden okunur.

Servis talebi formu ön yüz önizlemesidir. Sunucuya gönderim, kayıt ve bildirim akışları Aşama 04 kapsamındadır.
