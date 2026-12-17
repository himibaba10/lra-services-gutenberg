import { store, getContext, getElement } from '@wordpress/interactivity';

store('lra/counter', {
    callbacks: {
        animate: () => {
            const { ref } = getElement();
            const { from, to, duration, decimals } = getContext();
            const output = ref.querySelector('.lra-counter__value');

            if (!output || !duration || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return undefined;
            }

            const format = new Intl.NumberFormat(document.documentElement.lang || 'en-GB', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals,
            });
            const finalText = output.textContent;
            let frame = 0;

            // Count once, the first time the number is on screen.
            const observer = new IntersectionObserver(([entry]) => {
                if (!entry.isIntersecting) {
                    return;
                }
                observer.disconnect();

                let start = 0;
                const tick = (now) => {
                    start = start || now;
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 0.5 - Math.cos(progress * Math.PI) / 2;
                    output.textContent = progress < 1 ? format.format(from + (to - from) * eased) : finalText;
                    if (progress < 1) {
                        frame = window.requestAnimationFrame(tick);
                    }
                };
                output.textContent = format.format(from);
                frame = window.requestAnimationFrame(tick);
            }, { threshold: 0.5 });

            observer.observe(ref);

            return () => {
                observer.disconnect();
                window.cancelAnimationFrame(frame);
            };
        },
    },
});
