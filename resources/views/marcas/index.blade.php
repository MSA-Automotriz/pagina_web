@extends('layouts.app')
@section('title', 'Nuestras Marcas Oficiales - MSA Automotriz')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}?v=40">
<link rel="stylesheet" href="{{ asset('css/body_marcas.css') }}?v=50">
@endsection

@section('content')

{{-- HERO ARQUITECTÓNICO DE MARCAS --}}
<section class="mk-hero">
    <div class="mk-hero__inner">
        <div class="mk-hero__copy">
            <nav class="mk-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span>/</span>
                <span class="is-current">Marcas Oficiales</span>
            </nav>

            <span class="mk-hero__eyebrow">Portafolio Multimarca</span>
            <h1 class="mk-hero__title">Nuestras Marcas Oficiales</h1>
            <p class="mk-hero__desc">
                Autos, SUVs, pick-ups, motocicletas y transporte pesado 0 Km con garantía directa de fábrica, talleres certificados y financiamiento a tu medida.
            </p>
        </div>

        <div class="mk-hero__aside">
            <a href="{{ route('seminuevos') }}" class="mk-hero__semi-card">
                <span class="mk-hero__semi-tag">También disponible</span>
                <strong class="mk-hero__semi-title">Seminuevos Certificados</strong>
                <span class="mk-hero__semi-link">
                    <span>Explorar seminuevos</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
            </a>
        </div>
    </div>
</section>

{{-- CATÁLOGO DE MARCAS --}}
<section class="mk-catalog">
    <div class="mk-catalog__inner">
        <div class="mk-grid">
            @foreach($marcas as $marca)
            @php
                $logoUrl = null;
                if ($marca->imagen) {
                    if (str_starts_with($marca->imagen, 'http')) {
                        $logoUrl = $marca->imagen;
                    } elseif (file_exists(public_path($marca->imagen))) {
                        $logoUrl = asset($marca->imagen);
                    } else {
                        $logoUrl = asset('storage/' . ltrim($marca->imagen, '/'));
                    }
                }
                $count = (int) ($marca->modelos_count ?? 0);
            @endphp
            <a href="{{ route('marcas.show', $marca->slug) }}" class="mk-card">
                <div class="mk-card__stage">
                    <span class="mk-card__count">
                        {{ $count > 0 ? $count . ' ' . ($count === 1 ? 'modelo' : 'modelos') : 'Catálogo oficial' }}
                    </span>

                    <div class="mk-card__logo-wrap">
                        @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="Logo {{ $marca->nombre }}" class="mk-card__logo" loading="lazy" decoding="async">
                        @else
                        <span class="mk-card__fallback">{{ $marca->nombre }}</span>
                        @endif
                    </div>
                </div>

                <div class="mk-card__body">
                    <h2 class="mk-card__name">{{ $marca->nombre }}</h2>
                    <p class="mk-card__desc">{{ $marca->descripcion ?? 'Gama completa de vehículos nuevos con garantía oficial de fábrica.' }}</p>
                    <div class="mk-card__footer">
                        <span class="mk-card__cta">
                            <span>Ver catálogo</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- RESPALDO MSA --}}
<section class="mk-pillars">
    <div class="mk-pillars__inner">
        <div class="mk-pillar">
            <span class="mk-pillar__num">01</span>
            <h3 class="mk-pillar__title">Garantía Oficial de Fábrica</h3>
            <p class="mk-pillar__desc">Todas nuestras unidades 0 Km cuentan con respaldo directo del fabricante y documentación en regla.</p>
        </div>
        <div class="mk-pillar">
            <span class="mk-pillar__num">02</span>
            <h3 class="mk-pillar__title">Financiamiento &amp; Parte de Pago</h3>
            <p class="mk-pillar__desc">Evaluación crediticia rápida con los principales bancos y tasación profesional de tu vehículo actual.</p>
        </div>
        <div class="mk-pillar">
            <span class="mk-pillar__num">03</span>
            <h3 class="mk-pillar__title">Posventa y Repuestos Genuinos</h3>
            <p class="mk-pillar__desc">Talleres homologados, técnicos certificados y stock permanente de repuestos originales.</p>
        </div>
    </div>
</section>

@endsection
