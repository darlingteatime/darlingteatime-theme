import { store, getContext, getElement } from '@wordpress/interactivity';

store('darlingteatime/top-products-carousel', {
    actions: {
        init: () => {
            const context = getContext();
            const { ref } = getElement();
            const track = ref; // Because data-wp-init is on the track div

            if (!track) return;

            // Clone the initial items to create an infinite loop effect
            const items = Array.from(track.children);
            items.forEach((item) => {
                const clone = item.cloneNode(true);
                // Remove interactive attributes on clones if necessary, though
                // for simple links it's usually fine.
                track.appendChild(clone);
            });

            // Respect user's reduced-motion preference
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            // Set up GPU-composited, sub-pixel time-based autoscroll
            const pixelsPerSecond = 25;
            let exactOffset = 0;
            let lastTime = null;

            const autoScroll = (now) => {
                if (lastTime === null) {
                    lastTime = now;
                }
                const dt = Math.min((now - lastTime) / 1000, 0.1);
                lastTime = now;

                if (context.isAutoscrolling) {
                    exactOffset += pixelsPerSecond * dt;
                    const firstClone = track.children[items.length];
                    const loopWidth = firstClone ? firstClone.offsetLeft : track.scrollWidth / 2;
                    if (loopWidth > 0 && exactOffset >= loopWidth) {
                        exactOffset -= loopWidth;
                    }
                    track.style.transform = `translate3d(${-exactOffset}px, 0, 0)`;
                }

                requestAnimationFrame(autoScroll);
            };

            // Start the loop
            requestAnimationFrame(autoScroll);
        },
        pauseAutoscroll: () => {
            const context = getContext();
            context.isAutoscrolling = false;
        },
        resumeAutoscroll: () => {
            const context = getContext();
            context.isAutoscrolling = true;
        }
    }
});
