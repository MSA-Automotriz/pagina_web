@extends('layouts.app')
@section('title', 'MSA Automotriz - Concesionaria Oficial en el Norte del Perú')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}?v=73">
@endsection

@section('content')
@php
    $heroBanners = [
        [
            'desktop' => asset('img/banners/ban1.jpeg') . '?v=3',
            'mobile'  => asset('img/banners/banmovil1.jpeg') . '?v=3',
            'alt'     => 'Chevrolet Colorado — Precio desde $32,990 ó S/ 122,063 en MSA Automotriz',
            'label'   => 'Chevrolet Colorado',
        ],
        [
            'desktop' => asset('img/banners/ban2.jpeg') . '?v=3',
            'mobile'  => asset('img/banners/banmovil2.jpeg') . '?v=3',
            'alt'     => 'Dongfeng Rich 6 Pickup 4x4 - 4x2 — Dueño de todos los caminos en MSA Automotriz',
            'label'   => 'Dongfeng Rich 6',
        ],
        [
            'desktop' => asset('img/banners/ban3.jpeg') . '?v=3',
            'mobile'  => asset('img/banners/banmovil3.jpeg') . '?v=3',
            'alt'     => 'BAIC X7 — El placer de llegar más lejos en MSA Automotriz',
            'label'   => 'BAIC X7',
        ],
        [
            'desktop' => asset('img/banners/ban4.jpeg') . '?v=3',
            'mobile'  => asset('img/banners/banmovil4.jpeg') . '?v=3',
            'alt'     => 'Omoda C5 — Hay accesorios que no se llevan puestos en MSA Automotriz',
            'label'   => 'Omoda C5',
        ],
        [
            'desktop' => asset('img/banners/ban5.jpeg') . '?v=3',
            'mobile'  => asset('img/banners/banmovil5.jpeg') . '?v=3',
            'alt'     => 'Isuzu NPS DC — Donde termina el camino, comienza tu trabajo en MSA Automotriz',
            'label'   => 'Isuzu NPS DC',
        ],
    ];
@endphp

{{-- HERO BANNER FULL-WIDTH (2.4:1 nativo, sin enlace al hacer clic) --}}
<section class="hero-banner" id="heroBanner" aria-label="Banners principales MSA Automotriz" data-interval="5000">
    <div class="hero-banner__stage">
        <div class="hero-banner__track" role="region" aria-roledescription="carrusel">
            @foreach($heroBanners as $index => $banner)
            <div class="hero-banner__slide {{ $index === 0 ? 'is-active' : '' }}"
                 data-slide="{{ $index }}"
                 aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                <picture class="hero-banner__picture">
                    <source media="(max-width: 768px)" srcset="{{ $banner['mobile'] }}">
                    <img src="{{ $banner['desktop'] }}"
                         alt="{{ $banner['alt'] }}"
                         class="hero-banner__img"
                         loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                         fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}"
                         decoding="async">
                </picture>
            </div>
            @endforeach
        </div>

        {{-- Controles laterales --}}
        <button type="button" class="hero-banner__arrow hero-banner__arrow--prev" id="heroPrev" aria-label="Banner anterior">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <button type="button" class="hero-banner__arrow hero-banner__arrow--next" id="heroNext" aria-label="Siguiente banner">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
        </button>

        {{-- Indicadores flotantes mínimos --}}
        <div class="hero-banner__dots" role="tablist" aria-label="Seleccionar banner">
            @foreach($heroBanners as $index => $banner)
            <button type="button"
                    class="hero-banner__tab {{ $index === 0 ? 'is-active' : '' }}"
                    role="tab"
                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                    aria-label="Ver banner {{ $index + 1 }}: {{ $banner['label'] }}"
                    data-target="{{ $index }}">
                <span class="hero-banner__tab-fill" aria-hidden="true"></span>
            </button>
            @endforeach
        </div>
    </div>
</section>

{{-- BARRA DE MARCAS OFICIALES --}}
@if($marcas->isNotEmpty())
<section class="brands-strip" aria-labelledby="brandsStripTitle">
    <div class="brands-strip__inner">
        <div class="brands-strip__head">
            <div class="brands-strip__titles">
                <span class="brands-strip__eyebrow">Concesionaria Oficial</span>
                <h2 class="brands-strip__title" id="brandsStripTitle">Nuestras Marcas</h2>
            </div>
            <a href="{{ route('marcas.index') }}" class="brands-strip__all">
                <span>Ver catálogo completo</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="brands-strip__grid">
            @foreach($marcas as $marca)
            @php
                $marcaImg = null;
                if ($marca->imagen) {
                    if (str_starts_with($marca->imagen, 'http')) {
                        $marcaImg = $marca->imagen;
                    } elseif (file_exists(public_path($marca->imagen))) {
                        $marcaImg = asset($marca->imagen);
                    } else {
                        $marcaImg = asset('storage/' . ltrim($marca->imagen, '/'));
                    }
                }
            @endphp
            <a href="{{ route('marcas.show', $marca->slug) }}" class="brand-tile" aria-label="Explorar {{ $marca->nombre }}" title="{{ $marca->nombre }}">
                <div class="brand-tile__logo-wrap">
                    @if($marcaImg)
                    <img src="{{ $marcaImg }}" alt="{{ $marca->nombre }}" class="brand-tile__logo" loading="lazy" decoding="async">
                    @else
                    <span class="brand-tile__fallback">{{ $marca->nombre }}</span>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- SHOWROOM INTERACTIVO: MODELOS DESTACADOS --}}
