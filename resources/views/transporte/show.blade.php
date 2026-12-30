@extends('layouts.app')
@section('title', $servicio->nombre . ' - Soluciones Corporativas B2B MSA Automotriz')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}?v=40">
<link rel="stylesheet" href="{{ asset('css/servicio_detalle.css') }}?v=41">
@endsection

@section('content')
@php
    $isTransporte = $servicio->slug === 'transporte';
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

    $heroTags = $isTransporte
        ? ['Cobertura Regional', 'Monitoreo GPS 24/7', 'Seguro de Carga']
        : ['Flotas 0 Km', 'Mantenimiento Incluido', '100% Deducible'];
@endphp

{{-- HERO EDITORIAL SPLIT B2B --}}
<section class="srv-hero">
    <div class="srv-hero__inner">
        <div class="srv-hero__copy">
            <nav class="srv-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span>/</span>
                <span>Empresas</span>
                <span>/</span>
                <span class="is-current">{{ $servicio->nombre }}</span>
            </nav>

            <span class="srv-hero__eyebrow">Solución B2B Corporativa</span>
            <h1 class="srv-hero__title">{{ $servicio->nombre }}</h1>
            <p class="srv-hero__desc">
                {{ $servicio->descripcion ?? ($isTransporte
                    ? 'Logística y traslado seguro de vehículos con cigüeñas y grúas homologadas, monitoreo satelital y cobertura regional.'
                    : 'Flotas de vehículos 0 Km a medida para empresas y proyectos con mantenimiento oficial incluido y soporte integral.') }}
            </p>

            <div class="srv-hero__tags">
                @foreach($heroTags as $tag)
                <span class="srv-hero__tag">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ $tag }}
                </span>
                @endforeach
            </div>

            <div class="srv-hero__quick">
                <a href="#cotizarB2B" class="srv-hero__cta">
                    <span>Solicitar cotización B2B</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="https://wa.me/51966154210?text={{ urlencode('¡Hola! Deseo cotizar soluciones B2B de ' . $servicio->nombre . ' para mi empresa.') }}"
                   target="_blank" rel="noopener"
                   class="srv-hero__wa">
                    WhatsApp Empresas
                </a>
            </div>
        </div>

        <div class="srv-hero__media">
            <div class="srv-hero__frame">
                @if($heroImg)
                    <img src="{{ $heroImg }}" alt="{{ $servicio->nombre }} - MSA Automotriz" class="srv-hero__img" decoding="async">
                @else
                    <div class="srv-hero__placeholder">
                        <span>{{ $servicio->nombre }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- CUERPO PRINCIPAL B2B --}}
