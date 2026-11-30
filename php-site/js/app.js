document.addEventListener('DOMContentLoaded', () => {
    // Search & Nav Drawers
    const searchToggle = document.getElementById('searchToggle');
    const searchDrawer = document.getElementById('searchDrawer');
    const menuToggle = document.getElementById('menuToggle');
    const navDrawer = document.getElementById('navDrawer');

    if (searchToggle && searchDrawer) {
        searchToggle.addEventListener('click', () => {
            const open = searchDrawer.classList.toggle('open');
            searchToggle.setAttribute('aria-expanded', String(open));
            if (open) {
                navDrawer?.classList.remove('open');
                searchDrawer.querySelector('input')?.focus();
            }
        });
    }

    if (menuToggle && navDrawer) {
        menuToggle.addEventListener('click', () => {
            const open = navDrawer.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', String(open));
            if (open) searchDrawer?.classList.remove('open');
        });
        navDrawer.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => navDrawer.classList.remove('open'));
        });
    }

    // News Carousel Controls
    const carousel = document.getElementById('newsCarousel');
    const prevBtn = document.getElementById('carouselPrev');
    const nextBtn = document.getElementById('carouselNext');

    if (carousel && prevBtn && nextBtn) {
        const step = () => Math.min(carousel.clientWidth * 0.8, 580);
        prevBtn.addEventListener('click', () => carousel.scrollBy({ left: -step(), behavior: 'smooth' }));
        nextBtn.addEventListener('click', () => carousel.scrollBy({ left: step(), behavior: 'smooth' }));
    }

    // Video Modal
    const videoModal = document.getElementById('videoModal');
    const videoFrame = document.getElementById('videoModalFrame');
    const closeModal = () => {
        if (!videoModal || !videoFrame) return;
        videoModal.classList.remove('open');
        videoFrame.innerHTML = '';
    };

    document.querySelectorAll('[data-vimeo-id]').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-vimeo-id');
            if (!id || !videoModal || !videoFrame) return;
            videoFrame.innerHTML = `<iframe src="https://player.vimeo.com/video/${id}?autoplay=1&dnt=1" allow="autoplay; fullscreen" allowfullscreen></iframe>`;
            videoModal.classList.add('open');
        });
    });

    document.getElementById('videoModalClose')?.addEventListener('click', closeModal);
    document.getElementById('videoModalCloseBtn')?.addEventListener('click', closeModal);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeModal();
    });

    // Hero Flowing Curtain Canvas (lightweight parametric wave)
    const canvas = document.getElementById('heroCanvas');
    if (canvas instanceof HTMLCanvasElement) {
        const ctx = canvas.getContext('2d');
        let t = 0;
        const resize = () => {
            canvas.width = canvas.offsetWidth * window.devicePixelRatio;
            canvas.height = canvas.offsetHeight * window.devicePixelRatio;
        };
        resize();
        window.addEventListener('resize', resize);

        const draw = () => {
            if (!ctx) return;
            const { width: w, height: h } = canvas;
            ctx.clearRect(0, 0, w, h);
            ctx.fillStyle = '#0a0a0a';
            ctx.fillRect(0, 0, w, h);

            const lines = 28;
            for (let i = 0; i < lines; i++) {
                ctx.beginPath();
                const ratio = i / lines;
                ctx.strokeStyle = `rgba(255, 255, 255, ${0.04 + ratio * 0.14})`;
                ctx.lineWidth = 1.2 * window.devicePixelRatio;
                for (let x = 0; x <= w; x += 24) {
                    const nx = x / w;
                    const y = h * (0.25 + ratio * 0.55) +
                        Math.sin(nx * 4.5 + t + ratio * 2.4) * h * 0.08 +
                        Math.cos(nx * 2.2 - t * 0.7 + ratio * 1.5) * h * 0.05;
                    if (x === 0) ctx.moveTo(x, y);
                    else ctx.lineTo(x, y);
                }
                ctx.stroke();
            }
            t += 0.012;
            requestAnimationFrame(draw);
        };
        draw();
    }
});