@if($modelos->isNotEmpty())
@php
    $featuredBrands = $modelos
        ->pluck('marca')
        ->filter()
        ->unique('id')
        ->values();

    $showcaseItems = $modelos->values()->map(function ($modelo, $idx) {
        $marcaSlug   = $modelo->marca?->slug ?? '';
        $marcaNombre = $modelo->marca?->nombre ?? 'MSA Automotriz';
        $modImg      = null;
        if ($modelo->imagen) {
            if (str_starts_with($modelo->imagen, 'http')) {
                $modImg = $modelo->imagen;
            } elseif (file_exists(public_path($modelo->imagen))) {
                $modImg = asset($modelo->imagen);
            } else {
                $modImg = asset('storage/' . ltrim($modelo->imagen, '/'));
            }
        }

        $desc = trim(strip_tags((string) ($modelo->descripcion ?? '')));
        if ($desc === '') {
            $desc = 'Respaldo oficial de fábrica, financiamiento a medida y servicio técnico especializado en MSA Automotriz.';
        }

        return [
            'index'          => $idx,
            'nombre'         => $modelo->nombre,
            'marca'          => $marcaNombre,
            'marca_slug'     => $marcaSlug,
            'tipo'           => $modelo->tipo ?: 'Destacado',
            'descripcion'    => \Illuminate\Support\Str::limit($desc, 155),
            'imagen'         => $modImg,
            'precio'         => $modelo->precio ? 'S/ ' . number_format($modelo->precio, 0, '.', ',') : null,
            'precio_dolares' => $modelo->precio_dolares ? 'US$ ' . number_format($modelo->precio_dolares, 0, '.', ',') : null,
            'url'            => route('modelos.show', [$marcaSlug, $modelo->slug]),
            'cotizar_url'    => route('contacto'),
        ];
    });

    $firstModel = $showcaseItems->first();
@endphp

