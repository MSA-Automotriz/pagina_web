<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MSA Automotriz - Concesionaria Oficial')</title>

    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}?v=2">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('img/favicon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=54">
    @yield('styles')
</head>
<body>

{{-- BARRA SUPERIOR DE INFORMACIÓN --}}
<div class="site-topbar">
    <div class="site-topbar__inner">
        <div class="site-topbar__left">
            <a href="{{ route('locales') }}" class="site-topbar__item">
                <svg class="site-topbar__icon site-topbar__icon--red" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Av. Vía de Evitamiento Norte Cdra. 3, Cajamarca</span>
            </a>
            <span class="site-topbar__item site-topbar__hours">
                <svg class="site-topbar__icon site-topbar__icon--red" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>Lun - Vie: 8:00am - 7:00pm | Sáb: 8:00am - 5:00pm</span>
            </span>
        </div>

        <div class="site-topbar__right">
            <a href="tel:+51966154210" class="site-topbar__phone">
                <svg class="site-topbar__icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span>+51 966 154 210</span>
            </a>
        </div>
    </div>
</div>

{{-- NAVEGACIÓN PRINCIPAL ÚNICA Y MINIMALISTA --}}
<header class="site-header" id="siteNavbar">
    <div class="site-header__inner">

        <a href="{{ route('home') }}" class="site-header__logo" aria-label="Inicio MSA Automotriz">
            <img src="{{ asset('img/logo_msa_letra_blanca.png') }}" alt="MSA Automotriz">
        </a>

        <button class="navbar-toggle" id="navToggle" aria-label="Abrir menú de navegación">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="site-nav" id="navLinks">
            <div class="nav-center">

                <div class="nav-item">
                    <a href="{{ route('nosotros') }}" class="nav-btn {{ request()->routeIs('nosotros') ? 'active' : '' }}">Nosotros</a>
                </div>

                {{-- Marcas (Showroom Drawer) --}}
                <div class="nav-item nav-item--mega">
                    <a href="{{ route('marcas.index') }}" class="nav-btn {{ request()->routeIs('marcas.*') ? 'active' : '' }}">
                        Marcas
                        <svg class="nav-chevron" width="10" height="6" viewBox="0 0 10 6" fill="none"><path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <div class="megamenu" id="dropMarcas">
                        <div class="megamenu__brands">
                            <div class="megamenu__header-label">Marcas oficiales</div>
                            @foreach($navMarcas as $navMarca)
                            <button type="button" class="megamenu__marca-btn" data-marca="{{ $navMarca->slug }}">
                                @php $mImg = $navMarca->imagen ? (str_starts_with($navMarca->imagen,'http') ? $navMarca->imagen : asset($navMarca->imagen)) : null; @endphp
                                @if($mImg)
                                <img src="{{ $mImg }}" alt="{{ $navMarca->nombre }}" class="megamenu__marca-logo">
                                @endif
                                <span class="megamenu__marca-name">{{ $navMarca->nombre }}</span>
                                <svg class="megamenu__marca-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 18l6-6-6-6"/></svg>
                            </button>
                            @endforeach
                            <div class="megamenu__quick-links">
                                <a href="{{ route('marcas.index') }}" class="megamenu__quick-link">
                                    <span>Todas las marcas</span>
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </a>
                                <a href="{{ route('seminuevos') }}" class="megamenu__quick-link megamenu__quick-link--accent">
                                    <span>Seminuevos certificados</span>
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>

                        @foreach($navMarcas as $navMarca)
                        @php $mGrupos = $navMarca->modelos->groupBy(fn($m) => $m->tipo ?: 'General'); @endphp
                        <div class="megamenu__marca-panel" id="mega-{{ $navMarca->slug }}">
                            <div class="megamenu__tipos">
                                <div class="megamenu__tipos-titulo">
                                    <span>{{ $navMarca->nombre }}</span>
                                    <a href="{{ route('marcas.show', $navMarca->slug) }}" class="megamenu__marca-link">
                                        Ver catálogo completo &rarr;
                                    </a>
                                </div>
                                <div class="megamenu__tipos-pills">
                                    @foreach($mGrupos as $tipo => $mods)
                                    @php $tipoSlug = Str::slug($tipo); @endphp
                                    <button type="button" class="megamenu__tipo-btn {{ $loop->first ? 'active' : '' }}"
                                            data-panel="cards-{{ $tipoSlug }}-{{ $navMarca->slug }}">
                                        {{ $tipo }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="megamenu__cards-wrap">
                                @foreach($mGrupos as $tipo => $mods)
                                @php $tipoSlug = Str::slug($tipo); @endphp
                                <div class="megamenu__tipo-cards {{ $loop->first ? 'active' : '' }}" id="cards-{{ $tipoSlug }}-{{ $navMarca->slug }}">
                                    @foreach($mods->take(6) as $navMod)
                                    @php $navModImg = $navMod->imagen ? (str_starts_with($navMod->imagen,'http') ? $navMod->imagen : asset($navMod->imagen)) : null; @endphp
                                    <a href="{{ route('modelos.show', [$navMarca->slug, $navMod->slug]) }}" class="mega-card">
                                        <div class="mega-card__pedestal">
                                            @if($navModImg)
                                            <img src="{{ $navModImg }}" alt="{{ $navMod->nombre }}" class="mega-card__img-el" loading="lazy">
                                            @endif
                                        </div>
                                        <div class="mega-card__meta">
                                            <div class="mega-card__name">{{ $navMod->nombre }}</div>
                                            <div class="mega-card__price">
                                                @if($navMod->precio)
                                                Desde <strong>S/ {{ number_format($navMod->precio, 0, '.', ',') }}</strong>
                                                @else
                                                <span class="mega-card__price--consultar">Consultar precio</span>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="nav-item">
                    <a href="{{ route('seminuevos') }}" class="nav-btn {{ request()->routeIs('seminuevos*') ? 'active' : '' }}">Seminuevos</a>
                </div>

                {{-- Posventa --}}
                <div class="nav-item">
                    <a href="{{ route('servicios') }}" class="nav-btn {{ request()->routeIs('servicios*') ? 'active' : '' }}" data-target="dropServicios">
                        Posventa
                        <svg class="nav-chevron" width="10" height="6" viewBox="0 0 10 6" fill="none"><path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <div class="dropdown-menu" id="dropServicios">
                        @foreach($navServicios as $navServicio)
                        <a href="{{ route('servicios.show', $navServicio->slug) }}">
                            <span>{{ $navServicio->nombre }}</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        @endforeach
                        <a href="{{ route('servicios') }}" class="dropdown-menu__highlight">
                            <span>Ver todos los servicios</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <div class="nav-item">
                    <a href="{{ route('transporte-renting.show', 'transporte') }}" class="nav-btn {{ request()->is('transporte-renting/transporte') ? 'active' : '' }}">Transporte</a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('transporte-renting.show', 'renting') }}" class="nav-btn {{ request()->is('transporte-renting/renting') ? 'active' : '' }}">Renting</a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('locales') }}" class="nav-btn {{ request()->routeIs('locales*') ? 'active' : '' }}">Sedes</a>
                </div>

                {{-- Contacto --}}
                <div class="nav-item">
                    <a href="{{ route('contacto') }}" class="nav-btn {{ request()->routeIs('contacto*', 'libro-reclamaciones*') ? 'active' : '' }}" data-target="dropContacto">
                        Contacto
                        <svg class="nav-chevron" width="10" height="6" viewBox="0 0 10 6" fill="none"><path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <div class="dropdown-menu dropdown-menu--right" id="dropContacto">
                        <a href="{{ route('contacto') }}">
                            <span>Formulario de Contacto</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('libro-reclamaciones') }}">
                            <span>Libro de Reclamaciones</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="https://wa.me/51966154210" target="_blank" rel="noopener" class="dropdown-menu__highlight">
                            <span>WhatsApp Directo</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

            </div>

            <div class="nav-actions">
                <a href="{{ route('contacto') }}" class="nav-cta-btn">
                    <span>Cotizar</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <div class="nav-mobile-info">
                    <a href="tel:+51966154210" class="nav-mobile-info__row">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span>+51 966 154 210</span>
                    </a>
                    <span class="nav-mobile-info__row">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>Av. Vía de Evitamiento Norte Cdra. 3, Cajamarca</span>
                    </span>
                </div>
            </div>
        </nav>

    </div>
