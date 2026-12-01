/* =========================================
   TAMPA BAY RUNNERS
   SPONSORS CAROUSEL
========================================= */

(function () {

    'use strict';

    function initSponsorSlider(slider) {

        if (slider.classList.contains('is-initialized')) {
            return;
        }

        const viewport = slider.querySelector('.tbr-sponsors-viewport');
        const track = slider.querySelector('.tbr-sponsors-track');
        const navigation = slider.querySelector('.tbr-sponsors-navigation');
        const prev = slider.querySelector('.tbr-sponsors-prev');
        const next = slider.querySelector('.tbr-sponsors-next');
        const dots = slider.querySelector('.tbr-sponsors-dots');

        if (!viewport || !track || !navigation || !prev || !next || !dots) {
            return;
        }

        const originals = Array.from(track.children).filter(
            el => el.classList.contains('tbr-sponsor-item')
        );

        const total = originals.length;

        if (!total) {
            return;
        }


        /* =========================================
           1. ACCESSIBLE STATUS
        ========================================= */

        let status = slider.querySelector('.tbr-sponsors-status');

        if (!status) {

            status = document.createElement('div');

            status.className = 'tbr-sponsors-status';

            status.setAttribute('role', 'status');
            status.setAttribute('aria-live', 'polite');
            status.setAttribute('aria-atomic', 'true');

            slider.appendChild(status);
        }

        slider.setAttribute('aria-roledescription', 'carousel');

        if (
            !slider.hasAttribute('aria-label') &&
            !slider.hasAttribute('aria-labelledby')
        ) {
            slider.setAttribute('aria-label', 'Our Sponsors');
        }


        /* =========================================
           2. SLIDER VARIABLES
        ========================================= */

        const motion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        let visible = 5;
        let clones = 0;
        let index = 0;
        let step = 0;

        let canSlide = false;
        let animating = false;
        let timer;
        let resizeTimer;

        let pointer = null;
        let dragging = false;
        let startX = 0;
        let startY = 0;
        let distance = 0;

        let suppressClick = false;
        let clickTimer;

        const dragThreshold = 8;
        const swipeThreshold = 50;

        const mod = n => ((n % total) + total) % total;

        const realIndex = () => mod(index - clones);

        const cards = () => Array.from(track.children).filter(
            el => el.classList.contains('tbr-sponsor-item')
        );


        /* =========================================
           3. INFINITE TRACK
        ========================================= */

        function cloneCard(card) {

            const copy = card.cloneNode(true);

            copy.classList.add('is-clone');

            copy.removeAttribute('id');

            copy.querySelectorAll('[id]').forEach(el => {
                el.removeAttribute('id');
            });

            copy.querySelectorAll('img').forEach(img => {
                img.loading = 'eager';
            });

            return copy;
        }

        function position(animate, offset = 0) {

            track.style.transition =
                animate && !motion.matches ? '' : 'none';

            track.style.transform =
                `translate3d(${-index * step + offset}px, 0, 0)`;
        }


        /* =========================================
           4. UPDATE PAGINATION DOTS
        ========================================= */

        function updateDots() {

            const page = Math.floor(realIndex() / visible);

            Array.from(dots.children).forEach((dot, i) => {

                dot.classList.toggle(
                    'is-active',
                    i === page
                );

                if (i === page) {

                    dot.setAttribute(
                        'aria-current',
                        'true'
                    );

                } else {

                    dot.removeAttribute(
                        'aria-current'
                    );
                }
            });
        }


        /* =========================================
           5. UPDATE ACCESSIBILITY
        ========================================= */

        function updateAccessibility() {

            cards().forEach((card, i) => {

                const shown = !canSlide || (
                    i >= index &&
                    i < index + visible
                );

                if (
                    !shown &&
                    card.contains(document.activeElement)
                ) {

                    next.focus({
                        preventScroll: true
                    });
                }

                card.toggleAttribute('inert', !shown);

                if (shown) {

                    card.removeAttribute('aria-hidden');

                } else {

                    card.setAttribute(
                        'aria-hidden',
                        'true'
                    );
                }

                card.querySelectorAll('a').forEach(link => {

                    if (shown) {

                        link.removeAttribute('tabindex');

                    } else {

                        link.setAttribute('tabindex', '-1');
                    }
                });
            });
        }


        /* =========================================
           6. SCREEN READER ANNOUNCEMENTS
        ========================================= */

        function announce() {

            if (!canSlide) {
                return;
            }

            const names = Array.from(
                { length: visible },
                (_, i) => {

                    const img = originals[
                        mod(realIndex() + i)
                    ].querySelector('img');

                    return img ? img.alt : '';

                }
            ).filter(Boolean);

            status.textContent =
                `Showing sponsors: ${names.join(', ')}. ` +
                `${total} sponsors in total.`;
        }


        /* =========================================
           7. BUILD PAGINATION DOTS
        ========================================= */

        function buildDots() {

            dots.replaceChildren();

            const totalPages = Math.ceil(total / visible);

            for (let i = 0; i < totalPages; i++) {

                const dot = document.createElement('button');

                dot.type = 'button';

                dot.className = 'tbr-sponsors-dot';

                dot.setAttribute(
                    'aria-label',
                    `Show sponsor group ${i + 1}`
                );

                if (track.id) {

                    dot.setAttribute(
                        'aria-controls',
                        track.id
                    );
                }

                dot.addEventListener('click', () => {

                    goTo(clones + i * visible);

                });

                dots.appendChild(dot);
            }

            updateDots();
        }


        /* =========================================
           8. COMPLETE SLIDE TRANSITION
        ========================================= */

        function finish() {

            if (!animating) {
                return;
            }

            clearTimeout(timer);

            const focusedCard =
                document.activeElement?.closest(
                    '.tbr-sponsor-item'
                );

            const focusedIndex =
                cards().indexOf(focusedCard);

            const focusedReal = focusedIndex >= 0
                ? mod(focusedIndex - clones)
                : -1;

            // Reposition to the original sponsor group.
            index = clones + realIndex();

            position(false);

            void track.offsetWidth;

            animating = false;

            updateDots();

            // Preserve keyboard focus when wrapping.
            if (focusedReal >= 0) {

                const replacement = cards()
                    .slice(index, index + visible)
                    .find((card, i) =>
                        mod(index + i - clones) === focusedReal
                    );

                if (
                    replacement &&
                    replacement !== focusedCard
                ) {

                    replacement.removeAttribute('inert');

                    replacement.removeAttribute(
                        'aria-hidden'
                    );

                    const link =
                        replacement.querySelector('a');

                    if (link) {

                        link.removeAttribute('tabindex');

                        link.focus({
                            preventScroll: true
                        });
                    }
                }
            }

            updateAccessibility();

            announce();
        }


        /* =========================================
           9. ANIMATE SLIDER
        ========================================= */

        function animate() {

            animating = true;

            void track.offsetWidth;

            position(true);

            updateDots();

            if (motion.matches) {

                finish();

                return;
            }

            clearTimeout(timer);

            // Fallback if transitionend does not fire.
            timer = setTimeout(finish, 600);
        }


        /* =========================================
           10. NAVIGATION CONTROLS
        ========================================= */

        function goTo(target) {

            if (
                !canSlide ||
                animating ||
                pointer !== null ||
                target === index
            ) {
                return;
            }

            index = target;

            animate();
        }

        prev.addEventListener('click', () => {

            goTo(index - 1);

        });

        next.addEventListener('click', () => {

            goTo(index + 1);

        });

        track.addEventListener('transitionend', event => {

            if (
                event.target === track &&
                event.propertyName === 'transform'
            ) {

                finish();
            }
        });


        /* =========================================
           11. KEYBOARD NAVIGATION
        ========================================= */

        navigation.addEventListener('keydown', event => {

            if (
                !canSlide ||
                animating ||
                pointer !== null
            ) {
                return;
            }

            const targets = {

                ArrowLeft: index - 1,

                ArrowRight: index + 1,

                Home: clones,

                End: clones + total - 1
            };

            if (
                Object.prototype.hasOwnProperty.call(
                    targets,
                    event.key
                )
            ) {

                event.preventDefault();

                goTo(targets[event.key]);
            }
        });


        /* =========================================
           12. RESET DRAG STATE
        ========================================= */

        function resetDrag() {

            const id = pointer;

            pointer = null;

            dragging = false;

            distance = 0;

            slider.classList.remove('is-dragging');

            if (
                id !== null &&
                viewport.hasPointerCapture(id)
            ) {

                viewport.releasePointerCapture(id);
            }
        }


        /* =========================================
           13. START MOUSE DRAG OR TOUCH SWIPE
        ========================================= */

        viewport.addEventListener('pointerdown', event => {

            if (
                !canSlide ||
                animating ||
                pointer !== null ||
                !event.isPrimary ||
                (
                    event.pointerType === 'mouse' &&
                    event.button !== 0
                )
            ) {
                return;
            }

            clearTimeout(clickTimer);

            suppressClick = false;

            pointer = event.pointerId;

            startX = event.clientX;

            startY = event.clientY;

            distance = 0;
        });


        /* =========================================
           14. MOVE SLIDER DURING DRAG
        ========================================= */

        window.addEventListener('pointermove', event => {

            if (
                pointer === null ||
                event.pointerId !== pointer
            ) {
                return;
            }

            const dx = event.clientX - startX;

            const dy = event.clientY - startY;

            if (!dragging) {

                // Preserve normal vertical page scrolling.
                if (
                    Math.abs(dy) > dragThreshold &&
                    Math.abs(dy) > Math.abs(dx)
                ) {

                    resetDrag();

                    return;
                }

                if (Math.abs(dx) < dragThreshold) {
                    return;
                }

                dragging = true;

                suppressClick = true;

                slider.classList.add('is-dragging');

                viewport.setPointerCapture(
                    event.pointerId
                );
            }

            if (event.cancelable) {

                event.preventDefault();
            }

            // Limit dragging to one sponsor position.
            distance = Math.max(
                -step,
                Math.min(step, dx)
            );

            position(false, distance);

        }, { passive: false });


        /* =========================================
           15. FINISH DRAGGING
        ========================================= */

        function endDrag(event, cancelled = false) {

            if (
                pointer === null ||
                event.pointerId !== pointer
            ) {
                return;
            }

            const wasDragging = dragging;

            const dx = distance;

            resetDrag();

            if (!wasDragging) {
                return;
            }

            clearTimeout(clickTimer);

            clickTimer = setTimeout(() => {

                suppressClick = false;

            }, 400);

            const threshold = Math.min(
                swipeThreshold,
                step * 0.25
            );

            if (!cancelled && dx <= -threshold) {

                index++;

            } else if (!cancelled && dx >= threshold) {

                index--;
            }

            // Advance or snap back into position.
            animate();
        }

        window.addEventListener('pointerup', event => {

            endDrag(event);

        });

        window.addEventListener('pointercancel', event => {

            endDrag(event, true);

        });

        viewport.addEventListener('lostpointercapture', event => {

            endDrag(event, true);

        });


        /* =========================================
           16. PREVENT NATIVE IMAGE DRAGGING
        ========================================= */

        viewport.addEventListener('dragstart', event => {

            if (canSlide) {

                event.preventDefault();
            }
        });


        /* =========================================
           17. PREVENT ACCIDENTAL LINK CLICKS
        ========================================= */

        viewport.addEventListener('click', event => {

            // Preserve keyboard-generated clicks.
            if (
                suppressClick &&
                event.detail !== 0
            ) {

                event.preventDefault();

                event.stopImmediatePropagation();

                suppressClick = false;
            }

        }, true);


        /* =========================================
           18. RESPONSIVE SLIDER SETUP
        ========================================= */

        function setup() {

            const previous = canSlide
                ? realIndex()
                : 0;

            const focused = document.activeElement;

            const oldCards = cards();

            const oldCardIndex = oldCards.indexOf(
                focused?.closest('.tbr-sponsor-item')
            );

            const focusedReal = oldCardIndex >= 0
                ? mod(oldCardIndex - clones)
                : -1;

            const navFocused =
                navigation.contains(focused);

            const dotIndex =
                Array.from(dots.children).indexOf(focused);

            clearTimeout(timer);

            resetDrag();

            animating = false;

            track.style.transition = 'none';

            track.style.transform = 'none';


            /* REMOVE EXISTING CLONES */

            track.querySelectorAll('.is-clone').forEach(el => {

                el.remove();

            });


            /* GET RESPONSIVE SETTINGS */

            visible = Math.max(
                1,
                parseInt(
                    getComputedStyle(slider).getPropertyValue(
                        '--sponsor-visible'
                    ),
                    10
                ) || 5
            );

            canSlide = total > visible;

            clones = canSlide ? visible : 0;

            index = canSlide
                ? clones + previous
                : 0;


            /* UPDATE SLIDER CLASSES */

            slider.classList.toggle(
                'has-slider',
                canSlide
            );

            slider.classList.toggle(
                'is-static',
                !canSlide
            );

            slider.classList.add(
                'is-initialized'
            );


            /* BUILD INFINITE LOOP */

            if (canSlide) {

                const before =
                    document.createDocumentFragment();

                const after =
                    document.createDocumentFragment();

                originals.slice(-clones).forEach(card => {

                    before.appendChild(
                        cloneCard(card)
                    );

                });

                originals.slice(0, clones).forEach(card => {

                    after.appendChild(
                        cloneCard(card)
                    );

                });

                track.prepend(before);

                track.append(after);
            }


            /* CALCULATE CARD DIMENSIONS */

            step =
                originals[0].getBoundingClientRect().width +
                (
                    parseFloat(
                        getComputedStyle(track).columnGap
                    ) || 0
                );

            viewport.scrollLeft = 0;

            position(false);


            /* SHOW OR HIDE NAVIGATION */

            navigation.hidden = !canSlide;

            if (canSlide) {

                buildDots();

            } else {

                dots.replaceChildren();

                status.textContent = '';
            }

            updateAccessibility();


            /* RESTORE SPONSOR LINK FOCUS */

            if (focusedReal >= 0) {

                const shown = cards().slice(
                    index,
                    index + (canSlide ? visible : total)
                );

                const replacement = shown.find(
                    (card, i) =>
                        mod(index + i - clones) === focusedReal
                );

                const link =
                    replacement?.querySelector('a');

                if (link) {

                    link.focus({
                        preventScroll: true
                    });

                } else if (canSlide) {

                    next.focus({
                        preventScroll: true
                    });
                }


            /* RESTORE NAVIGATION FOCUS */

            } else if (navFocused) {

                if (canSlide) {

                    const target = focused === prev
                        ? prev
                        : dotIndex >= 0
                            ? dots.children[
                                Math.min(
                                    dotIndex,
                                    dots.children.length - 1
                                )
                            ]
                            : next;

                    target?.focus({
                        preventScroll: true
                    });

                } else {

                    const link =
                        track.querySelector('a');

                    if (link) {

                        link.focus({
                            preventScroll: true
                        });

                    } else {

                        slider.tabIndex = -1;

                        slider.focus({
                            preventScroll: true
                        });
                    }
                }
            }
        }


        /* =========================================
           19. RESPONSIVE RESIZE HANDLING
        ========================================= */

        function resize() {

            clearTimeout(resizeTimer);

            resizeTimer = setTimeout(setup, 150);
        }

        window.addEventListener('resize', resize);

        if ('ResizeObserver' in window) {

            let lastWidth = viewport.clientWidth;

            new ResizeObserver(() => {

                if (viewport.clientWidth !== lastWidth) {

                    lastWidth = viewport.clientWidth;

                    resize();
                }

            }).observe(viewport);
        }


        /* =========================================
           20. START SLIDER
        ========================================= */

        setup();
    }


    /* =========================================
       21. INITIALIZE ALL SPONSOR SLIDERS
    ========================================= */

    function init() {

        document.querySelectorAll(
            '.tbr-sponsors'
        ).forEach(initSponsorSlider);
    }


    /* =========================================
       22. WAIT FOR DOCUMENT TO LOAD
    ========================================= */

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            init
        );

    } else {

        init();
    }

})();