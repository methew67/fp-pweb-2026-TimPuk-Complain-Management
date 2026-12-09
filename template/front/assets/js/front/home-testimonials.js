(() => {
    'use strict';

    function initializeReviews() {
        const section = document.getElementById('customer-reviews');
        if (!section) return;

        const slides = Array.from(section.querySelectorAll('.review-slide[data-review]'));
        const previous = section.querySelector('#review-previous');
        const next = section.querySelector('#review-next');
        const page = section.querySelector('#review-page');
        const status = section.querySelector('#review-status');
        const controls = section.querySelector('#review-controls');
        if (!slides.length || !previous || !next || !page || !status || !controls) return;

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let currentIndex = 0;
        let requestedIndex = 0;
        let renderVersion = 0;
        let animations = [];

        function updateControls() {
            // Keep boundary buttons focusable while preventing out-of-range actions.
            previous.setAttribute('aria-disabled', String(requestedIndex === 0));
            next.setAttribute('aria-disabled', String(requestedIndex === slides.length - 1));
        }

        function commitReview(index) {
            slides.forEach((slide, slideIndex) => {
                const active = slideIndex === index;
                slide.hidden = !active;
                slide.inert = !active;
            });
            currentIndex = index;
            page.textContent = `${index + 1} / ${slides.length}`;
            status.textContent = `Review ${index + 1} of ${slides.length}`;
        }

        async function showReview(index, animate = true) {
            requestedIndex = Math.max(0, Math.min(index, slides.length - 1));
            const destination = requestedIndex;
            const version = ++renderVersion;
            const outgoing = slides[currentIndex];
            const shouldAnimate = animate && !reducedMotion.matches &&
                typeof outgoing.animate === 'function';
            const style = shouldAnimate ? getComputedStyle(outgoing) : null;
            const outgoingStart = style ? { opacity: style.opacity, transform: style.transform } : null;

            // A newer request owns the transition, including an interrupted entrance.
            animations.forEach(animation => animation.cancel());
            animations = [];
            updateControls();

            if (shouldAnimate) {
                const exit = outgoing.animate([
                    outgoingStart,
                    { opacity: 0, transform: 'translateY(-8px)' }
                ], { duration: 140, easing: 'ease-in', fill: 'both' });
                animations = [exit];
                await exit.finished.catch(() => {});
                if (version !== renderVersion) return;
                exit.cancel();
                animations = [];
            }

            commitReview(destination);

            if (shouldAnimate) {
                const entrance = slides[destination].animate([
                    { opacity: 0, transform: 'translateY(12px)' },
                    { opacity: 1, transform: 'translateY(0)' }
                ], { duration: 280, easing: 'cubic-bezier(.2, .7, .2, 1)', fill: 'both' });
                animations = [entrance];
                await entrance.finished.catch(() => {});
                if (version !== renderVersion) return;
                entrance.cancel();
                animations = [];
            }
        }

        previous.addEventListener('click', () => {
            if (requestedIndex > 0) showReview(requestedIndex - 1);
        });
        next.addEventListener('click', () => {
            if (requestedIndex < slides.length - 1) showReview(requestedIndex + 1);
        });
        reducedMotion.addEventListener('change', () => {
            if (reducedMotion.matches) showReview(requestedIndex, false);
        });

        commitReview(0);
        updateControls();
        controls.hidden = false;
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeReviews, { once: true });
    } else {
        initializeReviews();
    }
})();
