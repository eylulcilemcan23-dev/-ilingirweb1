# CilingirWeb proje kuralları

- Laravel uygulamasını depo kökünde tut. Laravel 12, PHP 8.3+, MySQL, Filament 5 ve Tailwind CSS 4 uyumluluğunu koru. Bağımlılık değişiklikleriyle ilgili kilit dosyalarını da güncelle.
- Kullanıcı arayüzü ve kurulum belgelerinde Türkçe kullan. Uygulama saat dilimi Europe/Istanbul'dur.
- Filament panelinde her istekte yönetici yetkisini denetle. Yönetici yetkisi yalnızca güvenilir sunucu tarafı işlemlerle verilir. Kimlik doğrulama, CSRF ve giriş denemesi sınırlandırmasını koru.
- Gerçek müşteri verilerini test, örnek, ekran görüntüsü veya commit’lerde kullanma. Gizli anahtar ve şifreleri depoya ekleme. Ortam değişkenlerinin adlarını ve boş örnek değerlerini .env.example dosyasında belgeleyerek güncelle.
- Yalnızca public/ dizinini web kökü olarak sun. cPanel için PHP eklentilerini, Apache yönlendirmesini ve Node.js gerektirmeyen üretim dağıtımını gözet.
- Değişiklikleri ayrı Git dalında incelemeye sun. Önce git durumunu ve mevcut dosyaları kontrol et. Kullanıcının çalışmalarını koru.
- İlgili değişikliklerden sonra php artisan test, vendor/bin/pint --test ve npm run build çalıştır. Veritabanı değişikliklerini ayrı bir MySQL test veritabanında doğrula.
- Müşteri sitesi tasarımı ve diğer işletme modüllerine ilgili aşama onaylandığında geç.
- Codex, Claude ve MiMo çalışmaya başlamadan önce ROADMAP.md, PROJECT_STATUS.md ve HANDOVER.md dosyalarını oku. Değişen davranışları CHANGELOG.md, doğrulanan sonuçları TEST_REPORT.md içinde kaydet.
- Filament içerik işlemlerinde yönetici politikalarını, kalıcı kimlik doğrulama ve CSRF denetimini koru. Kayıt geçmişine parola, içerik alanı değerleri veya dosya içeriği yazma.
- Site metinlerini Blade ile kaçışlı göster. Görsel yüklemelerinde tür, boyut, boyutlar ve kayıt dosya yolu denetimlerini koru. Demo verileri ile gerçek yayın içeriğini ayrı tut.
- Servis sürecinde durum geçişlerini ServiceWorkflow üzerinden yap. Tahsilatı kuruş cinsinden sakla ve eşzamanlı tekrar işlemlerini veritabanı kilidiyle önle. Kamuya açık yanıtlarda müşteri adı, telefon, adres veya koordinat yayınlama. Genel log ve bildirimlere müşteri kişisel verisi yazma.

- Finans raporları ve tahsilatları için tam sayı kuruş kullan. Otomatik servis geliri eşsiz servis anahtarıyla tahsilat transaction'ında güncellenir. Tahsilat düzeltmelerini Finans Hareketleri ekranından doğrudan düzenleme; gerekçe ve önceki/sonraki değerler servis geçmişine yazılır.

- Güvenlik (v0.6.0): Yönetici 2FA alanlarını şifreli ve gizli tut; sır veya kurtarma kodunu loglama, işlem geçmişine yazma veya test çıktısında gösterme. `SecurityHeaders` ara katmanını kaldırma. Üretimde `APP_DEBUG` açılmasına izin verme.
- Yayın kilidi: Demo kapalıyken KVKK metni olmadan kişisel veri toplanmaz ve site indekslenmez; bu kontrolü `LaunchReadiness` üzerinden yap. Yayın öncesi `php artisan cilingirweb:yayin-kontrol` çalıştır.
- SEO: Mobil çilingir için sahte adres, koordinat, puan veya yorum yayınlama. Yapılandırılmış veride yalnızca panelde girilmiş gerçek bilgileri kullan. Analytics kullanıcı onayı olmadan yüklenmez.
- Yedekler herkese açık dizinlerde veya depo içinde tutulmaz. Gerçek yedek veya müşteri verisi commit'leme.
- Testler: SQLite + PHP 8.3'te eşzamanlılık testi atlanır; veritabanı değişikliklerinde MySQL 8.4 test veritabanında tüm paketi çalıştır. Ücretli servis satın alma ve gerçek hosting değişikliği kullanıcı onayı gerektirir.
- Üretim paketi (v1.0.0): Paketi yalnızca `scripts/paket-olustur.sh` ile üret; gizli bilgi denetimi geçmeden paylaşma. `.env`, yedek, log, veritabanı dosyası veya ilk yönetici bilgi dosyasını pakete, depoya ya da sohbete koyma. Kurulum komutunda parolayı konsola yazdırma.
- Sürüm etiketleri: `v1.0.0` final etiketi gerçek hosting testleri tamamlanmadan ve kullanıcı onayı olmadan oluşturulmaz. Hosting, alan adı veya ücretli hizmet satın alma.
