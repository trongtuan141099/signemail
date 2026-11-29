(() => {
    'use strict';
    const utilityMenu = document.querySelector('.utility-nav');
    if (utilityMenu) {
        document.addEventListener('click', event => {
            if (!utilityMenu.contains(event.target) || event.target.closest('a')) utilityMenu.open = false;
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && utilityMenu.open) {
                utilityMenu.open = false;
                utilityMenu.querySelector('summary').focus();
            }
        });
    }

    const endpoint = document.body.dataset.activityUrl;
    const measurement = document.body.dataset.measurement;
    if (measurement && endpoint) {
        let elapsed = 0;
        let since = document.hidden ? null : performance.now();
        function report() {
            if (since !== null) {
                const now = performance.now();
                elapsed += now - since;
                since = now;
            }
            const seconds = Math.min(86400, Math.floor(elapsed / 1000));
            if (seconds) fetch(endpoint, {
                method:'POST', keepalive:true, headers:{'X-SignEmail-Event':'1'},
                body:new URLSearchParams({event:'duration',entity:measurement,seconds})
            }).catch(() => {});
        }
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) { report(); since = null; }
            else since = performance.now();
        });
        window.addEventListener('pagehide', () => { report(); since = null; });
        window.addEventListener('pageshow', () => { if (!document.hidden && since === null) since = performance.now(); });
        setInterval(() => { if (since !== null) report(); }, 15000);
    }
    const picked = new Set();
    function record(event, entity) {
        if (!endpoint || !entity) return;
        fetch(endpoint, {
            method: 'POST',
            body: new URLSearchParams({ event, entity }),
            headers: { 'X-SignEmail-Event': '1' },
            keepalive: true
        }).catch(() => {});
    }
    document.addEventListener('signemail:template', (event) => {
        const id = String(event.detail);
        if (picked.has(id)) return;
        picked.add(id);
        record('select', id);
    });

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    for (const carousel of document.querySelectorAll('[data-carousel]')) {
        const images = Array.from(carousel.querySelectorAll('.partner-media img'));
        const controls = carousel.querySelector('.partner-controls');
        const pause = controls.querySelector('[data-slide="pause"]');
        const count = controls.querySelector('[data-slide-count]');
        let current = 0;
        let visible = !('IntersectionObserver' in window);
        let paused = reduced.matches;

        function show(index) {
            images[current].hidden = true;
            current = (index + images.length) % images.length;
            images[current].hidden = false;
            count.textContent = (current + 1) + ' / ' + images.length;
        }

        function updatePause() {
            if (!pause) return;
            pause.textContent = paused ? '▶' : 'Ⅱ';
            pause.setAttribute('aria-label', paused ? 'Tiếp tục chuyển ảnh' : 'Tạm dừng chuyển ảnh');
        }

        controls.hidden = false;
        controls.querySelector('[data-slide="prev"]').addEventListener('click', () => show(current - 1));
        controls.querySelector('[data-slide="next"]').addEventListener('click', () => show(current + 1));
        if (pause) {
            pause.addEventListener('click', () => {
                paused = !paused;
                updatePause();
            });
            reduced.addEventListener('change', (event) => {
                paused = event.matches;
                updatePause();
            });
            if ('IntersectionObserver' in window) {
                new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; }, { threshold: .2 }).observe(carousel);
            }
            updatePause();
            window.setInterval(() => {
                if (!paused && visible && !document.hidden && !carousel.matches(':hover, :focus-within')) show(current + 1);
            }, 5000);
        }
    }
})();
