<a class="brand" href="{{ route('site.home') }}">
    @if (app(\App\Support\SiteContent::class)->get('logo'))
        <img src="{{ \App\Support\SiteImage::url(app(\App\Support\SiteContent::class)->get('logo')) ?? config('site.logo') }}" class="brand-mark" width="40" height="40" alt="">
    @else
        <span class="brand-mark"><x-site.icon name="key" :size="24" /></span>
    @endif
    <span class="brand-text">
        <span>{{ app(\App\Support\SiteContent::class)->get('name') }}</span>
        @if($tagline = app(\App\Support\SiteContent::class)->get('tagline'))<small class="brand-tagline">{{ $tagline }}</small>@endif
    </span>
</a>
