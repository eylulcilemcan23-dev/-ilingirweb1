<x-site.page title="Gizlilik ve KVKK" description="Demo sitede form girişleri, konum erişimi ve işletme aydınlatma metninin durumu.">
    <div class="prose-site">
        <h2>Servis talebi ve konum</h2>
        <p>Servis formu önizleme amaçlıdır. Girdiğiniz bilgiler uygulama sunucusuna gönderilmez ve kaydedilmez. Konum izni verirseniz koordinatlar bu sayfada bir harita bağlantısı oluşturmak için kullanılır. Bağlantıyı açarsanız koordinatlar harita sağlayıcısına iletilir.</p>
        <h2>Dış bağlantılar</h2>
        <p>Telefon, WhatsApp ve harita bağlantılarını kullanmanız durumunda açılan uygulama veya servis kendi gizlilik koşullarına tabidir.</p>
        @if($text = app(\App\Support\SiteContent::class)->get('privacy'))
            <p class="whitespace-pre-line">{{ $text }}</p>
        @else
            <h2>İşletme aydınlatma metni</h2>
        <p>Veri sorumlusu bilgileri ve başvuru kanalları işletme tarafından sağlandığında, kişisel veri toplamaya başlamadan önce KVKK aydınlatma metni yayınlanacaktır.</p>
        @endif
    </div>
</x-site.page>
