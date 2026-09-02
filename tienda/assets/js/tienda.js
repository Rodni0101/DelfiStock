(() => {
    const menu = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.main-nav');
    menu?.addEventListener('click', () => {
        const open = nav?.classList.toggle('open');
        menu.setAttribute('aria-expanded', String(Boolean(open)));
    });
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealItems = document.querySelectorAll('section, .product-card, .category-card');
    revealItems.forEach((item, index) => {
        item.classList.add('reveal-ready');
        item.style.transitionDelay = (Math.min(index % 5, 4) * 60) + 'ms';
    });
    if (reduceMotion || !('IntersectionObserver' in window)) {
        revealItems.forEach(item => item.classList.add('is-visible'));
    } else {
        const observer = new IntersectionObserver(entries => entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        }), { threshold: 0.12 });
        revealItems.forEach(item => observer.observe(item));
    }
    if (!reduceMotion) {
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('pointermove', event => {
                if (event.pointerType === 'touch') return;
                const box = card.getBoundingClientRect();
                const x = (event.clientX - box.left) / box.width - .5;
                const y = (event.clientY - box.top) / box.height - .5;
                card.style.setProperty('--ry', (x * 5).toFixed(2) + 'deg');
                card.style.setProperty('--rx', (-y * 5).toFixed(2) + 'deg');
                card.style.setProperty('--lift', '-7px');
            });
            card.addEventListener('pointerleave', () => {
                card.style.setProperty('--rx', '0deg');
                card.style.setProperty('--ry', '0deg');
                card.style.setProperty('--lift', '0px');
            });
        });
        const art = document.querySelector('.hero-art');
        let ticking = false;
        window.addEventListener('scroll', () => {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(() => {
                if (art) art.style.setProperty('--parallax-y', Math.min(window.scrollY * .08, 28) + 'px');
                ticking = false;
            });
        }, { passive: true });
    }
})();
