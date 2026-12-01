
/* =========================================
   TAMPA BAY RUNNERS
   SPONSORS - INFINITE SLIDER
========================================= */

(function () {

    'use strict';


    /* =========================================
       1. INITIALIZE SPONSOR SLIDERS
    ========================================= */

    function initSponsorSliders() {

        const sliders = document.querySelectorAll(
            '.tbr-sponsors'
        );

        sliders.forEach(initSponsorSlider);
    }


    /* =========================================
       2. INDIVIDUAL SLIDER
    ========================================= */

    function initSponsorSlider(slider) {

        // Prevent duplicate initialization.
        if (slider.classList.contains('is-initialized')) {
            return;
        }

        const viewport = slider.querySelector(
            '.tbr-sponsors-viewport'
        );

        const track = slider.querySelector(
            '.tbr-sponsors-track'
        );

        const navigation = slider.querySelector(
            '.tbr-sponsors-navigation'
        );

        const prevButton = slider.querySelector(
            '.tbr-sponsors-prev'
        );

        const nextButton = slider.querySelector(
            '.tbr-sponsors-next'
        );

        const dotsContainer = slider.querySelector(
            '.tbr-sponsors-dots'
        );

        // Confirm all required elements exist.
        if (
            !viewport ||
            !track ||
            !navigation ||
            !prevButton ||
            !nextButton ||
            !dotsContainer
        ) {
            return;
        }

        const originalSlides = Array.from(
            track.children
        ).filter(function (item) {
            return item.classList.contains(
                'tbr-sponsor-item'
            );
        });

        const totalSlides = originalSlides.length;

        if (!totalSlides) {
            return;
        }


        /* =========================================
           3. SLIDER VARIABLES
        ========================================= */

        let visibleSlides = 5;
        let cloneCount = 0;
        let currentIndex = 0;
        let slideWidth = 0;
        let slideGap = 0;
        let isAnimating = false;
        let canSlide = false;
        let resizeTimer;
        let transitionTimer;

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );


        /* =========================================
           4. GET RESPONSIVE SETTINGS
        ========================================= */

        function getVisibleSlides() {

            const styles = window.getComputedStyle(
                slider
            );

            const value = parseInt(
                styles.getPropertyValue(
                    '--sponsor-visible'
                ),
                10
            );

            return Math.max(1, value || 5);
        }


        /* =========================================
           5. CREATE TEMPORARY CLONES
        ========================================= */

        function createClone(slide) {

            const clone = slide.cloneNode(true);

            clone.classList.add('is-clone');

            clone.setAttribute(
                'aria-hidden',
                'true'
            );

            // Prevent duplicate keyboard focus.
            clone.querySelectorAll(
                'a, button, input, select, textarea, [tabindex]'
            ).forEach(function (element) {

                element.setAttribute(
                    'tabindex',
                    '-1'
                );

            });

            // Prevent duplicate HTML IDs.
            clone.removeAttribute('id');

            clone.querySelectorAll('[id]').forEach(
                function (element) {
                    element.removeAttribute('id');
                }
            );

            // Ensure cloned logos are ready to display.
            clone.querySelectorAll('img').forEach(
                function (image) {
                    image.loading = 'eager';
                }
            );

            return clone;
        }


        /* =========================================
           6. REMOVE EXISTING CLONES
        ========================================= */

        function removeClones() {

            track.querySelectorAll(
                '.is-clone'
            ).forEach(function (clone) {

                clone.remove();

            });
        }


        /* =========================================
           7. BUILD INFINITE TRACK
        ========================================= */

        function buildClones() {

            cloneCount = visibleSlides;

            const before = document.createDocumentFragment();
            const after = document.createDocumentFragment();

            originalSlides
                .slice(-cloneCount)
                .forEach(function (slide) {

                    before.appendChild(
                        createClone(slide)
                    );

                });

            originalSlides
                .slice(0, cloneCount)
                .forEach(function (slide) {

                    after.appendChild(
                        createClone(slide)
                    );

                });

            track.insertBefore(
                before,
                track.firstChild
            );

            track.appendChild(after);
        }


        /* =========================================
           8. CALCULATE CARD DIMENSIONS
        ========================================= */

        function calculateDimensions() {

            slideWidth = originalSlides[0]
                .getBoundingClientRect().width;

            const styles = window.getComputedStyle(
                track
            );

            slideGap = parseFloat(
                styles.columnGap
            ) || 0;
        }


        /* =========================================
           9. POSITION SLIDER TRACK
        ========================================= */

        function setPosition(animate) {

            const distance = currentIndex *
                (slideWidth + slideGap);

            track.style.transition =
                animate && !reducedMotion.matches
                    ? ''
                    : 'none';

            track.style.transform =
                'translate3d(' +
                (-distance) +
                'px, 0, 0)';
        }


        /* =========================================
           10. GET CURRENT ORIGINAL INDEX
        ========================================= */

        function getRealIndex() {

            return (
                (
                    (currentIndex - cloneCount) %
                    totalSlides
                ) + totalSlides
            ) % totalSlides;
        }


        /* =========================================
           11. CREATE PAGINATION DOTS
        ========================================= */

        function buildDots() {

            dotsContainer.innerHTML = '';

            const totalPages = Math.ceil(
                totalSlides / visibleSlides
            );

            for (let i = 0; i < totalPages; i++) {

                const dot = document.createElement(
                    'button'
                );

                dot.type = 'button';

                dot.className =
                    'tbr-sponsors-dot';

                dot.setAttribute(
                    'aria-label',
                    'Show sponsor group ' + (i + 1)
                );

                dot.addEventListener(
                    'click',
                    function () {

                        if (isAnimating || !canSlide) {
                            return;
                        }

                        const targetIndex =
                            i * visibleSlides;

                        if (targetIndex === getRealIndex()) {
                            return;
                        }

                        currentIndex =
                            cloneCount + targetIndex;

                        animateTrack();
                    }
                );

                dotsContainer.appendChild(dot);
            }

            updateDots();
        }


        /* =========================================
           12. UPDATE ACTIVE PAGINATION DOT
        ========================================= */

        function updateDots() {

            const activePage = Math.floor(
                getRealIndex() / visibleSlides
            );

            const dots = dotsContainer.querySelectorAll(
                '.tbr-sponsors-dot'
            );

            dots.forEach(function (dot, index) {

                const isActive = index === activePage;

                dot.classList.toggle(
                    'is-active',
                    isActive
                );

                if (isActive) {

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
           13. UPDATE KEYBOARD ACCESSIBILITY
        ========================================= */

        function updateAccessibility() {

            const slides = Array.from(
                track.querySelectorAll(
                    '.tbr-sponsor-item'
                )
            );

            slides.forEach(function (slide, index) {

                const isClone = slide.classList.contains(
                    'is-clone'
                );

                const isVisible = !canSlide || (
                    index >= currentIndex &&
                    index < currentIndex + visibleSlides
                );

                const isAccessible =
                    isVisible && !isClone;

                if (isAccessible) {

                    slide.removeAttribute(
                        'aria-hidden'
                    );

                } else {

                    slide.setAttribute(
                        'aria-hidden',
                        'true'
                    );

                }

                slide.querySelectorAll(
                    'a'
                ).forEach(function (link) {

                    if (isAccessible) {

                        link.removeAttribute(
                            'tabindex'
                        );

                    } else {

                        link.setAttribute(
                            'tabindex',
                            '-1'
                        );

                    }
                });
            });
        }


        /* =========================================
           14. COMPLETE SLIDE TRANSITION
        ========================================= */

        function finishTransition() {

            if (!isAnimating) {
                return;
            }

            window.clearTimeout(transitionTimer);

            // Reached the cloned slides at the end.
            if (
                currentIndex >=
                totalSlides + cloneCount
            ) {

                currentIndex -= totalSlides;

                setPosition(false);
            }

            // Reached the cloned slides at the start.
            if (currentIndex < cloneCount) {

                currentIndex += totalSlides;

                setPosition(false);
            }

            // Apply the instant repositioning.
            void track.offsetWidth;

            isAnimating = false;

            updateDots();
            updateAccessibility();
        }


        /* =========================================
           15. ANIMATE SLIDER
        ========================================= */

        function animateTrack() {

            isAnimating = true;

            // Ensure the previous position is applied.
            void track.offsetWidth;

            setPosition(true);
            updateDots();

            if (reducedMotion.matches) {

                finishTransition();
                return;

            }

            // Fallback if transitionend does not fire.
            window.clearTimeout(transitionTimer);

            transitionTimer = window.setTimeout(
                finishTransition,
                600
            );
        }


        /* =========================================
           16. NEXT AND PREVIOUS NAVIGATION
        ========================================= */

        function moveSlider(direction) {

            if (isAnimating || !canSlide) {
                return;
            }

            currentIndex += direction;

            animateTrack();
        }

        prevButton.addEventListener(
            'click',
            function () {
                moveSlider(-1);
            }
        );

        nextButton.addEventListener(
            'click',
            function () {
                moveSlider(1);
            }
        );

        track.addEventListener(
            'transitionend',
            function (event) {

                if (
                    event.target === track &&
                    event.propertyName === 'transform'
                ) {

                    finishTransition();

                }
            }
        );


        /* =========================================
           17. KEYBOARD ARROW NAVIGATION
        ========================================= */

        navigation.addEventListener(
            'keydown',
            function (event) {

                if (event.key === 'ArrowLeft') {

                    event.preventDefault();

                    moveSlider(-1);

                }

                if (event.key === 'ArrowRight') {

                    event.preventDefault();

                    moveSlider(1);

                }
            }
        );


        /* =========================================
           18. BUILD / REBUILD SLIDER
        ========================================= */

        function setupSlider() {

            const previousIndex = canSlide
                ? getRealIndex()
                : 0;

            window.clearTimeout(transitionTimer);

            isAnimating = false;

            track.style.transition = 'none';
            track.style.transform = 'none';

            removeClones();

            visibleSlides = getVisibleSlides();

            canSlide = totalSlides > visibleSlides;

            cloneCount = 0;
            currentIndex = 0;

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

            viewport.scrollLeft = 0;

            if (!canSlide) {

                navigation.hidden = true;

                dotsContainer.innerHTML = '';

                updateAccessibility();

                return;
            }

            buildClones();

            calculateDimensions();

            currentIndex =
                cloneCount + previousIndex;

            setPosition(false);

            navigation.hidden = false;

            buildDots();

            updateAccessibility();
        }


        /* =========================================
           19. RESPONSIVE RESIZE HANDLING
        ========================================= */

        function handleResize() {

            window.clearTimeout(resizeTimer);

            resizeTimer = window.setTimeout(
                setupSlider,
                150
            );
        }

        if ('ResizeObserver' in window) {

            const observer = new ResizeObserver(
                handleResize
            );

            observer.observe(viewport);

        }

        window.addEventListener(
            'resize',
            handleResize
        );


        /* =========================================
           20. START SLIDER
        ========================================= */

        setupSlider();
    }


    /* =========================================
       21. WAIT FOR DOCUMENT TO LOAD
    ========================================= */

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initSponsorSliders
        );

    } else {

        initSponsorSliders();

    }

})();
