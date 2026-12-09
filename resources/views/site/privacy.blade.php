<x-site.page title="Gizlilik ve KVKK" description="Servis taleplerinde işlenen kişisel veriler ve konum paylaşımı hakkında bilgi.">
    <div class="prose-site">
        <h2>Servis talebi ve konum</h2>
        <p>Ad, telefon, ilçe, açık adres, seçilen hizmet ve açıklama talebin değerlendirilmesi, sizinle iletişim kurulması ve servis geçmişinin tutulması için kaydedilir. Tarayıcıdan konum izni verir ve konumu forma eklerseniz koordinatlar da taleple birlikte kaydedilir. Konum vermeden talep oluşturabilirsiniz. Harita bağlantısını açtığınızda konum harita sağlayıcısına iletilir.</p>
        <h2>Dış bağlantılar</h2>
        <p>Telefon, WhatsApp ve harita bağlantılarını kullanmanız durumunda açılan uygulama veya servis kendi gizlilik koşullarına tabidir.</p>
        @if($text = app(\App\Support\SiteContent::class)->get('privacy'))
            <p class="whitespace-pre-line">{{ $text }}</p>
        @else
            <h2>İşletme aydınlatma metni</h2>
        <p>Veri sorumlusu bilgileri ve başvuru kanalları işletme tarafından sağlandığında, işletmeye özgü KVKK aydınlatma metni yayınlanacaktır. İnceleme ortamında yalnızca örnek bilgiler kullanın.</p>
        @endif
    </div>
</x-site.page>
