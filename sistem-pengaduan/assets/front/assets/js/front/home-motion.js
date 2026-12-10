(() => {
    "use strict";

    const page = document.querySelector(".td-page");
    const hero = document.querySelector(".hero");
    const art = document.querySelector(".hero-art");
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)");

    if (!page) return;

    // Reveal content once. The base page remains visible if this module or IO is unavailable.
    const revealTargets = Array.from(
        document.querySelectorAll(
            [
                ".topics-section .section-heading",
                ".topic-card",
                ".guides-layout",
                ".faq-intro",
                ".faq-list details",
                ".team-section .section-heading",
                ".team-member",
                ".team-chat-panel",
                ".support-panel",
                "[data-reveal]",
            ].join(", "),
        ),
    );

    let revealObserver;

    const reveal = (element) => {
        element.classList.add("is-revealed");
        if (revealObserver) revealObserver.unobserve(element);
    };

    const revealAll = () => {
        revealTargets.forEach(reveal);
        if (revealObserver) revealObserver.disconnect();
    };

    if ("IntersectionObserver" in window && !reducedMotion.matches) {
        revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) reveal(entry.target);
                });
            },
            { threshold: 0.08, rootMargin: "0px 0px -24px 0px" },
        );

        revealTargets.forEach((element) => {
            element.classList.add("reveal-on-scroll");

            // Stagger related siblings, rather than delaying entire sections.
            if (element.matches(".topic-card, .team-member, .faq-list details")) {
                const siblings = Array.from(element.parentElement.children).filter((sibling) =>
                    sibling.matches(".topic-card, .team-member, details"),
                );
                element.style.setProperty(
                    "--reveal-delay",
                    `${Math.min(siblings.indexOf(element) * 70, 210)}ms`,
                );
            }

            revealObserver.observe(element);
        });
        page.classList.add("motion-ready");

        // Keyboard navigation must never land on visually hidden content.
        page.addEventListener("focusin", (event) => {
            const element = event.target.closest(".reveal-on-scroll");
            if (element) reveal(element);
        });
    }

    reducedMotion.addEventListener("change", (event) => {
        if (event.matches) revealAll();
    });

    function attachArtworkPointer(surface, artwork, maxX, maxY, respectReducedMotion = false) {
        if (!surface || !artwork) return;
        let frameId = 0;
        let previousFrameTime = 0;
        const pointer = { x: 0, y: 0, targetX: 0, targetY: 0 };
        const canTrack = () => finePointer.matches && (!respectReducedMotion || !reducedMotion.matches);

        const writePointer = () => {
            artwork.style.setProperty("--pointer-x", `${pointer.x.toFixed(3)}px`);
            artwork.style.setProperty("--pointer-y", `${pointer.y.toFixed(3)}px`);
        };

        const stopPointer = () => {
            if (frameId) window.cancelAnimationFrame(frameId);
            frameId = 0;
            previousFrameTime = 0;
            pointer.x = pointer.y = pointer.targetX = pointer.targetY = 0;
            writePointer();
        };

        // Interpolation stops when settled; ambient movement runs independently in CSS.
        const stepPointer = (time) => {
            frameId = 0;
            if (!canTrack()) {
                stopPointer();
                return;
            }

            const elapsed = previousFrameTime ? Math.min(time - previousFrameTime, 50) : 16.67;
            previousFrameTime = time;
            const easing = 1 - Math.exp(-elapsed / 110);
            pointer.x += (pointer.targetX - pointer.x) * easing;
            pointer.y += (pointer.targetY - pointer.y) * easing;

            if (
                Math.abs(pointer.targetX - pointer.x) < 0.025 &&
                Math.abs(pointer.targetY - pointer.y) < 0.025
            ) {
                pointer.x = pointer.targetX;
                pointer.y = pointer.targetY;
                previousFrameTime = 0;
                writePointer();
                return;
            }

            writePointer();
            frameId = window.requestAnimationFrame(stepPointer);
        };

        const requestPointerFrame = () => {
            if (!frameId && canTrack()) frameId = window.requestAnimationFrame(stepPointer);
        };

        surface.addEventListener("pointermove", (event) => {
            if (event.pointerType === "touch" || !canTrack()) return;
            const bounds = surface.getBoundingClientRect();
            const clamp = (value) => Math.max(-1, Math.min(1, value));
            pointer.targetX = clamp(((event.clientX - bounds.left) / bounds.width) * 2 - 1) * maxX;
            pointer.targetY = clamp(((event.clientY - bounds.top) / bounds.height) * 2 - 1) * maxY;
            requestPointerFrame();
        }, { passive: true });

        const returnPointerToCenter = () => {
            pointer.targetX = pointer.targetY = 0;
            requestPointerFrame();
        };

        surface.addEventListener("pointerleave", returnPointerToCenter);
        surface.addEventListener("pointercancel", returnPointerToCenter);
        window.addEventListener("blur", returnPointerToCenter);
        finePointer.addEventListener("change", () => {
            if (!finePointer.matches) stopPointer();
        });
        if (respectReducedMotion) {
            reducedMotion.addEventListener("change", () => {
                if (reducedMotion.matches) stopPointer();
            });
        }
    }

    attachArtworkPointer(hero, art, 16, 12);
    attachArtworkPointer(
        document.querySelector(".support-panel"),
        document.querySelector(".support-art"),
        10, 8, true,
    );
})();
