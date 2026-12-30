@extends('layouts.app')
@section('title', 'Quiénes Somos - MSA Automotriz')
@section('hide_prefooter', true)

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}?v=40">
<link rel="stylesheet" href="{{ asset('css/nosotros.css') }}?v=35">
@endsection

@section('content')

{{-- HERO SPLIT DE QUIÉNES SOMOS (IMAGEN COMPLETA DEL EQUIPO) --}}
<section class="nosotros-hero">
    <div class="nosotros-hero__inner">
        <div class="nosotros-hero__content">
            <nav class="nosotros-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span>/</span>
                <span class="is-current">Quiénes Somos</span>
            </nav>

            <span class="nosotros-hero__badge">Trayectoria &amp; Excelencia</span>
            <h1 class="nosotros-hero__title">QUIÉNES SOMOS</h1>
            <p class="nosotros-hero__desc">Más de 19 años siendo el concesionario multimarca líder de confianza en Cajamarca y el norte del Perú.</p>

            <div class="nosotros-hero__features">
                <div class="nosotros-hero__feat">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>8 Marcas Oficiales</span>
                </div>
                <div class="nosotros-hero__feat">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Talleres Homologados</span>
                </div>
                <div class="nosotros-hero__feat">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Entrega Inmediata</span>
                </div>
            </div>
        </div>

        <div class="nosotros-hero__media">
            <div class="nosotros-hero__img-container">
                <img src="{{ asset('img/foto_equipo.jfif') }}" alt="Equipo Humano MSA Automotriz" class="nosotros-hero__img">
                <div class="nosotros-hero__caption">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Equipo MSA Automotriz</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECCIÓN HISTORIA / NUESTRA TRAYECTORIA (CON FOTO REAL SEDE CAJAMARCA) --}}
<section class="nosotros-historia">
    <div class="nosotros-historia__inner">
        <div class="nosotros-historia__texto">
            <span class="nosotros-eyebrow">Nuestra Trayectoria</span>
            <h2 class="nosotros-historia__title">Más de <span>19 años</span> moviendo el progreso de la región</h2>
            <p class="nosotros-historia__text">
                MSA Automotriz nació en Cajamarca con una visión sólida: ofrecer a familias, emprendedores y grandes corporaciones el acceso a vehículos de la más alta calidad, respaldados por una atención honesta, transparente y cercana.
            </p>
            <p class="nosotros-historia__text">
                Hoy representamos con orgullo a 8 marcas automotrices de renombre internacional — autos, SUV, camionetas, motos y transporte pesado — con sedes estratégicas equipadas con talleres de tecnología de punta y stock para entrega inmediata.
            </p>

            <div class="nosotros-historia__highlights">
                <div class="historia-pill">
                    <strong>Respaldo Oficial</strong>
                    <span>Garantía directa de fábrica</span>
                </div>
                <div class="historia-pill">
                    <strong>Cobertura Regional</strong>
                    <span>Presencia en Cajamarca y Lima</span>
                </div>
            </div>
        </div>

        <div class="nosotros-historia__media">
            <div class="nosotros-historia__frame">
                <img src="{{ asset('img/locales/Cajamarca.png') }}" alt="Sede Principal Cajamarca - MSA Automotriz" class="nosotros-historia__img" loading="lazy" decoding="async">
                <div class="nosotros-historia__frame-fade" aria-hidden="true"></div>
                <div class="nosotros-historia__badge">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>Sede Principal &middot; Cajamarca</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ESTADÍSTICAS CLAVE --}}
<section class="nosotros-stats" aria-label="Cifras de MSA Automotriz">
    <div class="nosotros-stats__inner">
        <div class="stat-card">
            <span class="stat-card__num">+19</span>
            <span class="stat-card__label">Años de experiencia</span>
        </div>
        <div class="stat-card">
            <span class="stat-card__num">8</span>
            <span class="stat-card__label">Marcas oficiales</span>
        </div>
        <div class="stat-card">
            <span class="stat-card__num">+25,000</span>
            <span class="stat-card__label">Clientes satisfechos</span>
        </div>
        <div class="stat-card">
            <span class="stat-card__num">3</span>
            <span class="stat-card__label">Sedes comerciales</span>
        </div>
    </div>
