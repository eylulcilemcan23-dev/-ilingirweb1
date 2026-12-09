# Proje durumu

- Depo `eylulcilemcan23-dev/-ilingirweb1`. Açık PR'lar dışında tüm aşamalar `main` dalındadır.
- Aşama 05 (finans) [PR #4](https://github.com/eylulcilemcan23-dev/-ilingirweb1/pull/4) ile `bc0860e` commit'inde birleştirildi ve kullanıcı tarafından onaylandı. `v0.5.0` etiketi `bc0860e`'yi gösterir; Türkçe tarih biçimi (`7c6c0ee`) ve haftalık dönem testi (`8dc2ad9`) bu sürüme dahildir.
- Aşama 06, `feature/v0.6.0-guvenlik-seo` dalında `v0.6.0` olarak incelemeye sunulur: iki aşamalı doğrulama, güvenlik başlıkları, yayın kontrolü, KVKK kilidi, Locksmith yapılandırılmış verisi, Search Console/Analytics alanları, performans iyileştirmeleri, Türkçe hata sayfaları ve yedekleme betikleri.
- Güncel test: SQLite'ta 34 test geçti + 1 bilinçli atlama (PHP 8.3), MySQL 8.4.13'te 35 test, 559 doğrulama geçti. Ayrıntılar [TEST_REPORT.md](TEST_REPORT.md).
- Proje Codex'ten Claude'a devredildi (kota). Codex'e verilen ilk Aşama 06 talimatından GitHub'a ulaşan bir iş yoktu; aşama `bc0860e` üzerinden yeniden başlatıldı.
- Üretim öncesinde işletme tarafından sağlanacaklar: işletme adı, telefon/WhatsApp, gerçek hizmetler ve bölgeler, nihai KVKK aydınlatma metni. `php artisan cilingirweb:yayin-kontrol` eksikleri listeler.
- Gerçek hosting kurulumu yapılmadı (kapsam dışı). Codex'in eski bulut önizlemesi kapandığı için 503 verir; kod tarafında finans sayfaları 200 döner.

[Kurulum](README.md) · [Devir](HANDOVER.md) · [Test raporu](TEST_REPORT.md) · [Güvenlik/SEO/performans raporu](docs/GUVENLIK-SEO-PERFORMANS.md) · [Yedekleme](docs/YEDEKLEME.md)
