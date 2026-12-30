@extends('layouts.app')
@section('title', $modelo->nombre . ' ' . $marca->nombre . ' - MSA Automotriz')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}?v=40">
<link rel="stylesheet" href="{{ asset('css/modelo_detalle.css') }}?v=61">
@endsection

@section('content')

@php
    $resolveImg = function (?string $path): ?string {
        if (! $path) return null;
        if (str_starts_with($path, 'http')) return $path;
        if (file_exists(public_path($path))) return asset($path);
        return asset('storage/' . ltrim($path, '/'));
    };

    $carImg = $resolveImg($modelo->imagen)
        ?? $resolveImg($marca->imagen_hero)
        ?? asset('img/localprueba.jpg');
@endphp

{{-- SHOWROOM SPLIT ABOVE-THE-FOLD --}}
<section class="md-hero">
    <div class="md-hero__inner">
        {{-- Escenario Visual del Vehículo --}}
        <div class="md-stage">
            <div class="md-stage__top">
                <nav class="md-breadcrumb" aria-label="Ruta de navegación">
                    <a href="{{ route('home') }}">Inicio</a>
                    <span>/</span>
                    <a href="{{ route('marcas.index') }}">Marcas</a>
                    <span>/</span>
                    <a href="{{ route('marcas.show', $marca->slug) }}">{{ $marca->nombre }}</a>
                    <span>/</span>
                    <span class="is-current">{{ $modelo->nombre }}</span>
                </nav>

                @if($modelo->tipo)
                <span class="md-stage__badge">{{ $modelo->tipo }}</span>
                @endif
            </div>

            <div class="md-stage__watermark" aria-hidden="true">{{ $marca->nombre }}</div>

            <div class="md-stage__pedestal">
                <img src="{{ $carImg }}"
                     alt="{{ $marca->nombre }} {{ $modelo->nombre }}"
                     class="md-stage__img"
                     fetchpriority="high"
                     decoding="async">
                <div class="md-stage__shadow" aria-hidden="true"></div>
            </div>
        </div>

        {{-- Panel Editorial de Ficha y Cotización --}}
        <aside class="md-panel">
            <span class="md-panel__eyebrow">
                {{ $marca->nombre }}@if($modelo->tipo) &middot; {{ $modelo->tipo }}@endif
            </span>

            <h1 class="md-panel__title">{{ $modelo->nombre }}</h1>

            <p class="md-panel__desc">
                {{ $modelo->descripcion ?? 'Confort, seguridad y tecnología de fábrica con el respaldo oficial de MSA Automotriz.' }}
            </p>

            <div class="md-price-box">
                @if($modelo->precio_dolares || $modelo->precio)
                    <span class="md-price-box__label">Precio referencial desde</span>
                    <div class="md-price-box__row">
                        @if($modelo->precio_dolares)
                            <strong class="md-price-box__main">US$ {{ number_format($modelo->precio_dolares, 0, '.', ',') }}</strong>
                            @if($modelo->precio)
                            <span class="md-price-box__alt">ó S/ {{ number_format($modelo->precio, 0, '.', ',') }}</span>
                            @endif
                        @else
                            <strong class="md-price-box__main">S/ {{ number_format($modelo->precio, 0, '.', ',') }}</strong>
                        @endif
                    </div>
                @else
                    <span class="md-price-box__label">Disponibilidad inmediata</span>
                    <div class="md-price-box__ask">Consulta precio y promociones vigentes con un asesor.</div>
                @endif
            </div>

            <div class="md-actions">
                <a href="{{ route('contacto') }}?marca={{ $marca->slug }}&modelo={{ urlencode($modelo->nombre) }}" class="md-btn md-btn--primary">
                    <span>Solicitar cotización</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>

                <a href="https://wa.me/51966154210?text={{ urlencode('¡Hola! Deseo cotizar el modelo ' . $marca->nombre . ' ' . $modelo->nombre . ' en MSA Automotriz.') }}"
                   target="_blank" rel="noopener"
                   class="md-btn md-btn--wa">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                    <span>Consultar por WhatsApp</span>
                </a>
            </div>

            <ul class="md-checks">
                <li>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Garantía oficial directa de fábrica</span>
                </li>
                <li>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Financiamiento bancario y parte de pago</span>
                </li>
                <li>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Unidades disponibles para entrega inmediata</span>
                </li>
            </ul>
        </aside>
    </div>
</section>

{{-- BARRA ARQUITECTÓNICA DE FICHA RÁPIDA --}}
<section class="md-specs-bar">
    <div class="md-specs-bar__inner">
        <div class="md-spec">
            <span>Marca Oficial</span>
            <strong>{{ $marca->nombre }}</strong>
        </div>
        <div class="md-spec">
            <span>Modelo</span>
            <strong>{{ $modelo->nombre }}</strong>
        </div>
        @if($modelo->tipo)
        <div class="md-spec">
            <span>Categoría</span>
            <strong>{{ $modelo->tipo }}</strong>
        </div>
        @endif
        <div class="md-spec">
            <span>Condición</span>
            <strong>0 Km &middot; Garantía de fábrica</strong>
        </div>
    </div>
</section>

{{-- VERSIONES DISPONIBLES --}}
@if($modelo->versiones->isNotEmpty())
<section class="versiones-section">
    <div class="versiones-container">
        <div class="versiones-head">
            <span class="versiones-eyebrow">Configuraciones</span>
            <h2>Versiones disponibles</h2>
            <p>Selecciona una versión para revisar su equipamiento y precio referencial.</p>
        </div>

        <div class="versiones-tabs">
            @foreach($modelo->versiones as $i => $version)
            <button type="button" class="version-tab {{ $i === 0 ? 'active' : '' }}" data-tab="version-{{ $version->id }}">
                {{ $version->nombre }}
            </button>
            @endforeach
        </div>

        @foreach($modelo->versiones as $i => $version)
        @php
            $vImg = $resolveImg($version->imagen) ?? $carImg;
        @endphp
        <div class="version-panel {{ $i === 0 ? 'active' : '' }}" id="version-{{ $version->id }}">
            <div class="version-panel__media">
                <img src="{{ $vImg }}" alt="{{ $modelo->nombre }} {{ $version->nombre }}" class="version-panel__img" loading="lazy">
            </div>
            <div class="version-panel__info">
                <span class="version-panel__tag">{{ $marca->nombre }}</span>
                <h3 class="version-panel__name">{{ $modelo->nombre }} &mdash; {{ $version->nombre }}</h3>
                @if($version->descripcion)
                @php $items = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $version->descripcion))); @endphp
                <ul class="version-panel__features">
                    @foreach($items as $item)
                    <li>{{ $item }}</li>
                    @endforeach
                </ul>
                @endif
                @if($version->precio || $version->precio_dolares)
                <div class="version-panel__prices">
                    @if($version->precio_dolares)
                    <strong>US$ {{ number_format($version->precio_dolares, 0, '.', ',') }}</strong>
                        @if($version->precio)
                        <span>ó S/ {{ number_format($version->precio, 0, '.', ',') }}</span>
                        @endif
                    @else
                    <strong>S/ {{ number_format($version->precio, 0, '.', ',') }}</strong>
                    @endif
                </div>
                @endif
                <a href="{{ route('contacto') }}?marca={{ $marca->slug }}&modelo={{ urlencode($modelo->nombre . ' ' . $version->nombre) }}" class="version-panel__btn">
                    <span>Cotizar esta versión</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

@endsection

@section('scripts')
<script src="{{ asset('js/modelo_detalle.js') }}?v=30"></script>
@endsection
