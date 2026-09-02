/**
 * Vision Jeunesse Nouvelle — Homepage Hero Slider
 *
 * Dependency-free. Drives crossfade, the elapsed-time progress bars, autoplay
 * with genuine pause semantics, keyboard and touch navigation.
 *
 * Autoplay is suspended — not merely visually paused — whenever the user is
 * hovering, has focus inside the slider, has the tab in the background, or has
 * asked for reduced motion. An auto-advancing hero the visitor cannot stop is
 * an accessibility failure, so the pause control is real state, not a toggle
 * that gets overridden on the next tick.
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function initHero(root) {
        var slides = Array.prototype.slice.call(root.querySelectorAll('[data-hero-slide]'));
        if (slides.length === 0) {
            return;
        }

        var tabs      = Array.prototype.slice.call(root.querySelectorAll('[data-hero-goto]'));
        var prevBtn   = root.querySelector('[data-hero-prev]');
        var nextBtn   = root.querySelector('[data-hero-next]');
        var toggleBtn = root.querySelector('[data-hero-toggle]');
        var toggleIco = root.querySelector('[data-hero-toggle-icon]');
        var status    = root.querySelector('[data-hero-status]');

        var interval = parseInt(root.getAttribute('data-hero-interval'), 10);
        if (isNaN(interval) || interval < 2000) {
            interval = 6500;
        }

        var index      = 0;
        var userPaused = false;   // explicit: the visitor pressed pause
        var hovering   = false;
        var focused    = false;
        var rafId      = null;
        var startedAt  = 0;
        var elapsed    = 0;       // carried across transient pauses

        // A single slide needs no motion machinery at all
        var isStatic = slides.length < 2;

        function canAutoplay() {
            return !isStatic &&
                   !userPaused &&
                   !hovering &&
                   !focused &&
                   !document.hidden &&
                   !reduceMotion.matches;
        }

        function setProgress(fraction) {
            var active = tabs[index];
            if (active) {
                active.style.setProperty('--hero-progress', (fraction * 100).toFixed(2) + '%');
            }
        }

        function show(next, announce) {
            if (next === index || isStatic) {
                return;
            }

            var previous = index;
            index = (next + slides.length) % slides.length;

            slides[previous].classList.remove('is-active');
            slides[previous].setAttribute('aria-hidden', 'true');
            // `inert` keeps the hidden slide's links out of the tab order
            slides[previous].setAttribute('inert', '');

            slides[index].classList.add('is-active');
            slides[index].removeAttribute('aria-hidden');
            slides[index].removeAttribute('inert');

            tabs.forEach(function (tab, i) {
                tab.classList.toggle('is-active', i === index);
                tab.classList.toggle('is-done', i < index);
                if (i === index) {
                    tab.setAttribute('aria-current', 'true');
                } else {
                    tab.removeAttribute('aria-current');
                    tab.style.removeProperty('--hero-progress');
                }
            });

            elapsed = 0;
            setProgress(0);

            // Only announce when the visitor drove the change; narrating every
            // autoplay tick would be noise.
            if (announce && status) {
                status.textContent = 'Slide ' + (index + 1) + ' of ' + slides.length;
            }
        }

        function tick(now) {
            if (!canAutoplay()) {
                rafId = null;
                return;
            }

            if (!startedAt) {
                startedAt = now;
            }

            var current = elapsed + (now - startedAt);
            var fraction = Math.min(current / interval, 1);
            setProgress(fraction);

            if (fraction >= 1) {
                elapsed = 0;
                startedAt = 0;
                show(index + 1, false);
            }

            rafId = window.requestAnimationFrame(tick);
        }

        function play() {
            if (rafId !== null || !canAutoplay()) {
                return;
            }
            startedAt = 0;
            rafId = window.requestAnimationFrame(tick);
        }

        function halt(keepElapsed) {
            if (rafId !== null) {
                window.cancelAnimationFrame(rafId);
                rafId = null;
            }
            if (keepElapsed && startedAt) {
                elapsed += performance.now() - startedAt;
            } else if (!keepElapsed) {
                elapsed = 0;
                setProgress(0);
            }
            startedAt = 0;
        }

        function syncToggle() {
            if (!toggleBtn) {
                return;
            }
            var paused = userPaused || reduceMotion.matches;
            var label = paused
                ? toggleBtn.getAttribute('data-label-play')
                : toggleBtn.getAttribute('data-label-pause');
            toggleBtn.setAttribute('aria-label', label);
            toggleBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
            if (toggleIco) {
                toggleIco.className = paused ? 'bi bi-play-fill' : 'bi bi-pause-fill';
            }
        }

        // --- user navigation -------------------------------------------------

        function goTo(next) {
            halt(false);
            show(next, true);
            play();
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () { goTo(index - 1); });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () { goTo(index + 1); });
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                goTo(parseInt(tab.getAttribute('data-hero-goto'), 10) || 0);
            });
        });

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                userPaused = !userPaused;
                if (userPaused) {
                    halt(true);
                } else {
                    play();
                }
                syncToggle();
                if (status) {
                    status.textContent = userPaused ? 'Slideshow paused' : 'Slideshow playing';
                }
            });
        }

        // Hovering or focusing suspends autoplay but preserves elapsed time,
        // so the slide does not restart its countdown on a passing mouse.
        root.addEventListener('mouseenter', function () { hovering = true; halt(true); });
        root.addEventListener('mouseleave', function () { hovering = false; play(); });
        root.addEventListener('focusin',    function () { focused = true;  halt(true); });
        root.addEventListener('focusout',   function (e) {
            if (!root.contains(e.relatedTarget)) {
                focused = false;
                play();
            }
        });

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                halt(true);
            } else {
                play();
            }
        });

        // Arrow keys, once the slider holds focus
        root.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                goTo(index - 1);
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                goTo(index + 1);
            }
        });

        // Touch: horizontal swipe only, so vertical page scrolling is untouched
        var touchX = 0;
        var touchY = 0;
        var tracking = false;

        root.addEventListener('touchstart', function (e) {
            if (e.touches.length !== 1) { return; }
            touchX = e.touches[0].clientX;
            touchY = e.touches[0].clientY;
            tracking = true;
            halt(true);
        }, { passive: true });

        root.addEventListener('touchend', function (e) {
            if (!tracking) { return; }
            tracking = false;

            var dx = e.changedTouches[0].clientX - touchX;
            var dy = e.changedTouches[0].clientY - touchY;

            if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.5) {
                goTo(dx < 0 ? index + 1 : index - 1);
            } else {
                play();
            }
        }, { passive: true });

        // React to the visitor changing their motion preference mid-session
        var onMotionChange = function () {
            syncToggle();
            if (reduceMotion.matches) {
                halt(false);
            } else {
                play();
            }
        };
        if (typeof reduceMotion.addEventListener === 'function') {
            reduceMotion.addEventListener('change', onMotionChange);
        } else if (typeof reduceMotion.addListener === 'function') {
            reduceMotion.addListener(onMotionChange);
        }

        syncToggle();
        play();
    }

    /**
     * Transparent navbar while the hero is under it, solid once scrolled.
     * Applied from JS so that without JS the navbar simply stays solid.
     */
    function initHeaderOverHero(hero) {
        var navbar = document.querySelector('.navbar');
        if (!navbar) {
            return;
        }

        var threshold = 40;
        var ticking = false;

        function update() {
            navbar.classList.toggle('is-over-hero', window.scrollY < threshold);
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }, { passive: true });

        update();
    }

    function boot() {
        var heroes = document.querySelectorAll('[data-hero]');
        Array.prototype.forEach.call(heroes, initHero);

        if (heroes.length > 0) {
            initHeaderOverHero(heroes[0]);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
