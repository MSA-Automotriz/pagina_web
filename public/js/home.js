/**
 * MSA Automotriz — Script de Home
 */
(function () {
    'use strict';

    const hero = document.getElementById('heroBanner');
    if (!hero) return;

    const slides = Array.from(hero.querySelectorAll('.hero-banner__slide'));
    const tabs = Array.from(hero.querySelectorAll('.hero-banner__tab'));
    const prevBtn = document.getElementById('heroPrev');
    const nextBtn = document.getElementById('heroNext');

    if (slides.length <= 1) return;

    const duration = parseInt(hero.dataset.interval || '5000', 10);
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    hero.style.setProperty('--hero-duration', duration + 'ms');

    let current = 0;
    let timerId = null;
    let remaining = duration;
    let startTime = null;
    let isPaused = false;

    function restartProgress(tabEl) {
        const fill = tabEl.querySelector('.hero-banner__tab-fill');
        if (!fill) return;
        fill.style.animation = 'none';
        void fill.offsetWidth;
        fill.style.animation = '';
    }

    function goTo(index, resetTimer = true) {
        const nextIndex = (index + slides.length) % slides.length;
        if (nextIndex === current && !resetTimer) return;

        slides[current].classList.remove('is-active');
        slides[current].setAttribute('aria-hidden', 'true');

        tabs[current].classList.remove('is-active');
        tabs[current].setAttribute('aria-selected', 'false');

        current = nextIndex;

        slides[current].classList.add('is-active');
        slides[current].setAttribute('aria-hidden', 'false');

        tabs[current].classList.add('is-active');
        tabs[current].setAttribute('aria-selected', 'true');
        restartProgress(tabs[current]);

        if (resetTimer) {
            remaining = duration;
            scheduleNext();
        }
    }

    function clearTimer() {
        if (timerId) {
            clearTimeout(timerId);
            timerId = null;
        }
    }

    function scheduleNext() {
        clearTimer();
        if (reducedMotion || isPaused) return;
        startTime = Date.now();
        timerId = setTimeout(() => {
            goTo(current + 1, true);
        }, remaining);
    }

    function pause() {
        if (isPaused || reducedMotion) return;
        isPaused = true;
        hero.classList.add('is-paused');
        clearTimer();
        if (startTime !== null) {
            remaining = Math.max(250, remaining - (Date.now() - startTime));
        }
    }

    function resume() {
        if (!isPaused || reducedMotion) return;
        isPaused = false;
        hero.classList.remove('is-paused');
        scheduleNext();
    }

    // Botones anterior / siguiente
    if (prevBtn) prevBtn.addEventListener('click', () => goTo(current - 1, true));
    if (nextBtn) nextBtn.addEventListener('click', () => goTo(current + 1, true));

    // Tabs inferiores
    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const target = parseInt(tab.dataset.target || '0', 10);
            goTo(target, true);
        });
    });

    // Pausa solo al cambiar de pestaña del navegador
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) pause();
        else resume();
    });

    // Soporte táctil (swipe)
    let touchStartX = 0;
    let touchStartY = 0;

    hero.addEventListener('touchstart', (e) => {
        if (e.touches.length !== 1) return;
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
        pause();
    }, { passive: true });

    hero.addEventListener('touchend', (e) => {
        const dx = e.changedTouches[0].clientX - touchStartX;
        const dy = e.changedTouches[0].clientY - touchStartY;
        resume();
        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
            if (dx < 0) goTo(current + 1, true);
            else goTo(current - 1, true);
        }
    }, { passive: true });

    // Navegación con teclado cuando el foco está dentro del banner
    hero.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            e.preventDefault();
            goTo(current - 1, true);
        } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            goTo(current + 1, true);
        }
    });

    // Arrancar autoplay
    scheduleNext();

    // ----------------------------------------------------------------------
    // Showroom Interactivo: Modelos Destacados
    // ----------------------------------------------------------------------
    const stage = document.getElementById('showroomStage');
    const filterButtons = Array.from(document.querySelectorAll('#modelosDestacados .showroom-pill'));
    const thumbs = Array.from(document.querySelectorAll('#showroomRail .showroom-thumb'));

    if (stage && thumbs.length) {
        const elWatermark = document.getElementById('showroomWatermark');
        const elCounter = document.getElementById('showroomCounter');
        const elType = document.getElementById('showroomType');
        const elImg = document.getElementById('showroomImg');
        const elBrand = document.getElementById('showroomBrand');
        const elName = document.getElementById('showroomName');
        const elDesc = document.getElementById('showroomDesc');
        const elPriceBox = document.getElementById('showroomPriceBox');
        const elPriceMain = document.getElementById('showroomPriceMain');
        const elPriceAlt = document.getElementById('showroomPriceAlt');
        const elDetailLink = document.getElementById('showroomDetailLink');
        const elQuoteLink = document.getElementById('showroomQuoteLink');
        const btnPrev = document.getElementById('showroomPrev');
        const btnNext = document.getElementById('showroomNext');

        let visibleThumbs = thumbs.slice();
        let activePos = 0;
        let switchTimer = null;

        function pad2(n) {
            return String(n).padStart(2, '0');
        }

        function renderModel(thumbEl, animate = true) {
            if (!thumbEl) return;
            let data;
            try {
                data = JSON.parse(thumbEl.dataset.model || '{}');
            } catch (_) {
                return;
            }

            thumbs.forEach((t) => {
                const isAct = t === thumbEl;
                t.classList.toggle('is-active', isAct);
                t.setAttribute('aria-selected', isAct ? 'true' : 'false');
            });

            const posInVisible = visibleThumbs.indexOf(thumbEl);
            if (posInVisible !== -1) activePos = posInVisible;

            const applyContent = () => {
                if (elWatermark) elWatermark.textContent = data.marca || '';
                if (elCounter) {
                    elCounter.innerHTML = '<strong>' + pad2(activePos + 1) + '</strong> / ' + pad2(visibleThumbs.length);
                }
                if (elType) elType.textContent = data.tipo || 'Destacado';
                if (elBrand) elBrand.textContent = data.marca || '';
                if (elName) elName.textContent = data.nombre || '';
                if (elDesc) elDesc.textContent = data.descripcion || '';

                if (elImg && data.imagen) {
                    elImg.src = data.imagen;
                    elImg.alt = (data.marca ? data.marca + ' ' : '') + (data.nombre || '');
                }

                if (elPriceBox && elPriceMain && elPriceAlt) {
                    const labelEl = elPriceBox.querySelector('.showroom__price-label');
                    if (data.precio_dolares || data.precio) {
                        if (labelEl) labelEl.textContent = 'Precio desde';
                        elPriceMain.classList.remove('showroom__price-main--consult');
                        elPriceMain.textContent = data.precio_dolares || data.precio;
                        if (data.precio_dolares && data.precio) {
                            elPriceAlt.textContent = 'ó ' + data.precio;
                            elPriceAlt.style.display = '';
                        } else {
                            elPriceAlt.textContent = '';
                            elPriceAlt.style.display = 'none';
                        }
                    } else {
                        if (labelEl) labelEl.textContent = 'Disponibilidad inmediata';
                        elPriceMain.classList.add('showroom__price-main--consult');
                        elPriceMain.textContent = 'Consultar precio';
                        elPriceAlt.textContent = '';
                        elPriceAlt.style.display = 'none';
                    }
                }

                if (elDetailLink && data.url) elDetailLink.href = data.url;
                if (elQuoteLink && data.cotizar_url) elQuoteLink.href = data.cotizar_url;

                stage.classList.remove('is-switching');
            };

            if (!animate) {
                applyContent();
                return;
            }

            clearTimeout(switchTimer);
            stage.classList.add('is-switching');
            switchTimer = setTimeout(applyContent, 170);
        }

        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                renderModel(thumb, true);
            });
        });

        if (btnPrev) {
            btnPrev.addEventListener('click', () => {
                if (visibleThumbs.length <= 1) return;
                const nextPos = (activePos - 1 + visibleThumbs.length) % visibleThumbs.length;
                renderModel(visibleThumbs[nextPos], true);
            });
        }

        if (btnNext) {
            btnNext.addEventListener('click', () => {
                if (visibleThumbs.length <= 1) return;
                const nextPos = (activePos + 1) % visibleThumbs.length;
                renderModel(visibleThumbs[nextPos], true);
            });
        }

        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.dataset.filter || 'all';
                filterButtons.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-selected', active ? 'true' : 'false');
                });

                visibleThumbs = [];
                thumbs.forEach((t) => {
                    const match = selected === 'all' || t.dataset.brand === selected;
                    t.classList.toggle('is-hidden', !match);
                    if (match) visibleThumbs.push(t);
                });

                if (visibleThumbs.length) {
                    renderModel(visibleThumbs[0], true);
                }
            });
        });

        // Swipe táctil sobre el escenario en móvil
        let srTouchX = 0;
        let srTouchY = 0;
        stage.addEventListener('touchstart', (e) => {
            if (e.touches.length !== 1) return;
            srTouchX = e.touches[0].clientX;
            srTouchY = e.touches[0].clientY;
        }, { passive: true });

        stage.addEventListener('touchend', (e) => {
            if (visibleThumbs.length <= 1) return;
            const dx = e.changedTouches[0].clientX - srTouchX;
            const dy = e.changedTouches[0].clientY - srTouchY;
            if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
                const nextPos = dx < 0
                    ? (activePos + 1) % visibleThumbs.length
                    : (activePos - 1 + visibleThumbs.length) % visibleThumbs.length;
                renderModel(visibleThumbs[nextPos], true);
            }
        }, { passive: true });
    }
})();
