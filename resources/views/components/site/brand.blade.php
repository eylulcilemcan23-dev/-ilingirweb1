<a class="brand" href="{{ route('site.home') }}">
    @if (app(\App\Support\SiteContent::class)->get('logo'))
        <img src="{{ \App\Support\SiteImage::url(app(\App\Support\SiteContent::class)->get('logo')) ?? config('site.logo') }}" class="brand-mark" width="40" height="40" alt="">
    @else
        <span class="brand-mark"><x-site.icon name="key" :size="24" /></span>
    @endif
    <span>{{ app(\App\Support\SiteContent::class)->get('name') }}</span>
</a>
