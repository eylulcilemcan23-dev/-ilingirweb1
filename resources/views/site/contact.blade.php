<x-site.page title="İletişim" description="İletişim kanallarını ve servis talebi formu önizlemesini inceleyin.">
    <section id="kanallar" class="contact-channels">
        <h2>İletişim kanalları</h2>
        <ul class="channel-list">
            @foreach (['phone' => 'Telefon', 'whatsapp' => 'WhatsApp'] as $key => $label)
                @php($number = preg_replace('/[^0-9]/', '', (string) config('site.'.$key)))
                <li><x-site.icon :name="$key === 'phone' ? 'phone' : 'chat'" />
                    <div><strong>{{ $label }}</strong>
                        @if($number)
                            <a href="{{ $key === 'phone' ? 'tel:+'.$number : 'https://wa.me/'.$number }}">+{{ $number }}</a>
                        @else
                            <span>Numara henüz tanımlanmadı.</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
    <x-site.request :$services />
</x-site.page>
