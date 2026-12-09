@props(['services'])
@php
    $active = app(\App\Support\SiteContent::class)->get('service_active', true)
        && app(\App\Support\LaunchReadiness::class)->canCollectPersonalData();
    $previous = static fn (string $key) => is_scalar(old($key)) ? old($key) : null;
@endphp
<section id="servis-talebi" tabindex="-1" class="request-panel" aria-labelledby="request-title">
    <div>
        <h2 id="request-title">Servis talebi</h2>
        <p id="request-note">Ekibimizin size ulaşabilmesi ve talebinizi değerlendirebilmesi için iletişim ve adres bilgilerinizi girin.</p>
        <a class="text-link" href="{{ route('site.privacy') }}">Gizlilik ve KVKK <x-site.icon name="arrow" :size="16" /></a>
    </div>
    @if(! $active || $services->isEmpty())
        <p>Şu anda çevrimiçi servis talebi alınamıyor. <a class="text-link" href="{{ route('site.contact') }}#kanallar">İletişim kanallarını inceleyin</a>.</p>
    @else
        <form class="request-fields" method="post" action="{{ route('site.request.store') }}" aria-labelledby="request-title" aria-describedby="request-note" data-request-form>
            @csrf
            <input type="hidden" name="submission" value="{{ \App\Http\Controllers\PublicServiceRequestController::formToken() }}">
            <input type="text" name="website" hidden tabindex="-1" autocomplete="off">
            @if($errors->intake->any())
                <div class="field-wide rounded-md border border-red-700 bg-white p-3 text-red-900" id="servis-hatalari" role="alert" tabindex="-1">
                    <strong>Talep gönderilemedi</strong>
                    <ul class="list-disc pl-5">@foreach($errors->intake->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
                </div>
            @endif
            <label>Ad Soyad <input type="text" name="name" value="{{ $previous('name') }}" maxlength="120" autocomplete="name" required></label>
            <label>Telefon <input type="tel" name="phone" value="{{ $previous('phone') }}" maxlength="32" autocomplete="tel" required></label>
            <label>İlçe <input type="text" name="district" value="{{ $previous('district') }}" maxlength="100" autocomplete="address-level2" required></label>
            <div class="request-field"><label for="request-service">Hizmet</label>
                <select id="request-service" name="service_id" required><option value="">Hizmet seçin</option>@foreach($services as $service)<option value="{{ $service->id }}" @selected($previous('service_id') == $service->id)>{{ $service->title }}</option>@endforeach</select>
            </div>
            <label class="field-wide">Açık Adres <textarea name="address" rows="2" maxlength="1000" autocomplete="street-address" required>{{ $previous('address') }}</textarea></label>
            <label class="field-wide">Açıklama <textarea name="description" rows="2" maxlength="2000" placeholder="Kapı veya kilit durumunu yazın">{{ $previous('description') }}</textarea></label>
            <div class="field-wide location-controls">
                <input type="hidden" name="latitude" data-latitude value="{{ $previous('latitude') }}">
                <input type="hidden" name="longitude" data-longitude value="{{ $previous('longitude') }}">
                <button type="button" class="button button-light" data-location><x-site.icon name="pin" :size="18" /> Konumumu Al</button>
                <button type="button" class="button button-light" data-remove-location @if(!$previous('latitude') || !$previous('longitude')) hidden @endif>Konumu Kaldır</button>
                <a data-map hidden href="#servis-talebi" target="_blank" rel="noopener noreferrer">Haritada Aç</a>
                <button type="button" class="button button-light" data-copy hidden>Konum Bağlantısını Kopyala</button>
                <p data-location-status role="status">{{ $previous('latitude') && $previous('longitude') ? 'Konum talebe eklendi.' : 'Konum paylaşımı isteğe bağlıdır. Eklerseniz talebinizle birlikte gönderilir.' }}</p>
            </div>
            <label class="field-wide request-privacy"><input type="checkbox" name="privacy" value="1" required @checked($previous('privacy'))> <span>Servis talebine ilişkin <a class="underline" href="{{ route('site.privacy') }}" target="_blank" rel="noopener noreferrer">KVKK aydınlatma metnini</a> okudum.</span></label>
            <button class="button button-gold field-wide" type="submit">Servis Talebini Gönder</button>
        </form>
    @endif
</section>
