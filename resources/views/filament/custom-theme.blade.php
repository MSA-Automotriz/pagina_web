<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    /* ==========================================================================
       CUSTOM THEME — MSA AUTOMOTRIZ (FILAMENT 5 ADMIN PANEL)
       Paleta corporativa: #0a1628 · #122440 · #cf112c
       ========================================================================== */

    :root {
        --msa-navy: #0a1628;
        --msa-navy-2: #122440;
        --msa-red: #cf112c;
        --msa-red-hover: #a80d23;
        --msa-red-glow: rgba(207, 17, 44, 0.28);
    }

    body, .fi-body {
        font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
        -webkit-font-smoothing: antialiased;
    }

    .fi-header-heading,
    .fi-section-header-heading,
    .fi-wi-stats-overview-stat-value {
        font-family: 'Outfit', 'Inter', sans-serif !important;
        letter-spacing: -0.02em;
    }

    /* ── Banner de Bienvenida (Full-Width Navy Editorial) ── */
    .msa-dash-banner {
        width: 100%;
        background: linear-gradient(135deg, #0d1d36 0%, #13284a 60%, #1a3560 100%);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-left: 4px solid var(--msa-red);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 18px 40px rgba(5, 12, 24, 0.35);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }

    .msa-dash-banner__left {
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 0;
    }

    .msa-dash-banner__avatar {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--msa-red) 0%, #9b0b20 100%);
        display: grid;
        place-items: center;
        font-family: 'Outfit', sans-serif;
        font-size: 1.5rem;
        font-weight: 800;
        color: #ffffff;
        box-shadow: 0 8px 20px var(--msa-red-glow);
        flex-shrink: 0;
    }

    .msa-dash-banner__title-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 4px;
    }

    .msa-dash-banner__title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.45rem;
        font-weight: 800;
        margin: 0;
        color: #ffffff;
        line-height: 1.15;
        letter-spacing: -0.02em;
    }

    .msa-dash-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 4px 11px;
        border-radius: 999px;
    }

    .msa-dash-badge__dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .msa-dash-badge--admin {
        background: rgba(207, 17, 44, 0.2);
        border: 1px solid rgba(207, 17, 44, 0.5);
        color: #ff7a8f;
    }

    .msa-dash-badge--admin .msa-dash-badge__dot {
        background: var(--msa-red);
    }

    .msa-dash-badge--sales {
        background: rgba(59, 130, 246, 0.2);
        border: 1px solid rgba(59, 130, 246, 0.45);
        color: #93c5fd;
    }

    .msa-dash-badge--sales .msa-dash-badge__dot {
        background: #60a5fa;
    }

    .msa-dash-banner__sub {
        font-size: 0.88rem;
        color: rgba(255, 255, 255, 0.72);
        margin: 0;
        line-height: 1.45;
    }

    .msa-dash-banner__actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .msa-dash-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 9px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .msa-dash-btn--primary {
        background: var(--msa-red);
        color: #ffffff;
        box-shadow: 0 8px 20px var(--msa-red-glow);
    }

    .msa-dash-btn--primary:hover {
        background: var(--msa-red-hover);
        transform: translateY(-1px);
    }

    .msa-dash-btn--ghost {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #ffffff;
    }

    .msa-dash-btn--ghost:hover {
        background: rgba(255, 255, 255, 0.16);
        border-color: rgba(255, 255, 255, 0.3);
        transform: translateY(-1px);
    }

    /* ── Sidebar & Topbar Corporativos ── */
    .dark .fi-sidebar {
        background: #081222 !important;
        border-right: 1px solid rgba(255, 255, 255, 0.07) !important;
    }

    .dark .fi-topbar nav {
        background: rgba(10, 22, 40, 0.92) !important;
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.07) !important;
    }

    .dark .fi-body {
        background: #060e1b !important;
    }

    .fi-sidebar-item-active .fi-sidebar-item-btn {
        background: linear-gradient(135deg, var(--msa-red) 0%, var(--msa-red-hover) 100%) !important;
        color: #ffffff !important;
        box-shadow: 0 6px 16px var(--msa-red-glow) !important;
        border-radius: 10px !important;
    }

    .fi-sidebar-item-active .fi-sidebar-item-icon,
    .fi-sidebar-item-active .fi-sidebar-item-label {
        color: #ffffff !important;
        font-weight: 700 !important;
    }

    .fi-sidebar-group-label {
        font-family: 'Outfit', sans-serif !important;
        font-size: 0.7rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.1em !important;
        text-transform: uppercase !important;
    }

    /* ── Tarjetas de Estadísticas y Tablas ── */
    .fi-wi-stats-overview-stat,
    .fi-ta-ctn,
    .fi-section {
        border-radius: 14px !important;
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }

    .dark .fi-wi-stats-overview-stat,
    .dark .fi-ta-ctn,
    .dark .fi-section {
        background: #0d1a30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
    }

    .fi-wi-stats-overview-stat:hover {
        transform: translateY(-3px);
        border-color: rgba(207, 17, 44, 0.45) !important;
        box-shadow: 0 14px 30px rgba(0, 0, 0, 0.22) !important;
    }

    /* ── Pantalla de Login Corporativa ── */
    .fi-simple-layout {
        background: radial-gradient(circle at top right, #163057 0%, #0a1628 55%, #060d18 100%) !important;
    }

    .fi-simple-main-ctn .fi-simple-main {
        border-radius: 16px !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-top: 4px solid var(--msa-red) !important;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55) !important;
    }

    @media (max-width: 640px) {
        .msa-dash-banner {
            padding: 18px 16px;
        }

        .msa-dash-banner__actions {
            width: 100%;
        }

        .msa-dash-btn {
            flex: 1;
            padding: 9px 12px;
            font-size: 0.78rem;
        }
    }
</style>
