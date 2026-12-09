@extends('tigo.layout')
@section('title', 'Recibimos tu solicitud | Tigo')
@section('content')
<section class="tigo-thanks">
    <div class="tigo-container">
        <span class="thanks-check" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="m8 16 5 5L24 10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
        <span class="eyebrow">El primer paso ya está dado</span>
        <h1>¡Gracias por<br><span>conectar!</span></h1>
        <p>Recibimos tu solicitud.<br>Te contactaremos al celular que nos compartiste.</p>
        <a class="tigo-button" href="{{ route('tigo.index', ['tsource' => config('tigo.tsource')]) }}">Volver al inicio</a>
    </div>
</section>
@endsection
