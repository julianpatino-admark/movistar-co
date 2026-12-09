@php
    $heroPrefix = 'internet-movil';
    $heroSubmitText = '¡Llámame!';
    $promotions = [
        ['tv' => true, 'price' => '149.900', 'label' => 'Fibra 900 + TV + Pospago ilimitado'],
        ['tv' => false, 'price' => '119.900', 'label' => 'Fibra 900 + Pospago ilimitado'],
    ];
@endphp

<section class="hogar-banner total-banner" aria-labelledby="internet-movil-title">
    <h1 id="internet-movil-title" class="hogar-sr-only">Internet Hogar + Móvil: Full Tigo con Fibra 900 megas simétricas</h1>
    <div class="splide hogar-banner__carousel" id="internet-movil-banners" data-fiber-banners aria-label="Promociones de Internet Hogar + Móvil">
        <div class="splide__track">
            <div class="splide__list">
                @foreach($promotions as $promotion)
                    <div class="splide__slide">
                        @include('partials.layouts.redesign.campaign-banner', [
                            'campaignVariant' => $promotion['tv'] ? 'tv' : 'fiber',
                            'campaignPrice' => $promotion['price'],
                            'campaignLabel' => $promotion['label'].' por $'.$promotion['price'],
                            'campaignC2c' => mb_strtoupper($promotion['label']).' : '.$promotion['price'],
                            'campaignTag' => '/modal/internet-movil/banner-'.($promotion['tv'] ? 'tv' : 'fibra').'/c2c',
                            'campaignCta' => 'Quiero '.$promotion['label'].' por '.$promotion['price'].' pesos',
                        ])
                    </div>
                @endforeach
            </div>
        </div>
        <ul class="splide__pagination"></ul>
    </div>
    @include('partials.layouts.redesign.fiber-lead-form')
</section>
