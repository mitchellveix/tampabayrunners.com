
/* =========================================
   TBR TESTIMONIALS CAROUSEL
========================================= */

(function () {

    'use strict';


    /* =========================================
       INITIALIZE TESTIMONIALS
    ========================================= */

    function initTestimonials() {

        const carousels = document.querySelectorAll(
            '.tbr-testimonials'
        );

        carousels.forEach(function (carousel) {

            initCarousel(carousel);

        });

    }


    /* =========================================
       INITIALIZE INDIVIDUAL CAROUSEL
    ========================================= */

    function initCarousel(carousel) {

        if (carousel.dataset.initialized === 'true') {
            return;
        }


        /* =====================================
           GET CAROUSEL ELEMENTS
        ===================================== */

        const slides = Array.from(
            carousel.querySelectorAll(
                '.tbr-testimonial-slide'
            )
        );

        const dots = Array.from(
            carousel.querySelectorAll(
                '.tbr-testimonials-dot'
            )
        );

        const prevButton = carousel.querySelector(
            '.tbr-testimonials-prev'
        );

        const nextButton = carousel.querySelector(
            '.tbr-testimonials-next'
        );

        const pauseButton = carousel.querySelector(
            '.tbr-testimonials-pause'
        );

        const controls = carousel.querySelector(
            '.tbr-testimonials-controls'
        );

        const slideContainer = carousel.querySelector(
            '.tbr-testimonials-slides'
        );


        /* =====================================
           VALIDATE CAROUSEL
        ===================================== */

        if (!slides.length || !slideContainer) {
            return;
        }

        carousel.dataset.initialized = 'true';


        /* =====================================
           CAROUSEL SETTINGS
        ===================================== */

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        const autoplay =
            carousel.dataset.autoplay === 'true';

        const interval = Math.max(
            3000,
            parseInt(carousel.dataset.interval, 10) || 7000
        );

        let currentIndex = 0;
        let timer = null;

        let userPaused = reducedMotion.matches;
        let isHovered = carousel.matches(':hover');

        let isFocused = carousel.contains(
            document.activeElement
        );


        /* =====================================
           SHOW TESTIMONIAL
        ===================================== */

        function showSlide(index) {

            currentIndex =
                ((index % slides.length) + slides.length)
                % slides.length;


            /* UPDATE SLIDES */

            slides.forEach(function (slide, i) {

                const active = i === currentIndex;

                slide.classList.toggle(
                    'is-active',
                    active
                );

                slide.hidden = !active;

                slide.setAttribute(
                    'aria-hidden',
                    active ? 'false' : 'true'
                );

            });


            /* UPDATE PAGINATION DOTS */

            dots.forEach(function (dot) {

                const dotIndex = parseInt(
                    dot.dataset.index,
                    10
                );

                const active = dotIndex === currentIndex;

                dot.classList.toggle(
                    'is-active',
                    active
                );

                dot.setAttribute(
                    'aria-current',
                    active ? 'true' : 'false'
                );

            });

        }


        /* =====================================
           PREVIOUS TESTIMONIAL
        ===================================== */

        function prevSlide() {

            showSlide(currentIndex - 1);

        }


        /* =====================================
           NEXT TESTIMONIAL
        ===================================== */

        function nextSlide() {

            showSlide(currentIndex + 1);

        }


        /* =====================================
           STOP AUTOPLAY
        ===================================== */

        function stopAutoplay() {

            if (timer !== null) {

                window.clearInterval(timer);

                timer = null;

            }

            slideContainer.setAttribute(
                'aria-live',
                'polite'
            );

        }


        /* =====================================
           START AUTOPLAY
        ===================================== */

        function startAutoplay() {

            stopAutoplay();

            if (
                !autoplay ||
                slides.length <= 1 ||
                userPaused ||
                isHovered ||
                isFocused ||
                document.hidden
            ) {
                return;
            }

            slideContainer.setAttribute(
                'aria-live',
                'off'
            );

            timer = window.setInterval(
                nextSlide,
                interval
            );

        }


        /* =====================================
           UPDATE PLAY / PAUSE BUTTON
        ===================================== */

        function updatePauseButton() {

            if (!pauseButton) {
                return;
            }

            const icon = pauseButton.querySelector(
                'span'
            );

            pauseButton.setAttribute(
                'aria-label',
                userPaused
                    ? 'Start automatic rotation'
                    : 'Pause automatic rotation'
            );

            if (icon) {

                icon.textContent = userPaused
                    ? '\u25B6'
                    : '\u275A\u275A';

            }

        }


        /* =====================================
           PAUSE AFTER MANUAL INTERACTION
        ===================================== */

        function pauseAfterInteraction() {

            if (!autoplay) {
                return;
            }

            userPaused = true;

            stopAutoplay();

            updatePauseButton();

        }


        /* =====================================
           SET INITIAL ACTIVE SLIDE
        ===================================== */

        showSlide(0);

        carousel.classList.add('is-ready');


        /* =====================================
           SINGLE TESTIMONIAL FALLBACK
        ===================================== */

        if (slides.length <= 1) {

            if (controls) {
                controls.hidden = true;
            }

            return;

        }


        /* =====================================
           PREVIOUS ARROW
        ===================================== */

        if (prevButton) {

            prevButton.addEventListener(
                'click',
                function () {

                    pauseAfterInteraction();

                    prevSlide();

                }
            );

        }


        /* =====================================
           NEXT ARROW
        ===================================== */

        if (nextButton) {

            nextButton.addEventListener(
                'click',
                function () {

                    pauseAfterInteraction();

                    nextSlide();

                }
            );

        }


        /* =====================================
           PAGINATION DOTS
        ===================================== */

        dots.forEach(function (dot) {

            dot.addEventListener(
                'click',
                function () {

                    const index = parseInt(
                        dot.dataset.index,
                        10
                    );

                    if (
                        !Number.isInteger(index) ||
                        index < 0 ||
                        index >= slides.length
                    ) {
                        return;
                    }

                    pauseAfterInteraction();

                    showSlide(index);

                }
            );

        });


        /* =====================================
           KEYBOARD NAVIGATION
        ===================================== */

        carousel.addEventListener(
            'keydown',
            function (event) {

                if (
                    !controls ||
                    !controls.contains(event.target)
                ) {
                    return;
                }

                if (event.key === 'ArrowLeft') {

                    event.preventDefault();

                    pauseAfterInteraction();

                    prevSlide();

                }

                if (event.key === 'ArrowRight') {

                    event.preventDefault();

                    pauseAfterInteraction();

                    nextSlide();

                }

            }
        );


        /* =====================================
           PLAY / PAUSE BUTTON
        ===================================== */

        if (pauseButton) {

            pauseButton.addEventListener(
                'click',
                function () {

                    userPaused = !userPaused;

                    updatePauseButton();

                    startAutoplay();

                }
            );

        }


        /* =====================================
           PAUSE ON MOUSE HOVER
        ===================================== */

        carousel.addEventListener(
            'mouseenter',
            function () {

                isHovered = true;

                stopAutoplay();

            }
        );

        carousel.addEventListener(
            'mouseleave',
            function () {

                isHovered = false;

                startAutoplay();

            }
        );


        /* =====================================
           PAUSE ON KEYBOARD FOCUS
        ===================================== */

        carousel.addEventListener(
            'focusin',
            function () {

                isFocused = true;

                stopAutoplay();

            }
        );

        carousel.addEventListener(
            'focusout',
            function (event) {

                if (
                    !carousel.contains(event.relatedTarget)
                ) {

                    isFocused = false;

                    startAutoplay();

                }

            }
        );


        /* =====================================
           PAUSE WHEN BROWSER TAB IS HIDDEN
        ===================================== */

        document.addEventListener(
            'visibilitychange',
            function () {

                if (document.hidden) {

                    stopAutoplay();

                } else {

                    startAutoplay();

                }

            }
        );


        /* =====================================
           REDUCED MOTION PREFERENCE
        ===================================== */

        function handleReducedMotion(event) {

            if (event.matches) {

                userPaused = true;

                stopAutoplay();

                updatePauseButton();

            }

        }

        if (
            typeof reducedMotion.addEventListener === 'function'
        ) {

            reducedMotion.addEventListener(
                'change',
                handleReducedMotion
            );

        } else if (
            typeof reducedMotion.addListener === 'function'
        ) {

            reducedMotion.addListener(
                handleReducedMotion
            );

        }


        /* =====================================
           SHOW CAROUSEL CONTROLS
        ===================================== */

        if (controls) {

            controls.hidden = false;

        }


        /* =====================================
           START CAROUSEL
        ===================================== */

        updatePauseButton();

        startAutoplay();

    }


    /* =========================================
       INITIALIZE ON PAGE LOAD
    ========================================= */

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initTestimonials
        );

    } else {

        initTestimonials();

    }

})();
