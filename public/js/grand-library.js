(() => {
    const scene = document.getElementById('grandScene');
    if (!scene) return;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    // A small, bounded particle field; no canvas or animation library required.
    const dust = document.getElementById('glDust');
    if (dust && !reducedMotion) {
        const count = window.innerWidth < 700 ? 18 : 34;
        for (let i = 0; i < count; i++) {
            const particle = document.createElement('i');
            particle.style.left = `${Math.random() * 100}%`;
            particle.style.top = `${45 + Math.random() * 55}%`;
            particle.style.animationDelay = `${Math.random() * 12}s`;
            particle.style.animationDuration = `${9 + Math.random() * 12}s`;
            particle.style.opacity = `${0.2 + Math.random() * 0.5}`;
            dust.appendChild(particle);
        }
    }

    if (finePointer && !reducedMotion) {
        let frame = 0;
        scene.addEventListener('pointermove', (event) => {
            if (frame) cancelAnimationFrame(frame);
            frame = requestAnimationFrame(() => {
                const rect = scene.getBoundingClientRect();
                scene.style.setProperty('--mx', `${event.clientX - rect.left}px`);
                scene.style.setProperty('--my', `${event.clientY - rect.top}px`);
                const world = document.getElementById('glBookWorld');
                if (world) {
                    const x = (event.clientX / window.innerWidth - .5) * 5;
                    const y = (event.clientY / window.innerHeight - .5) * -4;
                    world.style.transform = `translate(-50%,-50%) rotateY(${x}deg) rotateX(${y}deg)`;
                }
            });
        }, { passive: true });
        scene.addEventListener('pointerleave', () => {
            scene.style.setProperty('--mx', '50%');
            scene.style.setProperty('--my', '40%');
            const world = document.getElementById('glBookWorld');
            if (world) world.style.transform = '';
        }, { passive: true });
    }

    const enter = document.getElementById('glEnter');
    if (enter && !reducedMotion) {
        enter.addEventListener('click', (event) => {
            // Preserve normal browser navigation (including open-in-new-tab and modifier keys).
            if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            const destination = enter.href;
            scene.classList.add('is-leaving');
            window.setTimeout(() => { window.location.href = destination; }, 720);
        });
    }
})();
