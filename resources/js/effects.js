/*
 * Visual effects of the application:
 *  - [data-tilt]: 3D tilt following the pointer, with a light spot (--mx / --my);
 *  - [data-reveal]: elements fading in when they enter the viewport.
 * The motion is disabled when the user asks the system to reduce it.
 */

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Lets the CSS hide the [data-reveal] elements until they are revealed.
document.documentElement.classList.add('has-effects');

/** Tilts the element in 3D towards the pointer, and moves its light spot. */
function tilt(element) {
    const strength = 8;

    element.addEventListener('pointermove', (event) => {
        const box = element.getBoundingClientRect();
        const x = (event.clientX - box.left) / box.width;
        const y = (event.clientY - box.top) / box.height;
        element.style.setProperty('--mx', `${x * 100}%`);
        element.style.setProperty('--my', `${y * 100}%`);
        if (! reducedMotion) {
            element.style.transform =
                `perspective(900px) rotateX(${(0.5 - y) * strength}deg) rotateY(${(x - 0.5) * strength}deg)`;
        }
    });

    element.addEventListener('pointerleave', () => {
        element.style.transform = '';
    });
}

/** Reveals the elements when they enter the viewport. */
function reveal(elements) {
    if (reducedMotion || ! ('IntersectionObserver' in window)) {
        elements.forEach((element) => element.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    elements.forEach((element) => observer.observe(element));
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-tilt]').forEach(tilt);
    reveal(document.querySelectorAll('[data-reveal]'));
});
