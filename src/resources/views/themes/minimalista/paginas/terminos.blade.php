@extends('layouts.detail')

@section('title', 'Términos y condiciones - ' . config('inmobiliaria.nombre'))

@section('styles')
<style>
    .legal-copy { max-width: 800px; }
    .legal-copy h2 { margin: 18px 0 28px; }
    .legal-copy p { line-height: 1.9; margin-bottom: 1rem; }
    .legal-copy .text-link { display: inline-block; margin-top: 12px; }
</style>
@endsection

@section('content')
<section class="section-space">
    <div class="container legal-copy">
        <span class="eyebrow">TÉRMINOS Y CONDICIONES</span>
        <h2>Términos y <em>condiciones.</em></h2>
        @foreach(config('inmobiliaria.textos.terminos', []) as $parrafo)
        <p>{{ $parrafo }}</p>
        @endforeach
        <a href="{{ route('home') }}" class="text-link">← Volver al inicio</a>
    </div>
</section>
@endsection
