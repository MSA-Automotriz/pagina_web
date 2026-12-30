@extends('layouts.app')
@section('title', 'Modelos ' . $marca->nombre . ' - MSA Automotriz')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}?v=40">
<link rel="stylesheet" href="{{ asset('css/marca_page.css') }}?v=52">
@endsection

@section('content')

@php
    $resolveImg = function (?string $path): ?string {
        if (! $path) return null;
        if (str_starts_with($path, 'http')) return $path;
        if (file_exists(public_path($path))) return asset($path);
        return asset('storage/' . ltrim($path, '/'));
    };

    $logoUrl = $resolveImg($marca->imagen);
    $modelosPorTipo = $modelos->groupBy(fn($m) => trim($m->tipo) !== '' ? trim($m->tipo) : 'General');
@endphp

{{-- HERO ARQUITECTÓNICO DE MARCA --}}
<section class="brand-hero">
    <div class="brand-hero__inner">
        <div class="brand-hero__copy">
            <nav class="brand-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span>/</span>
                <a href="{{ route('marcas.index') }}">Marcas</a>
                <span>/</span>
                <span class="is-current">{{ $marca->nombre }}</span>
            </nav>

            <span class="brand-hero__eyebrow">
                Concesionario Oficial &middot; {{ $modelos->count() }} {{ $modelos->count() === 1 ? 'modelo' : 'modelos' }}
            </span>

            <h1 class="brand-hero__title">Gama {{ $marca->nombre }}</h1>
            <p class="brand-hero__desc">
                {{ $marca->descripcion ?? 'Descubre toda la línea de vehículos 0 Km con garantía oficial de fábrica, respaldo posventa y entrega inmediata.' }}
            </p>

            <div class="brand-hero__actions">
                <a href="{{ route('contacto') }}?marca={{ $marca->slug }}" class="brand-hero__btn brand-hero__btn--primary">
                    <span>Cotizar un {{ $marca->nombre }}</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="https://wa.me/51966154210?text={{ urlencode('¡Hola! Deseo información sobre la gama de vehículos ' . $marca->nombre . ' en MSA Automotriz.') }}"
                   target="_blank" rel="noopener"
                   class="brand-hero__btn brand-hero__btn--ghost">
                    WhatsApp Directo
                </a>
            </div>
        </div>

        @if($logoUrl)
        <div class="brand-hero__showcase">
            <div class="brand-hero__glow" aria-hidden="true"></div>
            <img src="{{ $logoUrl }}"
                 alt="Logo oficial {{ $marca->nombre }}"
                 class="brand-hero__emblem"
                 fetchpriority="high"
                 decoding="async">
        </div>
        @endif
    </div>
</section>

{{-- CATÁLOGO DE MODELOS DE LA MARCA --}}
<section class="marca-catalog">
    <div class="marca-container">

        @if($modelosPorTipo->count() > 1)
        <div class="marca-tabs" role="tablist" aria-label="Filtrar modelos por categoría">
            <button type="button" class="marca-tab active" data-filter="all" role="tab" aria-selected="true">
                Todos ({{ $modelos->count() }})
            </button>
            @foreach($modelosPorTipo as $tipoNombre => $lista)
            <button type="button" class="marca-tab" data-filter="{{ Str::slug($tipoNombre) }}" role="tab" aria-selected="false">
                {{ $tipoNombre }} ({{ $lista->count() }})
            </button>
            @endforeach
        </div>
        @endif

        <div class="models-grid">
            @forelse($modelos as $modelo)
            @php
                $mdlImg = $resolveImg($modelo->imagen);
                $catSlug = Str::slug(trim($modelo->tipo) !== '' ? trim($modelo->tipo) : 'general');
            @endphp
            <a href="{{ route('modelos.show', [$marca->slug, $modelo->slug]) }}" class="model-card" data-category="{{ $catSlug }}">
                <div class="model-card__stage">
                    @if($modelo->tipo)
                    <span class="model-card__type">{{ $modelo->tipo }}</span>
                    @endif

                    <div class="model-card__media">
                        @if($mdlImg)
                        <img src="{{ $mdlImg }}" alt="{{ $marca->nombre }} {{ $modelo->nombre }}" class="model-card__img" loading="lazy" decoding="async">
                        @else
                        <span class="model-card__placeholder">{{ $modelo->nombre }}</span>
                        @endif
                    </div>
                </div>

                <div class="model-card__body">
                    <h2 class="model-card__name">{{ $modelo->nombre }}</h2>

                    @if($modelo->descripcion)
                    <p class="model-card__desc">{{ \Illuminate\Support\Str::limit(trim(strip_tags($modelo->descripcion)), 82) }}</p>
                    @endif

                    <div class="model-card__pricing">
                        @if($modelo->precio_dolares || $modelo->precio)
                            <span class="model-card__price-label">Precio desde</span>
                            <div class="model-card__price-values">
                                @if($modelo->precio_dolares)
                                <strong class="model-card__price-main">US$ {{ number_format($modelo->precio_dolares, 0, '.', ',') }}</strong>
                                    @if($modelo->precio)
                                    <span class="model-card__price-alt">ó S/ {{ number_format($modelo->precio, 0, '.', ',') }}</span>
                                    @endif
                                @else
                                <strong class="model-card__price-main">S/ {{ number_format($modelo->precio, 0, '.', ',') }}</strong>
                                @endif
                            </div>
                        @else
                            <span class="model-card__price-label">Disponibilidad inmediata</span>
                            <div class="model-card__price-values">
                                <span class="model-card__price-ask">Consultar precio</span>
                            </div>
                        @endif
                    </div>

                    <div class="model-card__footer">
                        <span class="model-card__cta">
                            <span>Ver modelo</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </span>
                    </div>
                </div>
            </a>
            @empty
            <div class="models-empty">
                <p>Próximamente más modelos disponibles para {{ $marca->nombre }}.</p>
                <a href="{{ route('contacto') }}?marca={{ $marca->slug }}" class="brand-hero__btn brand-hero__btn--primary">Consultar disponibilidad</a>
            </div>
            @endforelse
        </div>

    </div>
</section>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.marca-tab');
    const cards = document.querySelectorAll('.model-card');
    if (tabs.length && cards.length) {
        tabs.forEach(function(tab) {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                const filter = tab.dataset.filter;
                tabs.forEach(function(t) {
                    t.classList.remove('active');
                    t.setAttribute('aria-selected', 'false');
                });
                tab.classList.add('active');
                tab.setAttribute('aria-selected', 'true');
                cards.forEach(function(card) {
                    const visible = filter === 'all' || card.dataset.category === filter;
                    card.style.display = visible ? 'flex' : 'none';
                });
            });
        });
    }
});
</script>
@endsection
