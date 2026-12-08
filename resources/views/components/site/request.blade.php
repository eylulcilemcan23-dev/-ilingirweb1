@props(["services"])
<section id="servis-talebi" tabindex="-1" class="request-panel" aria-labelledby="request-title">
    <div>
        <h2 id="request-title">Servis talebi</h2>
        <p id="request-note">Form önizlemesi. Bilgiler gönderilmez ve kaydedilmez.</p>
        <a class="text-link" href="{{ route('site.privacy') }}">Gizlilik ve KVKK <x-site.icon name="arrow" :size="16" /></a>
    </div>
    <div class="request-fields" role="group" aria-labelledby="request-title" aria-describedby="request-note">
        <label>Ad Soyad <input type="text" placeholder="Adınız ve soyadınız" autocomplete="off"></label>
        <label>Telefon <input type="tel" placeholder="Telefon numaranız" autocomplete="off"></label>
        <label>İlçe <input type="text" placeholder="İlçenizi yazın" autocomplete="off"></label>
        <label>Hizmet
            <select><option value="">Hizmet seçin</option>@foreach($services as $service)<option value="{{ $service->slug }}">{{ $service->title }}</option>@endforeach</select>
        </label>
        <label class="field-wide">Açık Adres <textarea rows="2" placeholder="Mahalle, sokak ve bina numarası" autocomplete="off"></textarea></label>
        <label class="field-wide">Açıklama <textarea rows="2" placeholder="Kapı veya kilit durumunu yazın"></textarea></label>
        <div class="field-wide location-controls">
            <button type="button" class="button button-light" data-location><x-site.icon name="pin" :size="18" /> Konumumu Al</button>
            <a data-map hidden target="_blank" rel="noopener noreferrer">Haritada Aç</a>
            <button type="button" class="button button-light" data-copy hidden>Konum Bağlantısını Kopyala</button>
            <p data-location-status role="status">Konum yalnızca bu sayfada gösterilir. Harita bağlantısını açmayı veya kopyalamayı siz seçersiniz.</p>
        </div>
        <button class="button button-disabled field-wide" type="button" disabled>Talep Gönderimi Kapalı</button>
    </div>
</section>
