@extends('layouts.app')
@section('title', $servicio->nombre . ' - Posventa Oficial MSA Automotriz')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}?v=40">
<link rel="stylesheet" href="{{ asset('css/servicio_detalle.css') }}?v=41">
@endsection

@section('content')
@php
    $heroImg = null;
    if ($servicio->imagen) {
        if (str_starts_with($servicio->imagen, 'http')) {
            $heroImg = $servicio->imagen;
        } elseif (file_exists(public_path($servicio->imagen))) {
            $heroImg = asset($servicio->imagen);
        } else {
            $heroImg = asset('storage/' . ltrim($servicio->imagen, '/'));
        }
    } elseif ($servicio->imagen_url) {
        $heroImg = $servicio->imagen_url;
    }
@endphp

{{-- HERO EDITORIAL SPLIT (Mantiene la imagen 3:2 completa sin recortar) --}}
<section class="srv-hero">
    <div class="srv-hero__inner">
        <div class="srv-hero__copy">
            <nav class="srv-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span>/</span>
                <a href="{{ route('servicios') }}">Posventa</a>
                <span>/</span>
                <span class="is-current">{{ $servicio->nombre }}</span>
            </nav>

            <span class="srv-hero__eyebrow">Servicio Posventa Oficial</span>
            <h1 class="srv-hero__title">{{ $servicio->nombre }}</h1>
            <p class="srv-hero__desc">
                {{ $servicio->descripcion ?? 'Nuestro equipo de técnicos certificados cuenta con herramientas especializadas, scanners computarizados y protocolos de fábrica para garantizar el máximo rendimiento y vida útil de tu vehículo.' }}
            </p>

            <div class="srv-hero__tags">
                <span class="srv-hero__tag">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Garantía Oficial
                </span>
                <span class="srv-hero__tag">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Repuestos Genuinos
                </span>
                <span class="srv-hero__tag">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Técnicos Certificados
                </span>
            </div>

            <div class="srv-hero__quick">
                <a href="#solicitarServicio" class="srv-hero__cta">
                    <span>Solicitar atención</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="https://wa.me/51966154210?text={{ urlencode('¡Hola! Deseo consultar sobre el servicio de posventa: ' . $servicio->nombre) }}"
                   target="_blank" rel="noopener"
                   class="srv-hero__wa">
                    WhatsApp Directo
                </a>
            </div>
        </div>

        <div class="srv-hero__media">
            <div class="srv-hero__frame">
                @if($heroImg)
                    <img src="{{ $heroImg }}" alt="{{ $servicio->nombre }} - MSA Automotriz" class="srv-hero__img" decoding="async">
                @else
                    <div class="srv-hero__placeholder">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.22 4.22l2.12 2.12M17.66 17.66l2.12 2.12M2 12h3M19 12h3M4.22 19.78l2.12-2.12M17.66 6.34l2.12-2.12"/></svg>
                        <span>{{ $servicio->nombre }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- CUERPO PRINCIPAL: BENEFICIOS + PROCESO + FORMULARIO --}}
