# Proje durumu

- Depo `eylulcilemcan23-dev/-ilingirweb1`.
- Aşama 06 (güvenlik, SEO, performans) [PR #5](https://github.com/eylulcilemcan23-dev/-ilingirweb1/pull/5) ile `7c99c8d` commit'inde `main` dalına birleştirildi ve onaylandı. **`v0.6.0` etiketi henüz yok:** Claude oturumunun GitHub erişimi etiket göndermeye izin vermiyor; etiket depo sahibi tarafından GitHub Releases üzerinden `7c99c8d` için oluşturulmalıdır.
- Aşama 07, `feature/v1.0.0-production-ready` dalında v1.0.0 **sürüm adayı** olarak incelemeye sunulur: kurulum komutu, cPanel ZIP paketi, gizli bilgi denetimi, hosting rehberi, kullanım kılavuzu, yayın kontrol listesi.
- Güncel test: SQLite'ta 38 test geçti + 1 bilinçli atlama (PHP 8.3); MySQL 8.4.13'te 39 test, 591 doğrulama geçti. ZIP paketinden boş MySQL 8.4 veritabanına temiz kurulum, zorunlu 2FA ile ilk giriş ve iki belge kökü düzeni doğrulandı. Ayrıntı [TEST_REPORT.md](TEST_REPORT.md).
- **v1.0.0 final etiketi gerçek hosting testleri tamamlanmadan oluşturulmayacak.** Gerçek sunucuya kurulum yapılmadı, hosting/alan adı satın alınmadı.
- İşletme tarafından sağlanacaklar: işletme adı, telefon/WhatsApp, gerçek hizmetler ve bölgeler, nihai KVKK aydınlatma metni.

[Kurulum](README.md) · [Hosting](docs/HOSTING-KURULUM.md) · [Kılavuz](docs/KULLANIM-KILAVUZU.md) · [Kontrol listesi](docs/YAYIN-KONTROL-LISTESI.md) · [Devir](HANDOVER.md) · [Test raporu](TEST_REPORT.md)
