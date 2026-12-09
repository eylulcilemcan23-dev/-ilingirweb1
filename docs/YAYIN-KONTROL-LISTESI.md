# Yayın öncesi kontrol listesi

Her maddeyi işaretlemeden siteyi müşterilere duyurmayın. Otomatik denetlenebilen maddeler `php artisan cilingirweb:yayin-kontrol` çıktısında **[TAMAM]** görünmelidir.

## Hosting ve sunucu
- [ ] Alan adı HTTPS ile açılıyor, tarayıcıda kilit simgesi var; `http://` adresi `https://` adresine yönleniyor (cPanel > Domains > *Force HTTPS Redirect*).
- [ ] PHP 8.3+ ve gerekli eklentiler açık (kurulum komutu [TAMAM] dedi).
- [ ] Belge kökü `cilingirweb/public` (veya Yöntem B uygulandı); `https://alanadiniz/.env` adresi **404** veriyor.
- [ ] `https://alanadiniz/up` sayfası açılıyor.
- [ ] `.env` izni 600; `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, `SESSION_SECURE_COOKIE=true`, `SITE_DEMO=false`, `ADMIN_MFA_REQUIRED=true`. *(otomatik)*
- [ ] `APP_KEY` dolu ve güvenli bir yerde (parola yöneticisi) not edildi. Kaybolursa şifreli veriler açılamaz. *(otomatik)*

## Yönetici ve güvenlik
- [ ] İlk yönetici 2FA kurdu, kurtarma kodlarını güvenli yerde sakladı. *(otomatik)*
- [ ] Geçici parola değiştirildi.
- [ ] `storage/app/private/ilk-yonetici-bilgisi.txt` silindi. *(otomatik)*
- [ ] Her çalışan için ayrı yönetici hesabı; ortak hesap yok.
- [ ] Panelde yanlış parolayla birkaç deneme yapıldığında giriş geçici olarak kilitleniyor.

## İşletme bilgileri
- [ ] İşletme adı, telefon, WhatsApp doğru; sitede **Hemen Ara** ve **WhatsApp** düğmeleri çalışıyor (telefondan deneyin). *(kısmen otomatik)*
- [ ] Çalışma saatleri ve e-posta doğru.
- [ ] Gerçek hizmetler ve açıklamaları yayında; demo kayıt yok. *(otomatik)*
- [ ] Gerçek hizmet bölgeleri tanımlı. *(otomatik)*
- [ ] Fiyat bilgisi yanıltıcı değil (“kesin fiyat” yerine “kapı tipine göre” gibi).
- [ ] Müşteri yorumları yalnızca gerçek ve izinli; uydurma puan yok.

## KVKK
- [ ] Hukuki danışmandan alınmış nihai KVKK aydınlatma metni Site Ayarları > İçerik'e girildi. *(otomatik: en az 200 karakter)*
- [ ] Metinde veri sorumlusu, işleme amaçları, saklama süresi, aktarım ve başvuru yolları var.
- [ ] Google Analytics kullanılacaksa metinde çerez ve analiz bilgisi var; çerez onay bandı görünüyor.
- [ ] Gerekiyorsa VERBİS kaydı değerlendirildi.

## Test talebi
- [ ] Telefondan siteye girip **kendi bilgilerinizle** bir servis talebi gönderin → panelde bildirim geldi → talebi **İptal edildi** (neden: “Test”) olarak kapatın.
- [ ] Konum paylaşımı izni istendi ve “Haritada Aç” doğru konumu gösterdi.

## SEO
- [ ] `https://alanadiniz/robots.txt` içinde `Disallow: /` **yok**, `Sitemap:` satırı var.
- [ ] `https://alanadiniz/sitemap.xml` hizmet adreslerini listeliyor.
- [ ] Sayfa kaynağında `noindex` yok (KVKK metni ve demo kapalıyken otomatik).
- [ ] Google Search Console'a alan adı eklendi, doğrulama kodu girildi, sitemap gönderildi.
- [ ] Google'ın *Zengin Sonuçlar Testi* ana sayfada `Locksmith` verisini hatasız gösteriyor.
- [ ] Google İşletme Profili açılacaksa “hizmet bölgesi işletmesi” olarak ve adres gizli şekilde açıldı.

## Yedekleme
- [ ] `.cilingirweb-yedek.cnf` oluşturuldu (izin 600).
- [ ] Yedek cron'u kuruldu; ertesi gün `cilingirweb-yedekler` içinde tarihli klasör var.
- [ ] Bir yedek, boş bir deneme veritabanına geri yüklenerek denendi (YEDEKLEME.md §4).
- [ ] İlk yedek bilgisayara indirilip şifreli diskte saklandı.

## Son
- [ ] `php artisan cilingirweb:yayin-kontrol` → “Tüm yayın kontrolleri geçti.”
- [ ] Mobil Lighthouse (Chrome > DevTools > Lighthouse) performans ≥ 90, SEO 100.
- [ ] Bu liste tarih ve imzayla arşivlendi.
