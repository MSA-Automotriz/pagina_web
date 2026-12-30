@extends('layouts.app')
@section('title', 'Seminuevos Certificados - MSA Automotriz')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}?v=40">
<link rel="stylesheet" href="{{ asset('css/seminuevos.css') }}?v=40">
@endsection

@section('content')

{{-- HERO EDITORIAL SPLIT DE SEMINUEVOS --}}
<section class="sn-hero">
    <div class="sn-hero__inner">
        <div class="sn-hero__copy">
            <nav class="sn-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span>/</span>
                <span class="is-current">Seminuevos</span>
            </nav>

            <span class="sn-hero__eyebrow">Seminuevos Certificados MSA</span>
            <h1 class="sn-hero__title">Vehículos Garantizados</h1>
            <p class="sn-hero__desc">
                Unidades rigurosamente inspeccionadas en 100 puntos mecánicos y estéticos, con documentación al día y listas para entrega inmediata.
            </p>

            <div class="sn-hero__actions">
                <a href="{{ route('contacto') }}?asunto={{ urlencode('Consulta Seminuevos Certificados') }}" class="sn-hero__btn sn-hero__btn--primary">
                    <span>Consultar stock</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="https://wa.me/51966154210?text={{ urlencode('¡Hola! Deseo información sobre los vehículos seminuevos certificados disponibles en MSA Automotriz.') }}"
                   target="_blank" rel="noopener"
                   class="sn-hero__btn sn-hero__btn--ghost">
                    WhatsApp Directo
                </a>
            </div>
        </div>

        <div class="sn-hero__media">
            <div class="sn-hero__frame">
                <img src="{{ asset('img/seminuevos/baner_semi.jpg') }}" alt="Seminuevos Certificados MSA Automotriz" class="sn-hero__img" decoding="async">
                <span class="sn-hero__badge">
                    <span class="sn-hero__badge-dot"></span>
                    Inspección 100 Puntos
                </span>
            </div>
        </div>
    </div>
</section>

{{-- PILARES DE CONFIANZA --}}
<section class="sn-trust">
    <div class="sn-trust__inner">
        <div class="sn-trust__card">
            <div class="sn-trust__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <div>
                <h2 class="sn-trust__title">Garantía Mecánica</h2>
                <p class="sn-trust__desc">Respaldo oficial de MSA Automotriz</p>
            </div>
        </div>

        <div class="sn-trust__card">
            <div class="sn-trust__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <div>
                <h2 class="sn-trust__title">Inspección 100 Puntos</h2>
                <p class="sn-trust__desc">Revisión estética y computarizada</p>
            </div>
        </div>

        <div class="sn-trust__card">
            <div class="sn-trust__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <div>
                <h2 class="sn-trust__title">Papeles en Regla</h2>
                <p class="sn-trust__desc">Sin gravámenes ni multas pendientes</p>
            </div>
        </div>

        <div class="sn-trust__card">
            <div class="sn-trust__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 16V4m0 0L3 8m4-4l4 4m6 4v12m0 0l4-4m-4 4l-4-4"/></svg>
            </div>
            <div>
                <h2 class="sn-trust__title">Recibimos tu Auto</h2>
                <p class="sn-trust__desc">Tasación como parte de pago</p>
            </div>
        </div>
    </div>
</section>

{{-- CATÁLOGO DE SEMINUEVOS --}}
<section class="sn-catalog">
    <div class="sn-catalog__inner">
        @if($seminuevos->isNotEmpty())
            <div class="sn-catalog__head">
                <div>
                    <span class="sn-catalog__eyebrow">Stock Certificado</span>
                    <h2 class="sn-catalog__title">Unidades Disponibles</h2>
                </div>
                <span class="sn-catalog__count">{{ $seminuevos->count() }} {{ $seminuevos->count() === 1 ? 'unidad' : 'unidades' }}</span>
            </div>

            <div class="sn-grid">
                @foreach($seminuevos as $seminuevo)
                @php
                    $imgUrl = $seminuevo->imagen_url;
                @endphp
                <a href="{{ route('seminuevos.show', $seminuevo->slug) }}" class="sn-card">
                    <div class="sn-card__media">
                        <span class="sn-card__badge">Certificado MSA</span>
                        @if($imgUrl)
                            <img src="{{ $imgUrl }}" alt="{{ $seminuevo->nombre }}" class="sn-card__img" loading="lazy" decoding="async">
                        @else
                            <div class="sn-card__placeholder">
                                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9C2.1 11 2 11.5 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
                            </div>
                        @endif
                    </div>

                    <div class="sn-card__body">
                        <h3 class="sn-card__title">{{ $seminuevo->nombre }}</h3>

                        <div class="sn-card__pricing">
                            @if($seminuevo->precio_dolares || $seminuevo->precio)
                                <span class="sn-card__price-label">Precio</span>
                                <div class="sn-card__price-row">
                                    @if($seminuevo->precio_dolares)
                                        <strong class="sn-card__price-main">US$ {{ number_format($seminuevo->precio_dolares, 0, '.', ',') }}</strong>
                                        @if($seminuevo->precio)
                                        <span class="sn-card__price-alt">ó S/ {{ number_format($seminuevo->precio, 0, '.', ',') }}</span>
                                        @endif
                                    @else
                                        <strong class="sn-card__price-main">S/ {{ number_format($seminuevo->precio, 0, '.', ',') }}</strong>
                                    @endif
                                </div>
                            @else
                                <span class="sn-card__price-ask">Consultar precio</span>
                            @endif
                        </div>

                        <div class="sn-card__footer">
                            <span class="sn-card__cta">
                                <span>Ver vehículo</span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        @else
            <div class="sn-empty">
                <div class="sn-empty__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9C2.1 11 2 11.5 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
                </div>
                <span class="sn-empty__eyebrow">Renovación de Stock</span>
                <h2 class="sn-empty__title">Próximamente nuevas unidades certificadas</h2>
                <p class="sn-empty__desc">
                    En este momento estamos renovando nuestro inventario de seminuevos. Escríbenos para conocer las unidades en proceso de certificación o explora nuestro catálogo 0 Km.
                </p>
                <div class="sn-empty__actions">
                    <a href="https://wa.me/51966154210?text={{ urlencode('¡Hola! Quisiera consultar por próximas unidades de seminuevos certificados en MSA Automotriz.') }}"
                       target="_blank" rel="noopener"
                       class="sn-empty__btn sn-empty__btn--wa">
                        Consultar próximas unidades
                    </a>
                    <a href="{{ route('marcas.index') }}" class="sn-empty__btn sn-empty__btn--dark">
                        <span>Explorar vehículos 0 Km</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
