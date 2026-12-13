<x-site.page title="İletişim" description="İletişim kanallarını ve servis talebi formu önizlemesini inceleyin.">
    <section id="kanallar" class="contact-channels">
        <h2>İletişim kanalları</h2>
        <ul class="channel-list">
            @foreach (['phone' => 'Telefon', 'whatsapp' => 'WhatsApp'] as $key => $label)
                @php($number = preg_replace('/[^0-9]/', '', (string) app(\App\Support\SiteContent::class)->get($key)))
                <li><x-site.icon :name="$key === 'phone' ? 'phone' : 'chat'" />
                    <div><strong>{{ $label }}</strong>
                        @if($number)
                            <a href="{{ $key === 'phone' ? 'tel:+'.$number : 'https://wa.me/'.$number }}{{ $key === 'phone' ? '' : (($waText = (string) app(\App\Support\SiteContent::class)->get('whatsapp_message', 'Merhaba, çilingir hizmeti için yazıyorum.')) !== '' ? '?text='.rawurlencode($waText) : '') }}">+{{ $number }}</a>
                        @else
                            <span>Numara henüz tanımlanmadı.</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
        @if($email = app(\App\Support\SiteContent::class)->get('email'))
            <p class="mt-3"><a class="text-link" href="mailto:{{ $email }}">{{ $email }}</a></p>
        @endif
        @if($hours = app(\App\Support\SiteContent::class)->get('hours'))
            <p>{{ $hours }}</p>
        @endif
    </section>
    <x-site.request :$services />
</x-site.page>