<section class="srv-main" id="solicitarServicio">
    <div class="srv-main__inner">

        {{-- Columna Izquierda --}}
        <div class="srv-content">
            <div class="srv-block">
                <span class="srv-block__eyebrow">Respaldo de Fábrica</span>
                <h2 class="srv-block__title">¿Por qué atender tu vehículo con MSA?</h2>

                <div class="srv-benefits">
                    <div class="srv-benefit">
                        <div class="srv-benefit__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </div>
                        <div>
                            <h3 class="srv-benefit__title">Garantía de Servicio</h3>
                            <p class="srv-benefit__desc">Procedimientos homologados que mantienen vigente la garantía oficial de tu vehículo.</p>
                        </div>
                    </div>

                    <div class="srv-benefit">
                        <div class="srv-benefit__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                        </div>
                        <div>
                            <h3 class="srv-benefit__title">Repuestos 100% Genuinos</h3>
                            <p class="srv-benefit__desc">Piezas originales diseñadas específicamente para cada marca y modelo.</p>
                        </div>
                    </div>

                    <div class="srv-benefit">
                        <div class="srv-benefit__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                        </div>
                        <div>
                            <h3 class="srv-benefit__title">Diagnóstico Computarizado</h3>
                            <p class="srv-benefit__desc">Scanners oficiales y equipos técnicos de última generación.</p>
                        </div>
                    </div>

                    <div class="srv-benefit">
                        <div class="srv-benefit__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div>
                            <h3 class="srv-benefit__title">Entrega Puntual</h3>
                            <p class="srv-benefit__desc">Atención programada y cumplimiento estricto de plazos acordados.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Proceso en 3 pasos --}}
            <div class="srv-block">
                <span class="srv-block__eyebrow">Atención Simple y Rápida</span>
                <h2 class="srv-block__title">¿Cómo funciona tu atención?</h2>

                <div class="srv-steps">
                    <div class="srv-step">
                        <span class="srv-step__num">01</span>
                        <h3 class="srv-step__title">Envía tu solicitud</h3>
                        <p class="srv-step__desc">Completa el formulario con tus datos y el modelo o placa de tu vehículo.</p>
                    </div>
                    <div class="srv-step">
                        <span class="srv-step__num">02</span>
                        <h3 class="srv-step__title">Confirmación directa</h3>
                        <p class="srv-step__desc">Un asesor técnico te contacta para coordinar fecha, horario o cotización.</p>
                    </div>
                    <div class="srv-step">
                        <span class="srv-step__num">03</span>
                        <h3 class="srv-step__title">Atención en taller</h3>
                        <p class="srv-step__desc">Recibimos tu vehículo con diagnóstico certificado y entrega garantizada.</p>
                    </div>
                </div>
            </div>

            {{-- Compromiso MSA --}}
            <div class="srv-guarantee">
                <div class="srv-guarantee__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <div class="srv-guarantee__copy">
                    <strong>Compromiso MSA Automotriz:</strong> Todos nuestros procesos cumplen estrictamente los manuales técnicos oficiales en nuestras sedes de Cajamarca y el norte del Perú.
                </div>
            </div>
        </div>

        {{-- Columna Derecha: Formulario Sticky --}}
        <aside class="srv-form-card">
            <div class="srv-form-card__head">
                <span class="srv-form-card__eyebrow">Atención Inmediata</span>
                <h3 class="srv-form-card__title">Solicitar {{ $servicio->nombre }}</h3>
                <p class="srv-form-card__sub">Déjanos tus datos y un especialista posventa se pondrá en contacto contigo.</p>
            </div>

            @if(session('consulta_enviada'))
            <div class="srv-form__alert" role="status">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>¡Solicitud enviada con éxito! Un asesor técnico se comunicará contigo pronto.</span>
            </div>
            @endif

            <form method="POST" action="{{ route('servicios.consultar', $servicio->slug) }}" class="srv-form" novalidate>
                @csrf

                <div class="srv-field">
                    <label for="cs_nombre">Nombre completo <span>*</span></label>
                    <input type="text" id="cs_nombre" name="nombre" value="{{ old('nombre') }}" required placeholder="Tu nombre y apellido">
                    @error('nombre')<span class="srv-field__error">{{ $message }}</span>@enderror
                </div>

                <div class="srv-field-row">
                    <div class="srv-field">
                        <label for="cs_email">Correo electrónico <span>*</span></label>
                        <input type="email" id="cs_email" name="email" value="{{ old('email') }}" required placeholder="ejemplo@correo.com">
                        @error('email')<span class="srv-field__error">{{ $message }}</span>@enderror
                    </div>

                    <div class="srv-field">
                        <label for="cs_telefono">Teléfono / WhatsApp</label>
                        <input type="tel" id="cs_telefono" name="telefono" value="{{ old('telefono') }}" placeholder="999 999 999">
                    </div>
                </div>

                <div class="srv-field">
                    <label for="cs_vehiculo">Vehículo / Placa</label>
                    <input type="text" id="cs_vehiculo" name="vehiculo" value="{{ old('vehiculo') }}" placeholder="Ej: Chevrolet Tracker 2024 - ABC-123">
                </div>

                <div class="srv-field">
                    <label for="cs_mensaje">Detalle de tu consulta</label>
                    <textarea id="cs_mensaje" name="mensaje" rows="3" placeholder="Cuéntanos qué servicio necesitas o tu fecha preferida...">{{ old('mensaje') }}</textarea>
                </div>

                <button type="submit" class="srv-form__submit">
                    <span>Enviar solicitud</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </form>

            <div class="srv-form-card__divider"><span>o escríbenos directo</span></div>

            <a href="https://wa.me/51966154210?text={{ urlencode('¡Hola! Deseo consultar sobre el servicio de posventa: ' . $servicio->nombre) }}"
               target="_blank" rel="noopener"
               class="srv-form__wa">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                <span>Consultar por WhatsApp</span>
            </a>
        </aside>

    </div>
</section>

{{-- OTROS SERVICIOS DE POSVENTA --}}
@if($otrosServicios->isNotEmpty())
<section class="srv-others">
    <div class="srv-others__inner">
        <div class="srv-others__head">
            <div>
                <span class="srv-others__eyebrow">Red de Posventa Oficial</span>
                <h2 class="srv-others__title">Otros Servicios de Posventa</h2>
            </div>
            <a href="{{ route('servicios') }}" class="srv-others__all">
                <span>Ver todos</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="srv-others__grid">
            @foreach($otrosServicios as $otro)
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
            <a href="{{ route('servicios.show', $otro->slug) }}" class="srv-other-tile">
                @if($oImg)
                <img src="{{ $oImg }}" alt="{{ $otro->nombre }}" class="srv-other-tile__bg" loading="lazy" decoding="async">
                @endif
                <div class="srv-other-tile__overlay" aria-hidden="true"></div>
                <div class="srv-other-tile__top">
                    <span class="srv-other-tile__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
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