</header>

<main class="main-content">
    @yield('content')
</main>

{{-- PRE-FOOTER EDITORIAL --}}
@unless(View::hasSection('hide_prefooter'))
<section class="prefooter">
    <div class="prefooter__inner">
        <div class="prefooter__copy">
            <span class="prefooter__eyebrow">Asesoría directa</span>
            <h2 class="prefooter__title">¿Listo para estrenar tu próximo vehículo?</h2>
            <p class="prefooter__desc">Te acompañamos en financiamiento, tasación de parte de pago y servicio técnico oficial.</p>
        </div>
        <div class="prefooter__actions">
            <a href="{{ route('contacto') }}" class="prefooter__btn prefooter__btn--primary">Solicitar cotización</a>
            <a href="https://wa.me/51966154210" target="_blank" rel="noopener" class="prefooter__btn prefooter__btn--ghost">Hablar por WhatsApp</a>
        </div>
    </div>
</section>
@endunless

{{-- FOOTER ARQUITECTÓNICO --}}
<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-col footer-col--brand">
            <a href="{{ route('home') }}" class="footer-logo-link">
                <img src="{{ asset('img/logo_msa_letra_blanca.png') }}" alt="MSA Automotriz" class="footer-logo">
            </a>
            <p class="footer-about">Más de 19 años representando a las principales marcas automotrices en el norte del Perú con respaldo oficial de fábrica y atención personalizada.</p>
            <div class="footer-social">
                <a href="https://www.facebook.com/MSAautomotrizperu" class="footer-social__link" aria-label="Facebook" target="_blank" rel="noopener">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                </a>
                <a href="https://www.instagram.com/msaautomotrizperu/" class="footer-social__link" aria-label="Instagram" target="_blank" rel="noopener">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                </a>
                <a href="https://wa.me/51966154210" class="footer-social__link footer-social__link--wa" aria-label="WhatsApp" target="_blank" rel="noopener">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                </a>
            </div>
        </div>

        <div class="footer-col">
            <h4 class="footer-col__title">Marcas</h4>
            <ul class="footer-links">
                @foreach($navMarcas as $fMarca)
                <li><a href="{{ route('marcas.show', $fMarca->slug) }}">{{ $fMarca->nombre }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="footer-col">
            <h4 class="footer-col__title">Explorar</h4>
            <ul class="footer-links">
                <li><a href="{{ route('seminuevos') }}">Seminuevos Certificados</a></li>
                <li><a href="{{ route('servicios') }}">Servicios y Posventa</a></li>
                <li><a href="{{ route('servicios.show', 'promociones') }}">Promociones y Ruleta</a></li>
                <li><a href="{{ route('transporte-renting.show', 'transporte') }}">Transporte Corporativo</a></li>
                <li><a href="{{ route('transporte-renting.show', 'renting') }}">Renting de Flotas</a></li>
                <li><a href="{{ route('locales') }}">Nuestras Sedes</a></li>
                <li><a href="{{ route('nosotros') }}">Quiénes Somos</a></li>
                <li><a href="{{ route('contacto') }}">Contacto</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4 class="footer-col__title">Contacto</h4>
            <ul class="footer-contact">
                <li>Av. Vía de Evitamiento Norte Cdra. 3 S/N, Cajamarca</li>
                <li><a href="tel:+51966154210">+51 966 154 210</a></li>
                <li><a href="mailto:contacto@msaautomotriz.com">contacto@msaautomotriz.com</a></li>
                <li>Lun - Vie: 8:00 am - 6:00 pm<br>Sáb: 8:00 am - 1:00 pm</li>
            </ul>
            <a href="{{ route('libro-reclamaciones') }}" class="footer-complaints">
                <img src="{{ asset('img/libro_reclamacion.png') }}" alt="Libro de Reclamaciones">
                <span>Libro de Reclamaciones</span>
            </a>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <p>&copy; {{ date('Y') }} MSA Automotriz S.A.A. &middot; RUC 20491781409</p>
            <div class="footer-legal-links">
                <a href="{{ route('terminos-condiciones') }}">Términos y Condiciones</a>
                <a href="{{ route('libro-reclamaciones') }}">Libro de Reclamaciones</a>
            </div>
        </div>
    </div>
</footer>

{{-- WHATSAPP FLOTANTE --}}
<a href="https://wa.me/51966154210" class="whatsapp-btn" id="waFloatBtn" target="_blank" rel="noopener" aria-label="Contactar por WhatsApp">
    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
</a>

{{-- MODAL SELECTOR DE WHATSAPP --}}
<div id="waChooser" class="wa-chooser-overlay">
    <div class="wa-chooser-card">
        <h3 class="wa-chooser-title">Atención por WhatsApp</h3>
        <p class="wa-chooser-desc">Elige el área con la que deseas comunicarte.</p>
        <div class="wa-chooser-actions">
            <button type="button" id="waSalesBtn" class="wa-chooser-btn">
                <strong>Ventas de Vehículos</strong>
                <small>Cotizaciones, modelos nuevos y seminuevos</small>
            </button>
            <button type="button" id="waAfterSalesBtn" class="wa-chooser-btn">
                <strong>Taller y Posventa</strong>
                <small>Mantenimiento, citas y repuestos</small>
            </button>
            <button type="button" id="waCancelBtn" class="wa-chooser-btn wa-chooser-btn--cancel">Cerrar</button>
        </div>
    </div>
</div>

{{-- AVISO DE PRIVACIDAD --}}
<div id="consentBanner" class="consent-banner">
    <div class="consent-banner__inner">
        <p class="consent-banner__desc">
            Usamos cookies para mejorar tu navegación y atención comercial. Al continuar aceptas nuestros
            <a href="{{ route('terminos-condiciones') }}" target="_blank">Términos y Condiciones</a>.
        </p>
        <div class="consent-banner__actions">
            <button type="button" id="acceptConsentBtn" class="consent-btn consent-btn--accept">Aceptar</button>
        </div>
    </div>
</div>

<script src="{{ asset('js/main.js') }}?v=41"></script>
@yield('scripts')
</body>
</html>
