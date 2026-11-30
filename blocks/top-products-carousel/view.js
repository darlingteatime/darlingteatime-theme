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

            // Set up time-based autoscroll (consistent across 60Hz/120Hz+ displays)
            const pixelsPerSecond = 15;
            let exactScroll = track.scrollLeft;
            let lastTime = null;

            const autoScroll = (now) => {
                if (lastTime === null) {
                    lastTime = now;
                }
                const dt = Math.min((now - lastTime) / 1000, 0.1);
                lastTime = now;

                if (context.isAutoscrolling) {
                    exactScroll += pixelsPerSecond * dt;
                    const firstClone = track.children[items.length];
                    const loopWidth = firstClone ? firstClone.offsetLeft : track.scrollWidth / 2;
                    if (loopWidth > 0 && exactScroll >= loopWidth) {
                        exactScroll -= loopWidth;
                    }
                    track.scrollLeft = exactScroll;
                } else {
                    // Keep accumulator synced if the user manually scrolls while paused
                    exactScroll = track.scrollLeft;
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