<section class="showroom" id="modelosDestacados" aria-labelledby="showroomTitle">
    <div class="showroom__inner">

        {{-- Cabecera editorial --}}
        <div class="showroom__head">
            <div class="showroom__titles">
                <span class="showroom__eyebrow">Showroom MSA</span>
                <h2 class="showroom__title" id="showroomTitle">Modelos Destacados</h2>
            </div>
        </div>

        {{-- Escenario principal Spotlight --}}
        <div class="showroom__stage" id="showroomStage">
            {{-- Marca de agua tipográfica gigante --}}
            <div class="showroom__watermark" id="showroomWatermark" aria-hidden="true">{{ $firstModel['marca'] }}</div>

            {{-- Columna visual del vehículo --}}
            <div class="showroom__visual">
                <div class="showroom__visual-top">
                    <span class="showroom__counter" id="showroomCounter">
                        <strong>01</strong> / {{ str_pad($showcaseItems->count(), 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="showroom__badge" id="showroomType">{{ $firstModel['tipo'] }}</span>
                </div>

                <div class="showroom__pedestal">
                    @if($firstModel['imagen'])
                    <img src="{{ $firstModel['imagen'] }}"
                         alt="{{ $firstModel['marca'] }} {{ $firstModel['nombre'] }}"
                         class="showroom__car-img"
                         id="showroomImg"
                         decoding="async">
                    @endif
                    <div class="showroom__floor-shadow" aria-hidden="true"></div>
                </div>
            </div>

            {{-- Columna editorial de ficha rápida --}}
            <div class="showroom__info">
                <span class="showroom__brand-tag" id="showroomBrand">{{ $firstModel['marca'] }}</span>
                <h3 class="showroom__model-name" id="showroomName">{{ $firstModel['nombre'] }}</h3>
                <p class="showroom__desc" id="showroomDesc">{{ $firstModel['descripcion'] }}</p>

                <div class="showroom__price-box" id="showroomPriceBox">
                    @if($firstModel['precio_dolares'] || $firstModel['precio'])
                        <span class="showroom__price-label">Precio desde</span>
                        <div class="showroom__price-row">
                            <strong class="showroom__price-main" id="showroomPriceMain">
                                {{ $firstModel['precio_dolares'] ?: $firstModel['precio'] }}
                            </strong>
                            <span class="showroom__price-alt" id="showroomPriceAlt"
                                  @if(!($firstModel['precio_dolares'] && $firstModel['precio'])) style="display:none" @endif>
                                @if($firstModel['precio_dolares'] && $firstModel['precio']) ó {{ $firstModel['precio'] }} @endif
                            </span>
                        </div>
                    @else
                        <span class="showroom__price-label">Disponibilidad inmediata</span>
                        <div class="showroom__price-row">
                            <strong class="showroom__price-main showroom__price-main--consult" id="showroomPriceMain">Consultar precio</strong>
                            <span class="showroom__price-alt" id="showroomPriceAlt" style="display:none"></span>
                        </div>
                    @endif
                </div>

                <div class="showroom__actions">
                    <a href="{{ $firstModel['url'] }}" class="showroom__btn showroom__btn--primary" id="showroomDetailLink">
                        <span>Ver modelo</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ $firstModel['cotizar_url'] }}" class="showroom__btn showroom__btn--ghost" id="showroomQuoteLink">
                        Cotizar ahora
                    </a>
                </div>

                <div class="showroom__nav-row">
                    <div class="showroom__arrows">
                        <button type="button" class="showroom__arrow" id="showroomPrev" aria-label="Modelo anterior">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" class="showroom__arrow" id="showroomNext" aria-label="Siguiente modelo">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                    <a href="{{ route('marcas.index') }}" class="showroom__catalog-link">
                        Ver todo el catálogo &rarr;
                    </a>
                </div>
            </div>
        </div>

        {{-- Selector interactivo inferior (Carril de modelos) --}}
        <div class="showroom__rail" id="showroomRail" role="listbox" aria-label="Seleccionar modelo destacado">
            @foreach($showcaseItems as $item)
            <button type="button"
                    class="showroom-thumb {{ $loop->first ? 'is-active' : '' }}"
                    data-index="{{ $item['index'] }}"
                    data-brand="{{ $item['marca_slug'] }}"
                    data-model='@json($item)'
                    role="option"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                <div class="showroom-thumb__img-wrap">
                    @if($item['imagen'])
                    <img src="{{ $item['imagen'] }}" alt="{{ $item['nombre'] }}" class="showroom-thumb__img" loading="lazy" decoding="async">
                    @endif
                </div>
                <div class="showroom-thumb__meta">
                    <span class="showroom-thumb__brand">{{ $item['marca'] }}</span>
                    <span class="showroom-thumb__name">{{ $item['nombre'] }}</span>
                </div>
            </button>
            @endforeach
        </div>

    </div>
</section>
@endif

{{-- SERVICIOS DE POSVENTA (Bento Grid Fotográfico) --}}
@if($servicios->isNotEmpty())
<section class="aftersales" id="serviciosPosventa" aria-labelledby="aftersalesTitle">
    <div class="aftersales__inner">
        <div class="aftersales__head">
            <div class="aftersales__titles">
                <span class="aftersales__eyebrow">Taller y Respaldo Oficial</span>
                <h2 class="aftersales__title" id="aftersalesTitle">Servicios de Posventa</h2>
            </div>

            <a href="{{ route('servicios') }}" class="aftersales__all">
                <span>Ver todos los servicios</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="aftersales__bento">
            @foreach($servicios as $servicio)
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
                $srvDesc = \Illuminate\Support\Str::limit($rawDesc, $loop->first ? 115 : 80, '');
                $srvDesc = rtrim($srvDesc, " .,;:") . (mb_strlen($rawDesc) > ($loop->first ? 115 : 80) ? '…' : '.');
            @endphp
            <a href="{{ route('servicios.show', $servicio->slug) }}"
               class="service-tile {{ $loop->first ? 'service-tile--featured' : '' }}">
                @if($srvImg)
                <img src="{{ $srvImg }}"
                     alt="{{ $servicio->nombre }}"
                     class="service-tile__bg"
                     loading="lazy"
                     decoding="async">
                @endif
                <div class="service-tile__overlay" aria-hidden="true"></div>

                <div class="service-tile__top">
                    <span class="service-tile__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="service-tile__arrow" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M7 7h10v10"/></svg>
                    </span>
                </div>

                <div class="service-tile__content">
                    <h3 class="service-tile__title">{{ $servicio->nombre }}</h3>
                    @if($srvDesc)
                    <p class="service-tile__desc">{{ $srvDesc }}</p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- TRANSPORTE & RENTING (Soluciones Corporativas) --}}
