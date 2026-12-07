
/* ==================================================
   BANK SAMPAH DIGITAL
   INTERACTIVE EXPERIENCE V4
================================================== */

(function () {

    'use strict';

    function initializeExperience() {

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        const finePointer = window.matchMedia(
            '(hover: hover) and (pointer: fine)'
        );


        /* ==========================================
           ANIMATION STYLES
        ========================================== */

        const style = document.createElement('style');

        style.id = 'bsd-interactive-styles';

        style.textContent = `

            /* SCROLL PROGRESS */

            .bsd-scroll-progress {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 4px;
                z-index: 9999;
                pointer-events: none;

                background: linear-gradient(
                    90deg,
                    #15803D,
                    #65A30D,
                    #D9F99D
                );

                transform: scaleX(0);
                transform-origin: left center;

                box-shadow:
                    0 0 15px #84CC1670;
            }


            /* HERO CURSOR SPOTLIGHT */

            .bsd-spotlight {
                position: absolute;
                inset: 0;
                pointer-events: none;
                z-index: 0;

                background: radial-gradient(
                    380px circle at
                    var(--mouse-x, 50%)
                    var(--mouse-y, 50%),

                    rgba(132, 204, 22, 0.16),
                    transparent 75%
                );

                opacity: 0;
                transition: opacity 0.5s ease;
            }

            .hero-grid {
                position: relative;
                z-index: 1;
            }

            .hero:hover .bsd-spotlight {
                opacity: 1;
            }


            /* CARD SPOTLIGHT */

            .bsd-interactive-card {
                position: relative;
            }

            .bsd-card-light {
                position: absolute;
                inset: 0;
                border-radius: inherit;
                pointer-events: none;

                background: radial-gradient(
                    220px circle at
                    var(--card-x, 50%)
                    var(--card-y, 50%),

                    rgba(132, 204, 22, 0.14),
                    transparent 75%
                );

                opacity: 0;
                transition: opacity 0.35s ease;
            }

            .bsd-interactive-card:hover
            .bsd-card-light {
                opacity: 1;
            }


            /* MAGNETIC BUTTON */

            .bsd-magnetic {
                translate:
                    var(--magnetic-x, 0px)
                    var(--magnetic-y, 0px);

                transition:
                    translate 0.2s ease,
                    transform 0.4s ease,
                    box-shadow 0.4s ease,
                    background 0.3s ease;
            }


            /* ANIMATED NUMBER */

            .bsd-point-source {
                position: absolute !important;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip-path: inset(50%);
                white-space: nowrap;
            }

            .bsd-point-display {
                display: inline-block;
                font-variant-numeric: tabular-nums;
            }


            /* ACCESSIBILITY */

            @media (prefers-reduced-motion: reduce) {

                .bsd-spotlight,
                .bsd-card-light {
                    display: none !important;
                }

                .bsd-magnetic {
                    translate: none !important;
                    transition: none !important;
                }

                .bsd-scroll-progress {
                    box-shadow: none;
                }
            }

            @media (hover: none), (pointer: coarse) {

                .bsd-spotlight,
                .bsd-card-light {
                    display: none !important;
                }

                .bsd-magnetic {
                    translate: none !important;
                }
            }

        `;

        document.head.appendChild(style);


        /* ==========================================
           1. SCROLL PROGRESS BAR
        ========================================== */

        const progress = document.createElement('div');

        progress.className = 'bsd-scroll-progress';

        progress.setAttribute('aria-hidden', 'true');

        document.body.appendChild(progress);

        let scrollFrame = null;

        function updateScrollProgress() {

            const scrollTop = window.scrollY;

            const scrollHeight =
                document.documentElement.scrollHeight -
                window.innerHeight;

            const percentage = scrollHeight > 0

                ? Math.min(
                    1,
                    Math.max(0, scrollTop / scrollHeight)
                )

                : 0;

            progress.style.transform =
                `scaleX(${percentage})`;

            scrollFrame = null;
        }

        function requestProgressUpdate() {

            if (scrollFrame !== null) return;

            scrollFrame = requestAnimationFrame(
                updateScrollProgress
            );
        }

        window.addEventListener(
            'scroll',
            requestProgressUpdate,
            { passive: true }
        );

        window.addEventListener(
            'resize',
            requestProgressUpdate
        );

        window.addEventListener(
            'load',
            requestProgressUpdate
        );

        if ('ResizeObserver' in window) {

            const resizeObserver = new ResizeObserver(
                requestProgressUpdate
            );

            resizeObserver.observe(document.body);
        }

        updateScrollProgress();


        /* ==========================================
           2. HERO CURSOR SPOTLIGHT
        ========================================== */

        const hero = document.querySelector('.hero');

        if (hero) {

            const spotlight = document.createElement('div');

            spotlight.className = 'bsd-spotlight';

            spotlight.setAttribute('aria-hidden', 'true');

            hero.prepend(spotlight);

            hero.addEventListener('pointermove', event => {

                if (
                    reducedMotion.matches ||
                    !finePointer.matches
                ) return;

                const rect = hero.getBoundingClientRect();

                const x = event.clientX - rect.left;

                const y = event.clientY - rect.top;

                spotlight.style.setProperty(
                    '--mouse-x',
                    `${x}px`
                );

                spotlight.style.setProperty(
                    '--mouse-y',
                    `${y}px`
                );

            }, { passive: true });
        }


        /* ==========================================
           3. INTERACTIVE CARD SPOTLIGHT
        ========================================== */

        const cards = document.querySelectorAll(

            '.calculator,' +
            '.step-card,' +
            '.waste-card,' +
            '.reward-card,' +
            '.location-card'

        );

        cards.forEach(card => {

            card.classList.add('bsd-interactive-card');

            const light = document.createElement('div');

            light.className = 'bsd-card-light';

            light.setAttribute('aria-hidden', 'true');

            card.appendChild(light);

            card.addEventListener('pointermove', event => {

                if (
                    reducedMotion.matches ||
                    !finePointer.matches
                ) return;

                const rect = card.getBoundingClientRect();

                const x = event.clientX - rect.left;

                const y = event.clientY - rect.top;

                light.style.setProperty(
                    '--card-x',
                    `${x}px`
                );

                light.style.setProperty(
                    '--card-y',
                    `${y}px`
                );

            }, { passive: true });
        });


        /* ==========================================
           4. MAGNETIC BUTTON EFFECT
        ========================================== */

        const magneticButtons = document.querySelectorAll(

            '.hero-actions .btn,' +
            '.nav-actions .btn,' +
            '.cta-actions .btn'

        );

        magneticButtons.forEach(button => {

            button.classList.add('bsd-magnetic');

            function resetPosition() {

                button.style.setProperty(
                    '--magnetic-x',
                    '0px'
                );

                button.style.setProperty(
                    '--magnetic-y',
                    '0px'
                );
            }

            button.addEventListener('pointermove', event => {

                if (
                    reducedMotion.matches ||
                    !finePointer.matches
                ) {

                    resetPosition();

                    return;
                }

                const rect = button.getBoundingClientRect();

                const centerX = rect.left + rect.width / 2;

                const centerY = rect.top + rect.height / 2;

                const offsetX = event.clientX - centerX;

                const offsetY = event.clientY - centerY;

                const x = Math.max(
                    -5,
                    Math.min(5, offsetX * 0.08)
                );

                const y = Math.max(
                    -5,
                    Math.min(5, offsetY * 0.08)
                );

                button.style.setProperty(
                    '--magnetic-x',
                    `${x}px`
                );

                button.style.setProperty(
                    '--magnetic-y',
                    `${y}px`
                );

            }, { passive: true });

            button.addEventListener(
                'pointerleave',
                resetPosition
            );

            button.addEventListener(
                'blur',
                resetPosition
            );
        });


        /* ==========================================
           5. ANIMATED POINT COUNTER
        ========================================== */

        const pointSource = document.getElementById(
            'pointResult'
        );

        if (
            pointSource &&
            'MutationObserver' in window
        ) {

            const display = document.createElement('span');

            display.className = 'bsd-point-display';

            display.setAttribute('aria-hidden', 'true');

            display.textContent = pointSource.textContent;

            pointSource.after(display);

            pointSource.classList.add('bsd-point-source');


            function parsePoints(text) {

                return Number(
                    text.replace(/[^\d]/g, '')
                ) || 0;
            }


            let currentPoints = parsePoints(
                pointSource.textContent
            );

            let animationFrame = null;


            function animatePoints(target) {

                if (animationFrame !== null) {

                    cancelAnimationFrame(animationFrame);

                    animationFrame = null;
                }

                if (reducedMotion.matches) {

                    currentPoints = target;

                    display.textContent =
                        target.toLocaleString('id-ID');

                    return;
                }

                const start = currentPoints;

                const difference = target - start;

                const duration = 450;

                const startTime = performance.now();


                function animate(time) {

                    const elapsed = time - startTime;

                    const progress = Math.min(
                        elapsed / duration,
                        1
                    );

                    const easing = 1 - Math.pow(
                        1 - progress,
                        3
                    );

                    currentPoints = Math.round(
                        start + difference * easing
                    );

                    display.textContent =
                        currentPoints.toLocaleString('id-ID');

                    if (progress < 1) {

                        animationFrame =
                            requestAnimationFrame(animate);

                    } else {

                        currentPoints = target;

                        display.textContent =
                            target.toLocaleString('id-ID');

                        animationFrame = null;
                    }
                }

                animationFrame =
                    requestAnimationFrame(animate);
            }


            const pointObserver = new MutationObserver(
                () => {

                    const target = parsePoints(
                        pointSource.textContent
                    );

                    animatePoints(target);
                }
            );

            pointObserver.observe(pointSource, {

                childList: true,

                characterData: true,

                subtree: true

            });

            reducedMotion.addEventListener('change', () => {

                if (reducedMotion.matches) {
                    animatePoints(
                        parsePoints(pointSource.textContent)
                    );
                }
            });
        }


        /* ==========================================
           INITIALIZATION COMPLETE
        ========================================== */

        console.log(
            '%c Bank Sampah Digital — Interactive V4 ',
            'background:#15803D;' +
            'color:white;' +
            'padding:8px;' +
            'border-radius:6px;' +
            'font-weight:bold;'
        );

    }


    /* ==========================================
       RUN AFTER DOCUMENT IS READY
    ========================================== */

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeExperience,
            { once: true }
        );

    } else {

        initializeExperience();
    }

})();