<section class="srv-main" id="cotizarB2B">
    <div class="srv-main__inner">

        {{-- Columna Izquierda: Beneficios + Proceso + Compromiso --}}
        <div class="srv-content">
            <div class="srv-block">
                <span class="srv-block__eyebrow">Logística &amp; Flotas Empresariales</span>
                <h2 class="srv-block__title">Beneficios de nuestro servicio de {{ $servicio->nombre }}</h2>

                <div class="srv-benefits">
                    @if($isTransporte)
                        <div class="srv-benefit">
                            <div class="srv-benefit__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                            </div>
                            <div>
                                <h3 class="srv-benefit__title">Cobertura Nacional</h3>
                                <p class="srv-benefit__desc">Traslados punto a punto con cigüeñas y grúas oficiales homologadas.</p>
                            </div>
                        </div>

                        <div class="srv-benefit">
                            <div class="srv-benefit__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                            </div>
                            <div>
                                <h3 class="srv-benefit__title">Monitoreo GPS 24/7</h3>
                                <p class="srv-benefit__desc">Trazabilidad y seguimiento satelital continuo durante todo el trayecto.</p>
                            </div>
                        </div>

                        <div class="srv-benefit">
                            <div class="srv-benefit__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            </div>
                            <div>
                                <h3 class="srv-benefit__title">Seguro Integral de Carga</h3>
                                <p class="srv-benefit__desc">Pólizas de cobertura total contra todo riesgo para cada unidad trasladada.</p>
                            </div>
                        </div>

                        <div class="srv-benefit">
                            <div class="srv-benefit__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>
                            </div>
                            <div>
                                <h3 class="srv-benefit__title">Conductores Certificados</h3>
                                <p class="srv-benefit__desc">Personal capacitado y homologado para operaciones mineras e industriales.</p>
                            </div>
                        </div>
                    @else
                        <div class="srv-benefit">
                            <div class="srv-benefit__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1 .4-1 1v7c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/></svg>
                            </div>
                            <div>
                                <h3 class="srv-benefit__title">Flotas 0 Km a Medida</h3>
                                <p class="srv-benefit__desc">Unidades nuevas configuradas con equipamiento técnico según tus proyectos.</p>
                            </div>
                        </div>

                        <div class="srv-benefit">
                            <div class="srv-benefit__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                            </div>
                            <div>
                                <h3 class="srv-benefit__title">Mantenimiento Oficial Incluido</h3>
                                <p class="srv-benefit__desc">Atención técnica preventiva y repuestos legítimos en talleres oficiales MSA.</p>
                            </div>
                        </div>

                        <div class="srv-benefit">
                            <div class="srv-benefit__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            </div>
                            <div>
                                <h3 class="srv-benefit__title">100% Deducible Tributario</h3>
                                <p class="srv-benefit__desc">Optimiza el flujo de caja registrando el canon como gasto operativo (OPEX).</p>
                            </div>
                        </div>

                        <div class="srv-benefit">
                            <div class="srv-benefit__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 4v6h-6"/><path d="M1 20v-6h6"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
                            </div>
                            <div>
                                <h3 class="srv-benefit__title">Continuidad &amp; Reemplazo</h3>
                                <p class="srv-benefit__desc">Disponibilidad de unidades de soporte para que tus operaciones nunca paren.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Proceso B2B en 3 pasos --}}
            <div class="srv-block">
                <span class="srv-block__eyebrow">Gestión Corporativa Ágil</span>
                <h2 class="srv-block__title">¿Cómo implementamos tu operación?</h2>

                <div class="srv-steps">
                    <div class="srv-step">
                        <span class="srv-step__num">01</span>
                        <h3 class="srv-step__title">Relevamiento técnico</h3>
                        <p class="srv-step__desc">Analizamos rutas, tipo de unidades, equipamiento y plazos de tu proyecto.</p>
                    </div>
                    <div class="srv-step">
                        <span class="srv-step__num">02</span>
                        <h3 class="srv-step__title">Propuesta a medida</h3>
                        <p class="srv-step__desc">Presentamos tarifas claras y condiciones flexibles adaptadas a tu operación.</p>
                    </div>
                    <div class="srv-step">
                        <span class="srv-step__num">03</span>
                        <h3 class="srv-step__title">Puesta en marcha</h3>
                        <p class="srv-step__desc">Entrega oportuna con soporte técnico continuo y ejecutivo dedicado.</p>
                    </div>
                </div>
            </div>

            {{-- Compromiso Corporativo --}}
            <div class="srv-guarantee">
                <div class="srv-guarantee__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <div class="srv-guarantee__copy">
                    <strong>Respaldo Corporativo MSA Automotriz:</strong> Diseñamos contratos flexibles a mediano y largo plazo con atención personalizada para empresas, minería y proyectos de la región.
                </div>
            </div>
        </div>

        {{-- Columna Derecha: Formulario Sticky B2B --}}
        <aside class="srv-form-card">
            <div class="srv-form-card__head">
                <span class="srv-form-card__eyebrow">Atención Corporativa B2B</span>
                <h3 class="srv-form-card__title">Solicitar Cotización</h3>
                <p class="srv-form-card__sub">Ingresa tus datos o los de tu empresa y un ejecutivo especializado te enviará una propuesta a medida.</p>
            </div>

            @if(session('consulta_enviada'))
            <div class="srv-form__alert" role="status">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>¡Cotización solicitada con éxito! Un ejecutivo B2B se comunicará contigo a la brevedad.</span>
            </div>
            @endif

            <form method="POST" action="{{ route('transporte-renting.consultar', $servicio->slug) }}" class="srv-form" novalidate>
                @csrf

                <div class="srv-field">
                    <label for="tr_nombre">Nombre y Apellido <span>*</span></label>
                    <input type="text" id="tr_nombre" name="nombre" value="{{ old('nombre') }}" required placeholder="Persona de contacto">
                    @error('nombre')<span class="srv-field__error">{{ $message }}</span>@enderror
                </div>

                <div class="srv-field-row">
                    <div class="srv-field">
                        <label for="tr_email">Correo Corporativo <span>*</span></label>
                        <input type="email" id="tr_email" name="email" value="{{ old('email') }}" required placeholder="ejemplo@empresa.com">
                        @error('email')<span class="srv-field__error">{{ $message }}</span>@enderror
                    </div>

                    <div class="srv-field">
                        <label for="tr_telefono">Teléfono / WhatsApp</label>
                        <input type="tel" id="tr_telefono" name="telefono" value="{{ old('telefono') }}" placeholder="+51 987 654 321">
                        @error('telefono')<span class="srv-field__error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="srv-field">
                    <label for="tr_empresa">Empresa / Razón Social</label>
                    <input type="text" id="tr_empresa" name="empresa" value="{{ old('empresa') }}" placeholder="Nombre de tu empresa o RUC">
                    @error('empresa')<span class="srv-field__error">{{ $message }}</span>@enderror
                </div>

                <div class="srv-field">
                    <label for="tr_mensaje">Requerimiento o Cantidad de Unidades</label>
                    <textarea id="tr_mensaje" name="mensaje" rows="3" placeholder="Detalla tipo de vehículos, rutas, tiempo estimado del contrato...">{{ old('mensaje') }}</textarea>
                    @error('mensaje')<span class="srv-field__error">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="srv-form__submit">
                    <span>Enviar Cotización B2B</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </form>

            <div class="srv-form-card__divider"><span>o escríbenos directo</span></div>

            <a href="https://wa.me/51966154210?text={{ urlencode('¡Hola! Deseo cotizar soluciones B2B de ' . $servicio->nombre . ' para mi empresa.') }}"
               target="_blank" rel="noopener"
               class="srv-form__wa">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                <span>Consultar por WhatsApp</span>
            </a>
        </aside>

    </div>
</section>

@endsection
