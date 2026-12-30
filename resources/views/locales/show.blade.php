@extends('layouts.app')
@section('title', $local->nombre . ' - Sedes Oficiales MSA Automotriz')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}?v=40">
<link rel="stylesheet" href="{{ asset('css/servicio_detalle.css') }}?v=41">
<link rel="stylesheet" href="{{ asset('css/local_detalle.css') }}?v=30">
@endsection

@section('content')
@php
    $locImg = null;
    if ($local->imagen) {
        if (str_starts_with($local->imagen, 'http')) {
            $locImg = $local->imagen;
        } elseif (file_exists(public_path($local->imagen))) {
            $locImg = asset($local->imagen);
        } else {
            $locImg = asset('storage/' . ltrim($local->imagen, '/'));
        }
    } elseif ($local->imagen_url) {
        $locImg = $local->imagen_url;
    }

    $locHorario = $local->horario ?: 'Lun - Vie: 8:00am - 7:00pm | Sáb: 8:00am - 5:00pm';
    $waDigits = $local->whatsapp ? preg_replace('/\D/', '', $local->whatsapp) : '51966154210';
    $telDisplay = $local->telefono ?: '+51 966 154 210';
    $telDigits = preg_replace('/\D/', '', $telDisplay);
@endphp

{{-- HERO EDITORIAL SPLIT DE SEDE --}}
<section class="srv-hero">
    <div class="srv-hero__inner">
        <div class="srv-hero__copy">
            <nav class="srv-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span>/</span>
                <a href="{{ route('locales') }}">Sedes</a>
                <span>/</span>
                <span class="is-current">{{ $local->nombre }}</span>
            </nav>

            <span class="srv-hero__eyebrow">Sede Oficial &middot; {{ $local->ciudad }}</span>
            <h1 class="srv-hero__title">{{ $local->nombre }}</h1>
            @if($local->direccion)
            <p class="srv-hero__desc">{{ $local->direccion }}</p>
            @endif

            <div class="srv-hero__tags">
                <span class="srv-hero__tag">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    {{ $locHorario }}
                </span>
            </div>

            <div class="srv-hero__quick">
                @if($local->mapa_public_url)
                <a href="{{ $local->mapa_public_url }}" target="_blank" rel="noopener" class="srv-hero__cta">
                    <span>Cómo llegar (Maps)</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                @endif
                <a href="https://wa.me/{{ $waDigits }}?text={{ urlencode('¡Hola! Me comunico para consultar sobre la sede ' . $local->nombre) }}"
                   target="_blank" rel="noopener"
                   class="srv-hero__wa">
                    WhatsApp Directo
                </a>
            </div>
        </div>

        <div class="srv-hero__media">
            <div class="srv-hero__frame">
                @if($locImg)
                    <img src="{{ $locImg }}" alt="{{ $local->nombre }} - MSA Automotriz" class="srv-hero__img" decoding="async">
                @else
                    <div class="srv-hero__placeholder"><span>{{ $local->nombre }}</span></div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- CUERPO: DETALLES + MAPA + TARJETA DE CONTACTO --}}