@if($transporteRenting->isNotEmpty())
<section class="fleet-section" id="transporteRenting" aria-labelledby="fleetSectionTitle">
    <div class="fleet-section__inner">
        <div class="fleet-section__head">
            <div>
                <span class="fleet-section__eyebrow">Soluciones para Empresas</span>
                <h2 class="fleet-section__title" id="fleetSectionTitle">Transporte &amp; Renting</h2>
            </div>

            <a href="{{ route('transporte-renting') }}" class="fleet-section__all">
                <span>Explorar soluciones</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="fleet-grid">
            @foreach($transporteRenting as $item)
            @php
                $trImg = null;
                if ($item->imagen) {
                    if (str_starts_with($item->imagen, 'http')) {
                        $trImg = $item->imagen;
                    } elseif (file_exists(public_path($item->imagen))) {
                        $trImg = asset($item->imagen);
                    } else {
                        $trImg = asset('storage/' . ltrim($item->imagen, '/'));
                    }
                }
                $isRenting = $item->slug === 'renting';
                $trTag = $isRenting ? 'Flotas Corporativas' : 'Logística Vehicular';
                $trPills = $isRenting
                    ? ['Planes flexibles', 'Mantenimiento incluido', 'Flota 4x4 lista']
                    : ['Cobertura regional', 'Monitoreo GPS', 'Traslado seguro'];
                $trRawDesc = trim(strip_tags((string) ($item->descripcion ?? '')));
                $trDesc = \Illuminate\Support\Str::limit($trRawDesc, 140, '');
                $trDesc = rtrim($trDesc, " .,;:") . (mb_strlen($trRawDesc) > 140 ? '…' : '.');
            @endphp
            <a href="{{ route('transporte-renting.show', $item->slug) }}" class="fleet-card">
                @if($trImg)
                <img src="{{ $trImg }}" alt="{{ $item->nombre }} - MSA Automotriz" class="fleet-card__bg" loading="lazy" decoding="async">
                @endif
                <div class="fleet-card__overlay" aria-hidden="true"></div>

                <div class="fleet-card__top">
                    <span class="fleet-card__badge">
                        <span class="fleet-card__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>{{ $trTag }}</span>
                    </span>
                    <span class="fleet-card__arrow" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M7 7h10v10"/></svg>
                    </span>
                </div>

                <div class="fleet-card__body">
                    <h3 class="fleet-card__title">{{ $item->nombre }}</h3>
                    @if($trRawDesc !== '')
                    <p class="fleet-card__desc">{{ $trDesc }}</p>
                    @endif

                    <div class="fleet-card__pills">
                        @foreach($trPills as $pill)
                        <span class="fleet-card__pill">{{ $pill }}</span>
                        @endforeach
                    </div>

                    <span class="fleet-card__cta">
                        <span>Conocer servicio</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- NUESTRAS SEDES --}}
@if($locales->isNotEmpty())
<section class="branches-section" id="nuestrasSedes" aria-labelledby="branchesSectionTitle">
    <div class="branches-section__inner">
        <div class="branches-section__head">
            <div>
                <span class="branches-section__eyebrow">Encuéntranos</span>
                <h2 class="branches-section__title" id="branchesSectionTitle">Nuestras Sedes</h2>
            </div>

            <a href="{{ route('locales') }}" class="branches-section__all">
                <span>Ver todas las sedes</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="branches-grid">
            @foreach($locales as $local)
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
                }
                $locHorario = $local->horario ?: 'Lun - Vie: 8:00am - 7:00pm | Sáb: 8:00am - 5:00pm';
            @endphp
            <a href="{{ route('locales.show', $local->id) }}" class="branch-card">
                <div class="branch-card__media">
                    @if($locImg)
                    <img src="{{ $locImg }}" alt="{{ $local->nombre }} - MSA Automotriz" class="branch-card__img" loading="lazy" decoding="async">
                    @endif
                    <div class="branch-card__media-fade" aria-hidden="true"></div>
                    @if($local->ciudad)
                    <span class="branch-card__city">{{ $local->ciudad }}</span>
                    @endif
                </div>

                <div class="branch-card__body">
                    <h3 class="branch-card__title">{{ $local->nombre }}</h3>

                    <div class="branch-card__meta">
                        @if($local->direccion)
                        <div class="branch-card__row">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>{{ $local->direccion }}</span>
                        </div>
                        @endif
                        <div class="branch-card__row">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>{{ $locHorario }}</span>
                        </div>
                    </div>

                    <div class="branch-card__footer">
                        <span class="branch-card__cta">
                            <span>Ver sede y mapa</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

@section('scripts')
<script src="{{ asset('js/home.js') }}?v=45"></script>
@endsection
