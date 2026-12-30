@extends('layouts.app')
@section('title', 'Servicios de Posventa y Taller Oficial - MSA Automotriz')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}?v=40">
<link rel="stylesheet" href="{{ asset('css/servicios.css') }}?v=45">
@endsection

@section('content')

{{-- HERO ARQUITECTÓNICO DE POSVENTA --}}
<section class="pv-hero">
    <div class="pv-hero__inner">
        <div class="pv-hero__copy">
            <nav class="pv-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span>/</span>
                <span class="is-current">Posventa</span>
            </nav>

            <span class="pv-hero__eyebrow">Red Oficial de Talleres &amp; Garantía</span>
            <h1 class="pv-hero__title">Servicios de Posventa</h1>
            <p class="pv-hero__desc">
                Cuidamos tu vehículo en cada etapa con diagnóstico computarizado oficial, repuestos 100% genuinos y técnicos certificados de fábrica.
            </p>

            <div class="pv-hero__actions">
                <a href="{{ route('servicios.show', 'agenda-cita') }}" class="pv-hero__btn pv-hero__btn--primary">
                    <span>Agendar cita en taller</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="https://wa.me/51966154210?text={{ urlencode('¡Hola! Deseo información y agendar una cita en el taller de MSA Automotriz.') }}"
                   target="_blank" rel="noopener"
                   class="pv-hero__btn pv-hero__btn--ghost">
                    Hablar por WhatsApp
                </a>
            </div>
        </div>

        <div class="pv-hero__stats">
            <div class="pv-stat">
                <strong class="pv-stat__num">+19</strong>
                <span class="pv-stat__label">Años de respaldo automotriz</span>
            </div>
            <div class="pv-stat">
                <strong class="pv-stat__num">100%</strong>
                <span class="pv-stat__label">Repuestos originales de fábrica</span>
            </div>
            <div class="pv-stat">
                <strong class="pv-stat__num">8</strong>
                <span class="pv-stat__label">Marcas oficiales atendidas</span>
            </div>
            <div class="pv-stat">
                <strong class="pv-stat__num">3</strong>
                <span class="pv-stat__label">Sedes con soporte técnico</span>
            </div>
        </div>
    </div>
</section>

{{-- BENTO GRID DE SERVICIOS POSVENTA --}}
<section class="pv-catalog">
    <div class="pv-catalog__inner">
        <div class="pv-catalog__head">
            <div>
                <span class="pv-catalog__eyebrow">Especialidades de Taller</span>
                <h2 class="pv-catalog__title">Elige el servicio que necesitas</h2>
            </div>
            <p class="pv-catalog__sub">Selecciona cualquier servicio para conocer sus beneficios y enviar tu solicitud en línea.</p>
        </div>

        <div class="pv-bento">
            @forelse($servicios as $servicio)
            @php
                $srvImg = null;
                if ($servicio->imagen) {
                    if (str_starts_with($servicio->imagen, 'http')) {
                        $srvImg = $servicio->imagen;
                    } elseif (file_exists(public_path($servicio->imagen))) {
                        $srvImg = asset($servicio->imagen);
                    } else {
                        $srvImg = asset('storage/' . ltrim($servicio->imagen, '/'));
                    }
                }
                $rawDesc = trim(strip_tags((string) ($servicio->descripcion ?? '')));
                $limit = $loop->first ? 130 : 88;
                $srvDesc = \Illuminate\Support\Str::limit($rawDesc, $limit, '');
                $srvDesc = rtrim($srvDesc, " .,;:") . (mb_strlen($rawDesc) > $limit ? '…' : '.');
            @endphp
            <a href="{{ route('servicios.show', $servicio->slug) }}"
               class="pv-tile {{ $loop->first ? 'pv-tile--featured' : '' }}">
                @if($srvImg)
                <img src="{{ $srvImg }}" alt="{{ $servicio->nombre }} - MSA Automotriz" class="pv-tile__bg" loading="lazy" decoding="async">
                @endif
                <div class="pv-tile__overlay" aria-hidden="true"></div>

                <div class="pv-tile__top">
                    <span class="pv-tile__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="pv-tile__arrow" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 17L17 7M7 7h10v10"/></svg>
                    </span>
                </div>

                <div class="pv-tile__bottom">
                    <h3 class="pv-tile__title">{{ $servicio->nombre }}</h3>
                    @if($rawDesc !== '')
                    <p class="pv-tile__desc">{{ $srvDesc }}</p>
                    @endif
                </div>
            </a>
            @empty
            <p class="pv-empty">No hay servicios disponibles en este momento.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- PILARES DE CALIDAD --}}
<section class="pv-pillars">
    <div class="pv-pillars__inner">
        <div class="pv-pillar">
            <div class="pv-pillar__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3 class="pv-pillar__title">Garantía de Marca</h3>
            <p class="pv-pillar__desc">Procedimientos homologados que mantienen la garantía vigente de fábrica.</p>
        </div>

        <div class="pv-pillar">
            <div class="pv-pillar__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
            </div>
            <h3 class="pv-pillar__title">Repuestos Genuinos</h3>
            <p class="pv-pillar__desc">Componentes originales para asegurar máxima durabilidad y seguridad.</p>
        </div>

        <div class="pv-pillar">
            <div class="pv-pillar__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
            </div>
            <h3 class="pv-pillar__title">Diagnóstico Oficial</h3>
            <p class="pv-pillar__desc">Scanners computarizados específicos para cada marca y modelo.</p>
        </div>

        <div class="pv-pillar">
            <div class="pv-pillar__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <h3 class="pv-pillar__title">Entrega Puntual</h3>
            <p class="pv-pillar__desc">Compromiso estricto con los tiempos acordados para tu comodidad.</p>
        </div>
    </div>
</section>

@endsection
