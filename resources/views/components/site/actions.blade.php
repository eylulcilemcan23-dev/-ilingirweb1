@props(['mobile' => false])
@php
    $phone = preg_replace('/[^0-9]/', '', (string) config('site.phone'));
    $whatsapp = preg_replace('/[^0-9]/', '', (string) config('site.whatsapp'));
@endphp
<div @class(['actions', 'mobile-actions' => $mobile]) @if($mobile) role="region" aria-label="Hızlı iletişim" @endif>
    <a class="button button-gold" href="{{ $phone ? 'tel:+'.$phone : route('site.contact').'#kanallar' }}"><x-site.icon name="phone" /> Hemen Ara</a>
    <a class="button button-outline" href="{{ $whatsapp ? 'https://wa.me/'.$whatsapp : route('site.contact').'#kanallar' }}"><x-site.icon name="chat" /> WhatsApp</a>
</div>
