<a class="brand" href="{{ route('site.home') }}">
    @if (config('site.logo'))
        <img src="{{ config('site.logo') }}" class="brand-mark" width="40" height="40" alt="">
    @else
        <span class="brand-mark"><x-site.icon name="key" :size="24" /></span>
    @endif
    <span>{{ config('site.name') }}</span>
</a>