<section class="srv-main">
    <div class="srv-main__inner">

        <div class="srv-content">
            <div class="srv-block">
                <span class="srv-block__eyebrow">Información Oficial</span>
                <h2 class="srv-block__title">Datos de atención y ubicación</h2>

                <div class="srv-benefits">
                    @if($local->direccion)
                    <div class="srv-benefit">
                        <div class="srv-benefit__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <h3 class="srv-benefit__title">Dirección</h3>
                            <p class="srv-benefit__desc">{{ $local->direccion }}, {{ $local->ciudad }}</p>
                        </div>
                    </div>
                    @endif

                    <div class="srv-benefit">
                        <div class="srv-benefit__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div>
                            <h3 class="srv-benefit__title">Horario de atención</h3>
                            <p class="srv-benefit__desc">{{ $locHorario }}</p>
                        </div>
                    </div>

                    <div class="srv-benefit">
                        <div class="srv-benefit__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </div>
                        <div>
                            <h3 class="srv-benefit__title">Central telefónica</h3>
                            <p class="srv-benefit__desc"><a href="tel:{{ $telDigits }}">{{ $telDisplay }}</a></p>
                        </div>
                    </div>

                    <div class="srv-benefit">
                        <div class="srv-benefit__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div>
                            <h3 class="srv-benefit__title">Correo electrónico</h3>
                            <p class="srv-benefit__desc"><a href="mailto:{{ $local->email ?: 'contacto@msaautomotriz.com' }}">{{ $local->email ?: 'contacto@msaautomotriz.com' }}</a></p>
                        </div>
                    </div>
                </div>
            </div>

            @if($local->mapa_src)
            <div class="srv-block">
                <span class="srv-block__eyebrow">Google Maps</span>
                <h2 class="srv-block__title">Cómo llegar a esta sede</h2>

                <div class="loc-detail-map">
                    <iframe src="{{ $local->mapa_src }}" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Ubicación de {{ $local->nombre }}"></iframe>
                    @if($local->mapa_public_url)
                    <div class="loc-detail-map__bar">
                        <a href="{{ $local->mapa_public_url }}" target="_blank" rel="noopener" class="loc-detail-map__btn">
                            <span>Abrir ruta en Google Maps</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        {{-- Tarjeta Sticky de Canales de Contacto --}}
        <aside class="srv-form-card">
            <div class="srv-form-card__head">
                <span class="srv-form-card__eyebrow">Atención Rápida</span>
                <h3 class="srv-form-card__title">Contactar a esta sede</h3>
                <p class="srv-form-card__sub">Elige tu canal preferido para ventas, financiamiento, test drive o citas de taller.</p>
            </div>

            <div class="loc-cta-stack">
                <a href="https://wa.me/{{ $waDigits }}?text={{ urlencode('Hola, me comunico para consultar sobre la sede ' . $local->nombre) }}"
                   target="_blank" rel="noopener"
                   class="srv-form__wa">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                    <span>Escribir por WhatsApp</span>
                </a>

                <a href="tel:{{ $telDigits }}" class="loc-cta-btn loc-cta-btn--dark">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>Llamar {{ $telDisplay }}</span>
                </a>

                <a href="{{ route('contacto') }}?sede={{ urlencode($local->nombre) }}" class="srv-form__submit">
                    <span>Ir al formulario de contacto</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </aside>

    </div>
</section>

{{-- OTRAS SEDES --}}
@if($otrosLocales->isNotEmpty())
<section class="srv-others">
    <div class="srv-others__inner">
        <div class="srv-others__head">
            <div>
                <span class="srv-others__eyebrow">Presencia Regional</span>
                <h2 class="srv-others__title">Otras Sedes MSA</h2>
            </div>
            <a href="{{ route('locales') }}" class="srv-others__all">
                <span>Ver todas</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="srv-others__grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
            @foreach($otrosLocales as $otro)
            @php
                $oImg = null;
                if ($otro->imagen) {
                    if (str_starts_with($otro->imagen, 'http')) {
                        $oImg = $otro->imagen;
                    } elseif (file_exists(public_path($otro->imagen))) {
                        $oImg = asset($otro->imagen);
                    } else {
                        $oImg = asset('storage/' . ltrim($otro->imagen, '/'));
                    }
                }
            @endphp
            <a href="{{ route('locales.show', $otro->id) }}" class="srv-other-tile">
                @if($oImg)
                <img src="{{ $oImg }}" alt="{{ $otro->nombre }}" class="srv-other-tile__bg" loading="lazy" decoding="async">
                @endif
                <div class="srv-other-tile__overlay" aria-hidden="true"></div>
                <div class="srv-other-tile__top">
                    <span class="srv-other-tile__num">{{ $otro->ciudad }}</span>
                    <span class="srv-other-tile__arrow" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 17L17 7M7 7h10v10"/></svg>
                    </span>
                </div>
                <div class="srv-other-tile__bottom">
                    <h3 class="srv-other-tile__title">{{ $otro->nombre }}</h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
