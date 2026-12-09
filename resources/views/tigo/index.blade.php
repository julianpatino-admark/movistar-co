@extends('tigo.layout')

@section('content')
<section class="tigo-hero" aria-labelledby="hero-title">
    <div class="hero-orbit" aria-hidden="true"></div>
    <div class="tigo-container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span> Hablemos de tu próxima conexión</span>
            <h1 id="hero-title">Lo que quieres,<br>más <span>cerca.</span></h1>
            <p class="hero-description">Conoce las ofertas de Tigo.<br>Déjanos tus datos y conversemos sobre lo que estás buscando.</p>
            <a class="hero-mobile-cta" href="#formulario">Quiero más información</a>
            <div class="hero-note">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 3H5a2 2 0 0 0-2 2c0 8.84 7.16 16 16 16a2 2 0 0 0 2-2v-3l-5-2-2 2a14 14 0 0 1-6-6l2-2-2-5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                <div><strong>Tú dejas tus datos.</strong><span>Nosotros te contactamos.</span></div>
            </div>
            <div class="hero-signature" aria-hidden="true">Conectamos contigo<span>✳</span></div>
        </div>

        <div class="tigo-form-card" id="formulario">
            <span class="form-eyebrow">Demos el primer paso</span>
            <h2>¿Hablamos?</h2>
            <p class="form-description">Déjanos tu nombre y celular para recibir más información.</p>
            @if(!$ready)
                <p class="preview-notice" role="status">Pronto podrás dejar tus datos. Por ahora, el formulario no está disponible.</p>
            @endif
            <form method="post" action="{{ route('tigo.store', ['tsource' => config('tigo.tsource')]) }}" data-tigo-form aria-describedby="form-status">
                @csrf
                <div class="form-field">
                    <label for="tigo-name">Nombre y apellido</label>
                    <input id="tigo-name" name="name" type="text" autocomplete="name" placeholder="¿Cómo te llamas?" value="{{ old('name') }}" minlength="2" maxlength="64" required aria-describedby="name-error" @error('name') aria-invalid="true" @enderror>
                    <span class="field-error" id="name-error">@error('name'){{ $message }}@enderror</span>
                </div>
                <div class="form-field">
                    <label for="tigo-phone">Número de celular</label>
                    <div class="phone-input"><span class="phone-prefix" aria-hidden="true">+57</span><input id="tigo-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel-national" placeholder="300 123 4567" value="{{ old('phone') }}" maxlength="20" required aria-describedby="phone-hint phone-error" @error('phone') aria-invalid="true" @enderror></div>
                    <span class="field-hint" id="phone-hint">Tu celular de Colombia, de 10 dígitos.</span>
                    <span class="field-error" id="phone-error">@error('phone'){{ $message }}@enderror</span>
                </div>
                <div class="consent-field">
                    <label for="tigo-legal"><input id="tigo-legal" name="legal" type="checkbox" value="1" required aria-describedby="legal-error"><span>Autorizo el tratamiento de mis datos personales para recibir información comercial de esta campaña, de acuerdo con la @if(config('tigo.privacy_url'))<a href="{{ config('tigo.privacy_url') }}" target="_blank" rel="noopener noreferrer">política de tratamiento de datos</a>@else<span>política de tratamiento de datos</span>@endif.</span></label>
                    <span class="field-error" id="legal-error">@error('legal'){{ $message }}@enderror</span>
                </div>
                <p class="submission-status" id="form-status" role="status" aria-live="polite">@error('submission'){{ $message }}@enderror</p>
                <button class="tigo-button" type="submit" @disabled(!$ready) data-idle-label="Quiero que me contacten">Quiero que me contacten</button>
                <span class="form-footnote"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><rect x="3" y="7" width="10" height="7" rx="2" stroke="currentColor"/><path d="M5 7V5a3 3 0 0 1 6 0v2" stroke="currentColor"/></svg> Tú decides dar el siguiente paso.</span>
            </form>
        </div>
    </div>
</section>

<section class="tigo-how" aria-labelledby="how-title">
    <div class="tigo-container how-grid">
        <div class="how-heading"><span class="section-eyebrow">Así de sencillo</span><h2 id="how-title">Empecemos con <br>una conversación.</h2></div>
        <ol class="how-steps">
            <li><span class="step-number">01</span><div><h3>Cuéntanos quién eres</h3><p>Solo necesitamos tu nombre y número de celular.</p></div></li>
            <li><span class="step-number">02</span><div><h3>Recibe nuestra llamada</h3><p>Te contactamos para conocer lo que buscas.</p></div></li>
            <li><span class="step-number">03</span><div><h3>Encuentra tu próxima conexión</h3><p>Conversa sobre las ofertas disponibles para ti.</p></div></li>
        </ol>
    </div>
</section>
@endsection
