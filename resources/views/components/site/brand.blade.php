@php($brandContent = app(\App\Support\SiteContent::class))
@php($brandLogo = \App\Support\SiteImage::url($brandContent->get('logo')))
<a class="brand" href="{{ route('site.home') }}">
    @if ($brandLogo && $brandContent->get('logo_full'))
        <span class="brand-text">
            <img src="{{ $brandLogo }}" class="brand-logo" alt="{{ $brandContent->get('name') }}" height="44" decoding="async">
            @if($tagline = $brandContent->get('tagline'))<small class="brand-tagline">{{ $tagline }}</small>@endif
        </span>
    @else
        @if ($brandLogo)
            <img src="{{ $brandLogo }}" class="brand-mark" width="40" height="40" alt="">
        @else
            <span class="brand-mark"><x-site.icon name="key" :size="24" /></span>
        @endif
        <span class="brand-text">
            <span>{{ $brandContent->get('name') }}</span>
            @if($tagline = $brandContent->get('tagline'))<small class="brand-tagline">{{ $tagline }}</small>@endif
        </span>
    @endif
</a>