</section>

{{-- MISIÓN Y VISIÓN --}}
<section class="nosotros-mv-section">
    <div class="nosotros-mv__inner">
        <div class="nosotros-mv__head">
            <span class="nosotros-eyebrow">Propósito Corporativo</span>
            <h2 class="nosotros-section-title">Misión &amp; Visión</h2>
        </div>

        <div class="nosotros-mv">
            <article class="mv-card mv-card--primary">
                <div class="mv-card__top">
                    <div class="mv-card__icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                    </div>
                    <span class="mv-card__tag">01 &middot; Propósito</span>
                </div>
                <h3 class="mv-card__title">Nuestra Misión</h3>
                <p class="mv-card__text">Brindar a nuestros clientes soluciones integrales de movilidad a través de vehículos de primer nivel y servicios posventa certificados, superando expectativas con honestidad, innovación y calidad humana.</p>
            </article>

            <article class="mv-card mv-card--dark">
                <div class="mv-card__top">
                    <div class="mv-card__icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </div>
                    <span class="mv-card__tag">02 &middot; Futuro</span>
                </div>
                <h3 class="mv-card__title">Nuestra Visión</h3>
                <p class="mv-card__text">Consolidarnos como el grupo automotriz de mayor confianza y vanguardia del norte del país, reconocidos por nuestro portafolio multimarcas, digitalización y excelencia en servicio posventa.</p>
            </article>
        </div>
    </div>
</section>

{{-- VALORES --}}
<section class="nosotros-valores">
    <div class="nosotros-valores__inner">
        <div class="nosotros-valores__header">
            <span class="nosotros-eyebrow">Pilares Fundamentales</span>
            <h2 class="nosotros-section-title">Nuestros Valores</h2>
            <p class="nosotros-valores__sub">Los principios éticos que guían cada asesoría comercial y servicio técnico que entregamos.</p>
        </div>

        <div class="valores-grid">
            <article class="valor-card">
                <div class="valor-card__head">
                    <div class="valor-card__icon">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <span class="valor-card__num">01</span>
                </div>
                <h3 class="valor-card__title">Honestidad</h3>
                <p class="valor-card__desc">Transparencia absoluta en precios, especificaciones y diagnósticos mecánicos.</p>
            </article>

            <article class="valor-card">
                <div class="valor-card__head">
                    <div class="valor-card__icon">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <span class="valor-card__num">02</span>
                </div>
                <h3 class="valor-card__title">Excelencia</h3>
                <p class="valor-card__desc">Estándares rigurosos de calidad en cada vehículo entregado y mantenimiento realizado.</p>
            </article>

            <article class="valor-card">
                <div class="valor-card__head">
                    <div class="valor-card__icon">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <span class="valor-card__num">03</span>
                </div>
                <h3 class="valor-card__title">Compromiso</h3>
                <p class="valor-card__desc">Acompañamos a nuestros clientes durante todo el ciclo de vida de su vehículo.</p>
            </article>

            <article class="valor-card">
                <div class="valor-card__head">
                    <div class="valor-card__icon">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </div>
                    <span class="valor-card__num">04</span>
                </div>
                <h3 class="valor-card__title">Cercanía</h3>
                <p class="valor-card__desc">Atención personalizada y empática adaptada a los requerimientos de cada usuario.</p>
            </article>
        </div>
    </div>
</section>

{{-- CTA FINAL --}}
<section class="nosotros-cta">
    <div class="nosotros-cta__inner">
        <div class="nosotros-cta__copy">
            <span class="nosotros-cta__eyebrow">Experiencia MSA</span>
            <h2 class="nosotros-cta__title">¿Listo para vivir la experiencia MSA?</h2>
            <p class="nosotros-cta__sub">Te invitamos a conocer nuestras sedes, explorar nuestro catálogo o recibir una cotización a tu medida.</p>
        </div>
        <div class="nosotros-cta__btns">
            <a href="{{ route('marcas.index') }}" class="nosotros-cta__btn nosotros-cta__btn--primary">
                <span>Ver Catálogo de Marcas</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('locales') }}" class="nosotros-cta__btn nosotros-cta__btn--outline">Visitar Sedes</a>
        </div>
    </div>
</section>

@endsection
