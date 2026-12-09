# CilingirWeb kullanım kılavuzu

Bu kılavuz, sitenizi ve yönetim panelini günlük olarak kullanacak işletme sahibi içindir. Teknik bilgi gerekmez. Panel telefondan da kullanılabilir.

## 1. Yönetim paneline giriş

1. Tarayıcıda `https://alanadiniz.com.tr/admin` adresini açın.
2. E-posta adresinizi ve parolanızı yazıp **Giriş yap** düğmesine basın.
3. Telefonunuzdaki doğrulama uygulamasını (Google Authenticator vb.) açın ve **CilingirWeb** satırındaki 6 haneli kodu girin. Kod 30 saniyede bir değişir.
4. Çıkış için sağ üstteki yuvarlak simge > **Oturumu kapat**.

**Dikkat:**
- Arka arkaya çok sayıda hatalı deneme yaparsanız giriş kısa bir süre kilitlenir; bir dakika bekleyin.
- Paneli ortak bilgisayarlarda kullandıysanız mutlaka çıkış yapın.
- Telefonunuz yanınızda değilse giriş ekranındaki **Kurtarma kodu kullan** bağlantısından kurtarma kodlarınızdan birini girin. Her kod yalnızca bir kez kullanılabilir.

## 2. Kontrol paneli

Girişten sonra açılan **Kontrol Paneli** sayfasında bugünkü servis talepleri, bekleyen işler ve tahsilat özetleri görünür. Sayfa ve bildirim zili (sağ üst) yaklaşık 10 saniyede bir kendiliğinden yenilenir; siteden yeni talep geldiğinde zilde bildirim görürsünüz.

## 3. Site bilgilerini değiştirme

Sol menü > **Site Ayarları**. Değişiklikten sonra sayfanın altındaki **Kaydet** düğmesine basın.

| Sekme | Ne yapılır |
| --- | --- |
| **İşletme** | İşletme adı, çalışma saatleri, telefon, WhatsApp, e-posta, sosyal medya bağlantıları. **Servis aktif** kapatılırsa sitedeki servis formu ve panelden telefonla talep açma geçici olarak durur. Telefon ve WhatsApp numaralarını `+905XXXXXXXXX` biçiminde yazın. Numara girilmezse sitedeki “Hemen Ara” ve “WhatsApp” düğmeleri pasif görünür. |
| **Görünüm** | Logo, favicon (tarayıcı sekmesindeki küçük simge), ana sayfa kapak görseli ve renkler. Görseller JPEG, PNG veya WebP olmalı; en fazla 2 MB. |
| **İçerik** | Ana sayfa başlığı ve açıklaması, Hakkımızda yazısı, **KVKK aydınlatma metni**, alt bilgi yazısı ve Sıkça Sorulan Sorular. |
| **SEO** | Google'da görünecek sayfa başlıkları ve açıklamalar, paylaşım görselleri, Search Console doğrulama kodu ve isteğe bağlı Google Analytics kimliği. |

**KVKK metni zorunludur.** Hukuk danışmanınızdan aldığınız aydınlatma metnini **İçerik** sekmesine yapıştırın. Bu metin girilmeden sitedeki servis talebi formu çalışmaz ve site Google'da görünmez.

## 4. Hizmet yönetimi

Sol menü > **Hizmetler**.

- **Hizmet Ekle**: başlık, kısa açıklama (kartta görünen), açıklama (detay sayfası), simge, görsel, isteğe bağlı fiyat bilgisi (ör. “Fiyat kapı tipine göre belirlenir”), sıra numarası.
- **Yayında** işaretli olmayan hizmet sitede görünmez. Silmek yerine yayından kaldırmak geçmiş kayıtları korur.
- **SEO başlığı / Meta açıklaması**: Google'da bu hizmet için görünecek metin. Boş bırakılırsa başlık ve kısa açıklama kullanılır.
- **URL adı** sayfa adresini belirler (ör. `kapi-acma` → `/hizmetler/kapi-acma`). Yayına aldıktan sonra değiştirmemeniz önerilir; Google'daki eski bağlantılar çalışmaz.

## 5. Hizmet bölgeleri

Sol menü > **Hizmet Bölgeleri** > **Hizmet Bölgesi Ekle**: il, ilçe ve isteğe bağlı mahalle. **Aktif** işaretli bölgeler sitede “Hizmet verilen bölgeler” listesinde ve Google'a bildirilen hizmet alanında görünür. Fiziksel dükkânınız olmadığı için sitede adres gösterilmez; yalnızca gittiğiniz bölgeler listelenir.

## 6. Müşteri yorumları

Sol menü > **Müşteri Yorumları**. Yalnızca müşterinizin size gerçekten ilettiği ve yayınlanmasına izin verdiği yorumları ekleyin. **Onayla ve yayınla** işaretlenene kadar yorum sitede görünmez. Uydurma yorum ve puan yayınlamak yasal risk taşır.

## 7. Servis taleplerini yönetme

Sol menü > **Servis Talepleri**. Siteden gelen talepler ve telefonla açtığınız kayıtlar buradadır.

**Telefonla gelen iş için:** sağ üstte **Telefon Talebi Oluştur** → müşteri adı, telefon, ilçe, adres, hizmet → kaydedin. Aynı telefonla daha önce kayıt varsa müşteri otomatik eşleşir.

**Bir talebi işlemek için** satırdaki **Talebi Aç**:

