@props([
    'phone' => config('whatsapp.phone'),
    'message' => config('whatsapp.message'),
    'source' => '0',
])

@php
    $destination = preg_replace('/[\s()+.\-]/', '', (string) $phone);
    $hasDestination = preg_match('/^[1-9][0-9]{7,14}$/D', $destination) === 1;
    $whatsappUrl = 'https://wa.me/'.$destination.'?'.http_build_query(['text' => $message], '', '&', PHP_QUERY_RFC3986);
@endphp

@if(config('whatsapp.enabled') && $hasDestination)
    <a {{ $attributes->class(['whatsapp-float']) }}
       href="{{ $whatsappUrl }}"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chatea con un asesor de Movistar por WhatsApp (abre en una pestaña nueva)"
       data-whatsapp-float
       data-event="whatsapp_floating_click"
       data-tsource="{{ $source }}">
        <span class="whatsapp-float__visual whatsapp-float__visual--tablet" aria-hidden="true">
            <span class="whatsapp-float__bar"></span>
            <img src="{{ Vite::asset('resources/img/whatsapp/redesign/icon-tablet.svg') }}" alt="">
            <span class="whatsapp-float__label">Chatea<br>con nosotros</span>
        </span>
        <span class="whatsapp-float__visual whatsapp-float__visual--desktop" aria-hidden="true">
            <span class="whatsapp-float__bar"></span>
            <img src="{{ Vite::asset('resources/img/whatsapp/redesign/icon-desktop.svg') }}" alt="">
            <span class="whatsapp-float__label">Chatea<br>con nosotros</span>
        </span>
    </a>
@endif
