<x-filament-widgets::widget>
    @php
        $user = $this->getUser();
        $isAdmin = $user?->isAdmin();
        $cat = $user?->categoria_vendedor ?? 'todos';
        $catLabel = match($cat) {
            'autos' => 'Autos & SUVs',
            'motos' => 'Motos',
            'camiones' => 'Camiones & Pesados',
            default => 'Todas las Categorías',
        };
    @endphp

    <div class="msa-dash-banner">
        <div class="msa-dash-banner__left">
            <div class="msa-dash-banner__avatar">
                {{ strtoupper(substr($user?->name ?? 'M', 0, 1)) }}
            </div>

            <div class="msa-dash-banner__copy">
                <div class="msa-dash-banner__title-row">
                    <h2 class="msa-dash-banner__title">
                        ¡Hola, {{ $user?->name ?? 'Usuario' }}!
                    </h2>

                    @if($isAdmin)
                        <span class="msa-dash-badge msa-dash-badge--admin">
                            <span class="msa-dash-badge__dot"></span>
                            Administrador
                        </span>
                    @else
                        <span class="msa-dash-badge msa-dash-badge--sales">
                            <span class="msa-dash-badge__dot"></span>
                            Asesor Comercial &middot; {{ $catLabel }}
                        </span>
                    @endif
                </div>

                <p class="msa-dash-banner__sub">
                    @if($isAdmin)
                        Panel de Control Global MSA Automotriz &middot; Gestión de Catálogo, Ventas y Usuarios
                    @else
                        Estación de trabajo comercial &middot; Atiende tus cotizaciones y prospectos en tiempo real.
                    @endif
                </p>
            </div>
        </div>

        <div class="msa-dash-banner__actions">
            <a href="{{ url('/admin/contactos') }}" class="msa-dash-btn msa-dash-btn--primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <span>Ver Cotizaciones</span>
            </a>

            @if($isAdmin)
            <a href="{{ url('/admin/modelos') }}" class="msa-dash-btn msa-dash-btn--ghost">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                <span>Catálogo</span>
            </a>
            @endif

            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="msa-dash-btn msa-dash-btn--ghost">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                <span>Ver Sitio Web</span>
            </a>
        </div>
    </div>
</x-filament-widgets::widget>