| Durum | Ne zaman | Düğme |
| --- | --- | --- |
| Yeni | Talep geldi | **Servisi Kabul Et** |
| Kabul edildi | İşi aldınız | **Durumu Güncelle** → Yolda veya İşlem devam ediyor |
| Yolda | Ekip çıktı | **Durumu Güncelle** → İşlem devam ediyor |
| İşlem devam ediyor | Adrestesiniz | **Servisi Tamamla** |
| Tamamlandı | İş bitti | **Ücret ve Tahsilat** |
| İptal edildi | Herhangi bir aşamada | **Durumu Güncelle** → İptal (neden yazmak zorunludur) |

- Talep sayfasında müşterinin telefonuna tek dokunuşla arama, adres ve (müşteri paylaştıysa) **haritada konum** bağlantısı bulunur.
- **Yönetici Notu**: yalnızca panelde görünen iç notlar (kapı tipi, kullanılan parça vb.).
- **Ücret ve Tahsilat**: tamamlanan iş için ücreti TL olarak, binlik ayırıcı kullanmadan yazın (ör. `1250` veya `1250,50`), ödeme yöntemini (Nakit / Kart / Havale) seçin. **Tahsil edildi** işaretlenince tutar otomatik olarak gelir kaydına eklenir. Para henüz alınmadıysa işaretlemeyin; iş “bekleyen tahsilat” olarak görünür.
- **Tahsilatı Düzelt**: yanlış girilen tutar veya yöntem için. Düzeltme nedeni zorunludur ve önceki/sonraki değerler geçmişte saklanır.
- Liste üstündeki filtrelerle **Bekleyen tahsilat**, durum veya kanal (Web / Telefon) seçebilirsiniz.

## 8. Müşteri kayıtları

Sol menü > **Müşteriler**. Her müşterinin adı, telefonu, ilçesi ve adresi; **Geçmişi Gör** ile tüm servis talepleri. Müşteri bilgisi değişirse buradan düzenleyin; eski taleplerdeki adresler o günkü hâliyle korunur.

Müşteri bilgileri kişisel veridir: ekran görüntüsünü paylaşmayın, başkalarına göndermeyin, ihtiyaç kalmadığında KVKK metninizdeki süreye göre silin.

## 9. Gelir ve gider yönetimi

**Finans Paneli** (sol menü):
- Üstte **Bugün / Bu hafta / Bu ay / Bu yıl** düğmeleri veya **Başlangıç – Bitiş** tarihleri (`GG.AA.YYYY`) ile dönem seçin, **Tarih Aralığını Uygula**.
- Toplam gelir, toplam gider, net kazanç ve güncel bekleyen tahsilat kutuları; döneme göre gelir-gider grafiği ve ödeme yöntemlerine göre dağılım.

**Finans Hareketleri** (sol menü):
- **Gelir Ekle**: servis dışı gelirler (ör. ürün satışı).
- **Gider Ekle**: yakıt, malzeme ve kilit, reklam, araç, diğer.
- Servislerden gelen gelirler otomatik oluşur; bunları buradan değil, ilgili servisteki **Tahsilatı Düzelt** ile değiştirin.

Bu ekranlar işletme içi takip içindir; resmi muhasebe kaydının yerine geçmez.

## 10. Yedekleme

Yedekler her gece otomatik alınır ve 14 gün saklanır (kurulumu teknik kişi yapar, bkz. HOSTING-KURULUM.md).

Sizin yapmanız gereken:
- **Haftada bir**: cPanel > *File Manager* > `cilingirweb-yedekler` klasöründeki en yeni klasörü sağ tık > **Compress** > indirin. Dosyayı şifreli bir diske veya güvenli bir buluta koyun. Bu dosyada müşteri bilgileri vardır.
- Yedekten geri dönmek gerekirse kendiniz denemeyin; teknik destek alın.

## 11. Parola ve güvenlik işlemleri

Sağ üst simge > **Hesap Güvenliği**:

- **Parola değiştirme**: yeni parola (en az 15 karakter) + mevcut parola → **Değişiklikleri Kaydet**. Uzun bir cümle kolay hatırlanır ve güçlüdür (ör. dört-beş kelime).
- **İki aşamalı doğrulama**: zorunludur; kaldırırsanız panel sizden hemen yeniden kurmanızı ister. Telefon değiştirdiğinizde: eski telefon elinizdeyken bu sayfadan doğrulama uygulamasını kaldırıp yeniden **Kur**'un ve QR kodu yeni telefonda okutun.
- **Kurtarma kodlarını yenileme**: kodlarınızı kaybettiyseniz veya çoğunu kullandıysanız bu sayfadan yenileyin; eski kodlar geçersiz olur.
- **İşlem Geçmişi** (sol menü): panelde kimin ne zaman hangi kaydı değiştirdiğini gösterir. Tanımadığınız bir işlem görürseniz parolanızı hemen değiştirin.

Güvenlik için:
- Parolanızı kimseyle paylaşmayın. Çalışanınız panele girecekse ona ayrı hesap açtırın.
- Panelden size e-posta ile parola istenmez. Böyle bir e-postaya yanıt vermeyin.

## 12. Yardım

- Site açılmıyorsa veya hata sayfası görüyorsanız önce hosting firmanızın durum sayfasını kontrol edin, sonra teknik destek alın.
- Teknik destek kişisine parolanızı veya kurtarma kodlarınızı söylemeyin; gerekiyorsa ona geçici ayrı hesap açılır.
