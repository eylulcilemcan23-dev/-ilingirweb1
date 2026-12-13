<x-site.page title="İletişim" description="İletişim kanallarını ve servis talebi formu önizlemesini inceleyin.">
    <section id="kanallar" class="contact-channels">
        <h2>İletişim kanalları</h2>
        <ul class="channel-list">
            @foreach (['phone' => 'Telefon', 'phone2' => 'Telefon 2', 'whatsapp' => 'WhatsApp'] as $key => $label)
                @php($number = \App\Support\PhoneFormat::digits(app(\App\Support\SiteContent::class)->get($key)))
                @continue($key === 'phone2' && ! $number)
                <li><x-site.icon :name="$key === 'whatsapp' ? 'chat' : 'phone'" />
                    <div><strong>{{ $label }}</strong>
                        @if($number)
                            <a href="{{ $key !== 'whatsapp' ? 'tel:+'.$number : 'https://wa.me/'.$number }}{{ $key !== 'whatsapp' ? '' : (($waText = (string) app(\App\Support\SiteContent::class)->get('whatsapp_message', 'Merhaba, çilingir hizmeti için yazıyorum.')) !== '' ? '?text='.rawurlencode($waText) : '') }}">{{ \App\Support\PhoneFormat::display($number) }}</a>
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
