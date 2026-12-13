@props(['mobile' => false])
@php
    $content = app(\App\Support\SiteContent::class);
    $phone = preg_replace('/[^0-9]/', '', (string) $content->get('phone'));
    $whatsapp = preg_replace('/[^0-9]/', '', (string) $content->get('whatsapp'));
@endphp
<div @class(['actions', 'mobile-actions' => $mobile]) @if($mobile) role="region" aria-label="Hızlı iletişim" @endif>
    @if ($phone)
        <a class="button button-gold" href="tel:+{{ $phone }}"><x-site.icon name="phone" /> Hemen Ara</a>
    @else
        <span class="button button-gold is-unavailable" aria-disabled="true" title="Telefon numarası henüz tanımlanmadı"><x-site.icon name="phone" /> Hemen Ara</span>
    @endif
    @if ($mobile && ($email = $content->get('email')))
        <a class="button button-outline mobile-mail" href="mailto:{{ $email }}"><x-site.icon name="mail" /> E-posta</a>
    @endif
    @if ($whatsapp)
        <a class="button button-outline" href="https://wa.me/{{ $whatsapp }}{{ ($waText = (string) app(\App\Support\SiteContent::class)->get('whatsapp_message', 'Merhaba, çilingir hizmeti için yazıyorum.')) !== '' ? '?text='.rawurlencode($waText) : '' }}" target="_blank" rel="noopener noreferrer"><x-site.icon name="chat" /> WhatsApp</a>
    @else
        <span class="button button-outline is-unavailable" aria-disabled="true" title="WhatsApp numarası henüz tanımlanmadı"><x-site.icon name="chat" /> WhatsApp</span>
    @endif
</div>
