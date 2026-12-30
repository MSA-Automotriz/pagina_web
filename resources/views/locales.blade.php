@extends('layouts.app')
@section('title', 'Nuestras Sedes y Concesionarios - MSA Automotriz')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}?v=40">
<link rel="stylesheet" href="{{ asset('css/locales.css') }}?v=41">
@endsection

@section('content')
{{-- HERO ARQUITECTÓNICO DE SEDES --}}
<section class="loc-hero">
    <div class="loc-hero__inner">
        <div class="loc-hero__copy">
            <nav class="loc-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span>/</span>
                <span class="is-current">Sedes</span>
            </nav>

            <span class="loc-hero__eyebrow">Red de Concesionarios Oficiales</span>
            <h1 class="loc-hero__title">Nuestras Sedes</h1>
            <p class="loc-hero__desc">
                Showrooms de exhibición, asesoría comercial y talleres oficiales preparados para atenderte con respaldo directo de fábrica.
            </p>
        </div>
    </div>
</section>

{{-- GRILLA DE SEDES --}}
<section class="loc-catalog">
    <div class="loc-catalog__inner">
        <div class="loc-grid" id="localesGrid">
            @forelse($locales as $local)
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
            @endphp
            <article class="loc-card" data-city="{{ \Illuminate\Support\Str::slug($local->ciudad ?? '') }}">
                <a href="{{ route('locales.show', $local->id) }}" class="loc-card__media">
                    @if($locImg)
                        <img src="{{ $locImg }}" alt="{{ $local->nombre }} - MSA Automotriz" class="loc-card__img" loading="lazy" decoding="async">
                    @else
                        <div class="loc-card__placeholder">Sede Oficial MSA</div>
                    @endif
                    <div class="loc-card__fade" aria-hidden="true"></div>
                    @if($local->ciudad)
                    <span class="loc-card__city">{{ $local->ciudad }}</span>
                    @endif
                    <span class="loc-card__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                </a>

                <div class="loc-card__body">
                    <h2 class="loc-card__name">
                        <a href="{{ route('locales.show', $local->id) }}">{{ $local->nombre }}</a>
                    </h2>

                    <div class="loc-card__details">
                        @if($local->direccion)
                        <div class="loc-card__row">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>{{ $local->direccion }}</span>
                        </div>
                        @endif

                        <div class="loc-card__row">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>{{ $locHorario }}</span>
                        </div>

                        @if($local->email)
                        <div class="loc-card__row">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <a href="mailto:{{ $local->email }}">{{ $local->email }}</a>
                        </div>
                        @endif
                    </div>

                    <div class="loc-card__actions">
                        <a href="{{ route('locales.show', $local->id) }}" class="loc-btn loc-btn--primary">
                            <span>Ver sede y mapa</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="https://wa.me/{{ $waDigits }}?text={{ urlencode('¡Hola! Me comunico para consultar sobre la sede ' . $local->nombre) }}"
                           target="_blank" rel="noopener"
                           class="loc-btn loc-btn--wa">
                            WhatsApp
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <p class="loc-empty">No hay sedes registradas por ahora.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- EXPLORADOR INTERACTIVO DE MAPAS --}}
@php
    $localesConMapa = $locales->filter(fn ($l) => ! empty($l->mapa_src))->values();
@endphp
@if($localesConMapa->isNotEmpty())
<section class="loc-map-section" id="mapaSedes">
    <div class="loc-map-section__inner">
        <div class="loc-map-section__head">
            <div>
                <span class="loc-map-section__eyebrow">Ubicación en Tiempo Real</span>
                <h2 class="loc-map-section__title">Ubícanos en el Mapa</h2>
            </div>
            @if($localesConMapa->first()->mapa_public_url)
            <a href="{{ $localesConMapa->first()->mapa_public_url }}"
               target="_blank" rel="noopener"
               class="loc-map-section__ext"
               id="locMapExternal">
                <span>Abrir en Google Maps</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>
            @endif
        </div>

        <div class="loc-map-layout">
            <div class="loc-map-tabs" role="tablist" aria-label="Seleccionar sede en el mapa">
                @foreach($localesConMapa as $locMap)
                <button type="button"
                        class="loc-map-tab {{ $loop->first ? 'is-active' : '' }}"
                        role="tab"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        data-map-src="{{ $locMap->mapa_src }}"
                        data-map-url="{{ $locMap->mapa_public_url ?? '' }}">
                    <span class="loc-map-tab__city">{{ $locMap->ciudad }}</span>
                    <strong class="loc-map-tab__name">{{ $locMap->nombre }}</strong>
                    @if($locMap->direccion)
                    <span class="loc-map-tab__addr">{{ $locMap->direccion }}</span>
                    @endif
                </button>
                @endforeach
            </div>

            <div class="loc-map-frame">
                <iframe id="locMapIframe"
                        src="{{ $localesConMapa->first()->mapa_src }}"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Mapa de sede MSA Automotriz"></iframe>
            </div>
        </div>
    </div>
</section>
@endif

@endsection

@section('scripts')
<script>
(function () {
    'use strict';

    // Filtro por ciudad
    const filterBtns = Array.from(document.querySelectorAll('.loc-filter'));
    const cards = Array.from(document.querySelectorAll('#localesGrid .loc-card'));
    if (filterBtns.length && cards.length) {
        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const city = btn.dataset.city || 'all';
                filterBtns.forEach((b) => {
                    const act = b === btn;
                    b.classList.toggle('is-active', act);
                    b.setAttribute('aria-selected', act ? 'true' : 'false');
                });
                cards.forEach((card) => {
                    const match = city === 'all' || card.dataset.city === city;
                    card.classList.toggle('is-hidden', !match);
                });
            });
        });
    }

    // Cambio interactivo de mapa
    const mapTabs = Array.from(document.querySelectorAll('.loc-map-tab'));
    const mapIframe = document.getElementById('locMapIframe');
    const mapExt = document.getElementById('locMapExternal');
    if (mapTabs.length && mapIframe) {
        mapTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                mapTabs.forEach((t) => {
                    const act = t === tab;
                    t.classList.toggle('is-active', act);
                    t.setAttribute('aria-selected', act ? 'true' : 'false');
                });
                if (tab.dataset.mapSrc) {
                    mapIframe.src = tab.dataset.mapSrc;
                }
                if (mapExt && tab.dataset.mapUrl) {
                    mapExt.href = tab.dataset.mapUrl;
                }
            });
        });
    }
})();
</script>
@endsection
