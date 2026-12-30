/**
 * MSA Automotriz — Script Principal
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        // 1. Navbar scroll state
        const siteNavbar = document.getElementById('siteNavbar');
        function handleScroll() {
            if (!siteNavbar) return;
            siteNavbar.classList.toggle('navbar--scrolled', window.scrollY > 20);
        }
        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll();

        // 2. Mobile drawer
        const navToggle = document.getElementById('navToggle');
        const navLinks = document.getElementById('navLinks');
        if (navToggle && navLinks) {
            function closeMobileNav() {
                navToggle.classList.remove('open');
                navLinks.classList.remove('open');
                document.body.style.overflow = '';
            }

            navToggle.addEventListener('click', function (e) {
                e.stopPropagation();
                navToggle.classList.toggle('open');
                navLinks.classList.toggle('open');
            });

            navLinks.querySelectorAll('a:not(.nav-btn)').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 1024) closeMobileNav();
                });
            });

            document.addEventListener('click', function (e) {
                if (window.innerWidth <= 1024 && navLinks.classList.contains('open')) {
                    if (!navLinks.contains(e.target) && !navToggle.contains(e.target)) {
                        closeMobileNav();
                    }
                }
            });
        }

        // 3. Mobile accordions
        document.querySelectorAll('.nav-btn').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                if (window.innerWidth <= 1024) {
                    const item = this.closest('.nav-item');
                    const hasDropdown = item && (item.querySelector('.dropdown-menu') || item.querySelector('.megamenu'));
                    if (hasDropdown) {
                        e.preventDefault();
                        const wasOpen = item.classList.contains('open');
                        document.querySelectorAll('.nav-item').forEach(function (i) { i.classList.remove('open'); });
                        if (!wasOpen) item.classList.add('open');
                    }
                }
            });
        });

        // 4. Showroom Drawer (Megamenú)
        const megamenu = document.getElementById('dropMarcas');
        if (megamenu) {
            const marcaBtns = megamenu.querySelectorAll('.megamenu__marca-btn');
            const marcaPanels = megamenu.querySelectorAll('.megamenu__marca-panel');

            function activateMarca(slug) {
                marcaBtns.forEach(function (b) { b.classList.toggle('active', b.dataset.marca === slug); });
                marcaPanels.forEach(function (p) {
                    const isCurrent = p.id === 'mega-' + slug;
                    p.classList.toggle('active', isCurrent);
                    if (isCurrent) {
                        const activeTipo = p.querySelector('.megamenu__tipo-btn.active');
                        if (!activeTipo) {
                            const firstBtn = p.querySelector('.megamenu__tipo-btn');
                            if (firstBtn) {
                                firstBtn.classList.add('active');
                                const target = document.getElementById(firstBtn.dataset.panel);
                                if (target) target.classList.add('active');
                            }
                        }
                    }
                });
            }

            if (marcaBtns.length) activateMarca(marcaBtns[0].dataset.marca);

            marcaBtns.forEach(function (btn) {
                btn.addEventListener('mouseenter', function () { activateMarca(btn.dataset.marca); });
                btn.addEventListener('click', function () { activateMarca(btn.dataset.marca); });
            });

            megamenu.querySelectorAll('.megamenu__tipo-btn').forEach(function (btn) {
                function switchType(e) {
                    if (e) e.preventDefault();
                    const panelId = btn.dataset.panel;
                    const wrap = btn.closest('.megamenu__marca-panel');
                    if (!wrap) return;
                    wrap.querySelectorAll('.megamenu__tipo-btn').forEach(function (b) { b.classList.remove('active'); });
                    wrap.querySelectorAll('.megamenu__tipo-cards').forEach(function (p) { p.classList.remove('active'); });
                    btn.classList.add('active');
                    const target = document.getElementById(panelId);
                    if (target) target.classList.add('active');
                }
                btn.addEventListener('click', switchType);
                btn.addEventListener('mouseenter', switchType);
            });
        }

        // 5. WhatsApp chooser modal
        const chooser = document.getElementById('waChooser');
        const salesBtn = document.getElementById('waSalesBtn');
        const afterSalesBtn = document.getElementById('waAfterSalesBtn');
        const cancelBtn = document.getElementById('waCancelBtn');
        let lastWaHref = '';

        if (chooser && salesBtn && afterSalesBtn && cancelBtn) {
            function buildWaUrl(type) {
                const ventasPhone = '51966154210';
                const posventaPhone = '51946823182';
                const targetPhone = type === 'ventas' ? ventasPhone : posventaPhone;
                const baseMessage = type === 'ventas'
                    ? '¡Hola! Me gustaría comunicarme con un asesor de ventas de MSA Automotriz.'
                    : '¡Hola! Me gustaría comunicarme con el área de Taller y Posventa de MSA Automotriz.';
                try {
                    const parsed = new URL(lastWaHref, window.location.origin);
                    const existingText = parsed.searchParams.get('text');
                    const message = existingText ? baseMessage + '\n\n' + existingText : baseMessage;
                    return 'https://wa.me/' + targetPhone + '?text=' + encodeURIComponent(message);
                } catch (e) {
                    return 'https://wa.me/' + targetPhone + '?text=' + encodeURIComponent(baseMessage);
                }
            }

            function openChooser(href) {
                lastWaHref = href || '';
                chooser.classList.add('open');
                document.body.style.overflow = 'hidden';
            }

            function closeChooser() {
                chooser.classList.remove('open');
                document.body.style.overflow = '';
            }

            document.querySelectorAll('a[href*="wa.me"], a[href*="api.whatsapp.com/send"]').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    openChooser(link.getAttribute('href'));
                });
            });

            salesBtn.addEventListener('click', function () {
                window.open(buildWaUrl('ventas'), '_blank', 'noopener');
                closeChooser();
            });

            afterSalesBtn.addEventListener('click', function () {
                window.open(buildWaUrl('posventa'), '_blank', 'noopener');
                closeChooser();
            });

            cancelBtn.addEventListener('click', closeChooser);
            chooser.addEventListener('click', function (e) { if (e.target === chooser) closeChooser(); });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && chooser.classList.contains('open')) closeChooser();
            });
        }

        // 6. Consent banner
        const consentBanner = document.getElementById('consentBanner');
        const acceptConsentBtn = document.getElementById('acceptConsentBtn');
        if (consentBanner && acceptConsentBtn) {
            if (!localStorage.getItem('msa_terms_consent')) {
                setTimeout(function () { consentBanner.classList.add('show'); }, 1400);
            }
            acceptConsentBtn.addEventListener('click', function () {
                localStorage.setItem('msa_terms_consent', 'accepted');
                consentBanner.classList.remove('show');
            });
        }

        // 7. Scroll reveal
        const revealItems = document.querySelectorAll('[data-reveal]');
        if (revealItems.length) {
            const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduceMotion || !('IntersectionObserver' in window)) {
                revealItems.forEach(function (el) { el.classList.add('is-visible'); });
            } else {
                const observer = new IntersectionObserver(function (entries, obs) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
                revealItems.forEach(function (el) { observer.observe(el); });
            }
        }
    });
})();
