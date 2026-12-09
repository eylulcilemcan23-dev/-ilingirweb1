# Proje durumu

Son güncelleme: 09.12.2026.

## Güncel durum

- **Depo:** `eylulcilemcan23-dev/-ilingirweb1`
- **Güncel `main` commit'i:** `337deb04dca7f0d9e9aba29a28d6addb626ff25c` (PR #6 birleştirmesi)
- **Sürüm:** v1.0.0-rc1 (sürüm adayı), onaylandı. **v1.0.0 final etiketi yok** ve gerçek hosting kurulumu ile canlı testler tamamlanmadan oluşturulmayacak.
- **Açık PR:** yalnızca bu belge güncellemesi (varsa). Yeni özellik geliştirme yok.
- **Sıradaki:** Aşama 08 (gerçek hosting kurulumu, canlı testler, final etiket) — kullanıcı onayı bekleniyor.

## Kurulum paketi

| | |
| --- | --- |
| Dosya | `CilingirWeb-v1.0.0-rc1.zip` (36 235 743 bayt, ~35 MB) |
| SHA-256 | `001cadff3d227d9df78f36a46a449f814b547b5535dfd077646bf494c1ee19bb` |
| Kaynak | `6bf7705`; `main` `337deb0` ile dosya içeriği birebir aynı (`git diff` boş) |
| Üretim | `scripts/paket-olustur.sh v1.0.0-rc1` (gizli bilgi denetimi geçti) |
| Saklama | Depoda değil (`dist/` Git dışı). Teslim edilen kopya müşteride; gerekirse aynı commit'ten yeniden üretilir. Yeniden üretilen ZIP'in özeti zaman damgaları nedeniyle farklı olabilir; içerik aynıdır. |

Doğrulama: Linux/macOS `sha256sum CilingirWeb-v1.0.0-rc1.zip`, Windows `certutil -hashfile CilingirWeb-v1.0.0-rc1.zip SHA256`.

## Aşamalar

| Aşama | Sürüm | Commit | Etiket |
| --- | --- | --- | --- |
| 05 Finans | v0.5.0 | `bc0860e` | ✅ v0.5.0 |
| 06 Güvenlik, SEO, performans | v0.6.0 | `7c99c8d` (PR #5) | ⚠️ **Eksik:** depo sahibi Releases'tan oluşturmalı (Claude oturumu etiket gönderemiyor) |
| 07 Üretim ve teslim | v1.0.0-rc1 | `337deb0` (PR #6) | Etiket gerekmiyor (sürüm adayı); final `v1.0.0` Aşama 08 sonrası |

## Testler (son)

MySQL 8.4.13: 39 test, 591 doğrulama geçti. SQLite (PHP 8.3): 38 geçti, 1 bilinçli atlama. ZIP'ten boş MySQL 8.4 veritabanına temiz kurulum, zorunlu 2FA ile ilk giriş ve iki belge kökü düzeni doğrulandı. Ayrıntı: [TEST_REPORT.md](TEST_REPORT.md).

## Aşama 08'de doğrulanacaklar (gerçek hostingde)

- PHP sürümü/eklentiler ve cron'daki PHP yolu
- AutoSSL, HTTPS yönlendirmesi, `SESSION_SECURE_COOKIE`
- `cilingirweb:kurulum` (SSH veya cron ile), ilk giriş ve 2FA
- `mysqldump` ile yedek cron'u ve deneme veritabanına geri yükleme
- Mobil Lighthouse, Search Console doğrulaması
- [Yayın öncesi kontrol listesi](docs/YAYIN-KONTROL-LISTESI.md) tamamı

## İşletmeden beklenenler

İşletme adı, telefon/WhatsApp, gerçek hizmetler ve bölgeler, nihai KVKK aydınlatma metni, hosting ve alan adı (müşteri tarafından temin edilecek).

[Kurulum](README.md) · [Sunucu gereksinimleri](docs/SUNUCU-GEREKSINIMLERI.md) · [Hosting](docs/HOSTING-KURULUM.md) · [Kılavuz](docs/KULLANIM-KILAVUZU.md) · [Kontrol listesi](docs/YAYIN-KONTROL-LISTESI.md) · [Devir](HANDOVER.md) · [Test raporu](TEST_REPORT.md)
