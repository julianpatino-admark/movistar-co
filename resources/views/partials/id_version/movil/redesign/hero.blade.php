<section class="movil-hero movil-hero--campaign" aria-labelledby="movil-title">
    <h1 class="campaign-banner__sr-only" id="movil-title">Más pospago para ti: 60 GB por $53.900</h1>
    @include('partials.layouts.redesign.campaign-banner', [
        'campaignVariant' => 'pospago',
        'campaignLabel' => 'Más pospago para ti: 60 GB por $53.900',
        'campaignC2c' => 'MOVIL DE 60 GB : 53.900',
        'campaignTag' => '/modal/oferta-main-banner/c2c',
        'campaignCta' => 'Quiero el plan Pospago de 60 GB por 53.900 pesos',
    ])
    <aside class="movil-hero__form" aria-labelledby="movil-form-title">
        <h2 id="movil-form-title">¿Deseas comprar uno de nuestros planes?</h2>
        <label class="sr-only" for="c2c-movil-desktop-selectServicios">Elige tu servicio</label>
        <label class="sr-only" for="c2c-movil-desktop-phone">Número de celular</label>
        <label class="sr-only" for="c2c-movil-desktop-name">Nombres y apellidos</label>
        @include('partials.components.forms.simple', ['id' => 'c2c-movil-desktop', 'class' => 'form-simple', 'showServices' => true, 'submitText' => '¡Llámame!'])
    </aside>
</section>
