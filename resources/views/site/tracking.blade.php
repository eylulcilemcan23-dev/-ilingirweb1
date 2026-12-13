@php($steps = [\App\Enums\ServiceStatus::New, \App\Enums\ServiceStatus::Accepted, \App\Enums\ServiceStatus::EnRoute, \App\Enums\ServiceStatus::InProgress, \App\Enums\ServiceStatus::Completed])
<x-site.page title="Talep Takip" description="Takip kodunuz ve telefon numaranızla servis talebinizin durumunu görün.">
    <div class="tracking">
        <form class="tracking-form" method="post" action="{{ route('site.tracking.lookup') }}">
            @csrf
            <label>Takip kodu <input type="text" name="code" value="{{ $old['code'] ?? (is_string(request()->query('kod')) ? \Illuminate\Support\Str::limit(preg_replace('/[^0-9A-Za-z]/', '', request()->query('kod')), 40, '') : '') }}" maxlength="40" autocomplete="off" autocapitalize="characters" placeholder="Örn: 3Y3WZ7" required></label>
            <label>Telefon <input type="tel" name="phone" maxlength="32" autocomplete="tel" placeholder="05xx xxx xx xx" required @if(request()->query('kod')) autofocus @endif></label>
            <button class="button button-gold" type="submit"><x-site.icon name="check" /> Sorgula</button>
            @if($errors->any())<p class="tracking-error" role="alert">{{ $errors->first() }}</p>@endif
            <p class="tracking-hint">Takip kodu, talep gönderdiğinizde ekranda gösterilen 6 karakterlik koddur.</p>
        </form>

        @if($result === false)
            <div class="tracking-result" role="alert">
                <h2>Talep bulunamadı</h2>
                <p>Takip kodunu ve talepte yazdığınız telefon numarasını kontrol edin. Dilerseniz bizi arayın.</p>
                <x-site.actions />
            </div>
        @elseif($result)
            <div class="tracking-result" aria-live="polite">
                <p class="tracking-code">Takip kodu: <strong>{{ $result['code'] }}</strong></p>
                <h2>{{ $result['status']->getLabel() }}</h2>
                <p>{{ $result['service'] }} · {{ $result['district'] }} · {{ $result['created'] }}</p>
                @if($result['status'] === \App\Enums\ServiceStatus::Cancelled)
                    <p class="tracking-cancel">Bu talep iptal edildi. Bilgi için bizi arayabilirsiniz.</p>
                @else
                    @php($current = array_search($result['status'], $steps, true))
                    <ol class="tracking-steps">
                        @foreach($steps as $i => $step)
                            <li @class(['is-done' => $i < $current, 'is-current' => $i === $current])>
                                <span>@if($i <= $current)<x-site.icon name="check" :size="16" />@else{{ $i + 1 }}@endif</span>
                                {{ $step->getLabel() }}
                            </li>
                        @endforeach
                    </ol>
                @endif
                @if($result['events'])
                    <h3>Durum geçmişi</h3>
                    <ul class="tracking-events">@foreach($result['events'] as $event)<li><strong>{{ $event['label'] }}</strong> · {{ $event['at'] }}</li>@endforeach</ul>
                @endif
                <x-site.actions />
            </div>
        @endif
    </div>
</x-site.page>
