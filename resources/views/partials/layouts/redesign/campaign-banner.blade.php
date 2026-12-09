@php
    $campaignClass = ['tv' => 'campaign-banner--tv', 'fiber' => 'campaign-banner--fiber', 'pospago' => 'campaign-banner--pospago'][$campaignVariant];
    $campaignIsMobile = $campaignVariant === 'pospago';
    $campaignIsTv = $campaignVariant === 'tv';
    $campaignAssets = 'resources/img/campaigns/december-2026/'.$campaignVariant;
@endphp
<article class="campaign-banner {{ $campaignClass }}" data-campaign-banner aria-label="{{ $campaignLabel }}">
    <div class="campaign-banner__stage">
        <div class="campaign-banner__photo" aria-hidden="true">
            <picture>
                <source media="(min-width: 1200px)" srcset="{{ Vite::asset($campaignAssets.'-desktop-photo.webp') }}">
                <img src="{{ Vite::asset($campaignAssets.'-mobile-photo.webp') }}" alt="" fetchpriority="high">
            </picture>
        </div>
        <div class="campaign-banner__curve" aria-hidden="true">
            <picture>
                <source media="(min-width: 1200px)" srcset="{{ Vite::asset($campaignAssets.'-desktop-curve.svg') }}">
                <img src="{{ Vite::asset($campaignAssets.'-mobile-curve.svg') }}" alt="">
            </picture>
        </div>
        @if ($campaignIsMobile)
            <div class="campaign-banner__slogan" aria-hidden="true">
                <picture class="campaign-banner__slogan-main">
                    <source media="(min-width: 1200px)" srcset="{{ Vite::asset($campaignAssets.'-desktop-slogan-main.png') }}">
                    <img src="{{ Vite::asset($campaignAssets.'-mobile-slogan-main.png') }}" alt="">
                </picture>
                <picture class="campaign-banner__slogan-end">
                    <source media="(min-width: 1200px)" srcset="{{ Vite::asset($campaignAssets.'-desktop-slogan-end.png') }}">
                    <img src="{{ Vite::asset($campaignAssets.'-mobile-slogan-end.png') }}" alt="">
                </picture>
            </div>
            <p class="campaign-banner__data" aria-label="60 GB">60GB</p>
        @else
            <div class="campaign-banner__offer">
                <div class="campaign-banner__heading">
                    <picture aria-hidden="true">
                        <source media="(min-width: 1200px)" srcset="{{ Vite::asset($campaignAssets.'-desktop-apps.svg') }}">
                        <img src="{{ Vite::asset($campaignAssets.'-mobile-apps.svg') }}" alt="">
                    </picture>
                    <h2>Full Tigo</h2>
                </div>
                <p class="campaign-banner__fiber"><strong>Ahora con Fibra</strong><em>900 megas simétricas</em></p>
                <div class="campaign-banner__benefits">
                    <p class="campaign-banner__unlimited"><span>Pospago</span><strong>ilimitado</strong></p>
                    <picture class="campaign-banner__divider" aria-hidden="true">
                        <source media="(min-width: 1200px)" srcset="{{ Vite::asset($campaignAssets.'-desktop-divider.svg') }}">
                        <img src="{{ Vite::asset($campaignAssets.'-mobile-divider.svg') }}" alt="">
                    </picture>
                    <div class="campaign-banner__streaming">
                        <picture>
                            <source media="(min-width: 1200px)" srcset="{{ Vite::asset($campaignAssets.'-desktop-paramount.svg') }}">
                            <img src="{{ Vite::asset($campaignAssets.'-mobile-paramount.svg') }}" alt="Paramount+">
                        </picture>
                        <p>por 3 meses</p>
                    </div>
                    @if ($campaignIsTv)
                        <picture class="campaign-banner__divider" aria-hidden="true">
                            <source media="(min-width: 1200px)" srcset="{{ Vite::asset($campaignAssets.'-desktop-divider.svg') }}">
                            <img src="{{ Vite::asset($campaignAssets.'-mobile-divider.svg') }}" alt="">
                        </picture>
                        <p class="campaign-banner__tv"><strong>TV</strong><span>avanzada</span></p>
                    @endif
                </div>
            </div>
        @endif
        <button type="button" class="campaign-banner__price {{ $campaignIsMobile ? 'pospago-price' : 'total-hero__price' }}" @if($campaignIsMobile) data-test-id="calcula-banner-btn" @endif data-toggle="modal" data-target="#modal-c2c" data-c2c="{{ $campaignC2c }}" data-tag-page="{{ $campaignTag }}" aria-label="{{ $campaignCta }}">
            @if ($campaignIsMobile)
                <span class="campaign-banner__currency" aria-hidden="true">$</span>
                <strong aria-hidden="true">53</strong>
                <span class="campaign-banner__fraction" aria-hidden="true">.900<small>Cargo básico</small></span>
            @else
                <picture aria-hidden="true">
                    <source media="(min-width: 1200px)" srcset="{{ Vite::asset($campaignAssets.'-desktop-dollar.svg') }}">
                    <img src="{{ Vite::asset($campaignAssets.'-mobile-dollar.svg') }}" alt="">
                </picture>
                <span>{{ $campaignPrice }}</span>
            @endif
        </button>
        <a class="campaign-banner__terms" href="#conditions">* Aplican términos y condiciones</a>
    </div>
</article>
