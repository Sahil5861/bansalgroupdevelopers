    (function() {
        const root = document.getElementById('heroSlider');
        if (!root) return;

        const slides = [...root.querySelectorAll('.hero-slide')];
        const dotsEl = root.querySelector('.hero-dots');
        const DELAY = 5000; // autoplay interval (ms)
        const SPEED = 900; // must match transition time below (ms)

        let current = 0,
            lock = false,
            timer = null;

        // build dots
        const dots = slides.map((_, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.setAttribute('aria-label', 'Go to slide ' + (i + 1));
            b.addEventListener('click', () => {
                go(i, i > current ? 1 : -1);
                restart();
            });
            dotsEl.appendChild(b);
            return b;
        });
        dots[0].classList.add('is-active');

        function go(to, dir) {
            if (lock || to === current) return;
            lock = true;

            const out = slides[current];
            const inn = slides[to];
            const ease = 'transform ' + SPEED + 'ms cubic-bezier(.77,0,.18,1)';

            // place incoming slide off-screen (right if dir=1, left if dir=-1)
            inn.style.transition = 'none';
            inn.style.transform = 'translateX(' + (dir * 100) + '%)';
            inn.classList.add('is-visible');
            void inn.offsetWidth; // force reflow

            // animate both
            out.style.transition = ease;
            inn.style.transition = ease;
            out.style.transform = 'translateX(' + (-dir * 100) + '%)';
            inn.style.transform = 'translateX(0)';
            inn.classList.add('is-active'); // triggers text reveal

            dots[current].classList.remove('is-active');
            dots[to].classList.add('is-active');

            setTimeout(() => {
                out.classList.remove('is-active', 'is-visible');
                [out, inn].forEach(s => {
                    s.style.transition = '';
                    s.style.transform = '';
                });
                current = to;
                lock = false;
            }, SPEED + 30);
        }

        const next = () => go((current + 1) % slides.length, 1);
        const prev = () => go((current - 1 + slides.length) % slides.length, -1);

        function start() {
            stop();
            timer = setInterval(next, DELAY);
        }

        function stop() {
            clearInterval(timer);
        }

        function restart() {
            start();
        }

        root.querySelector('.hero-next').addEventListener('click', () => {
            next();
            restart();
        });
        root.querySelector('.hero-prev').addEventListener('click', () => {
            prev();
            restart();
        });

        // pause on hover / tab hidden
        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);
        document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());

        // keyboard
        document.addEventListener('keydown', e => {
            if (e.key === 'ArrowRight') {
                next();
                restart();
            }
            if (e.key === 'ArrowLeft') {
                prev();
                restart();
            }
        });

        // touch swipe
        let x0 = null;
        root.addEventListener('touchstart', e => {
            x0 = e.touches[0].clientX;
            stop();
        }, {
            passive: true
        });
        root.addEventListener('touchend', e => {
            if (x0 === null) return;
            const dx = e.changedTouches[0].clientX - x0;
            if (Math.abs(dx) > 50) {
                dx < 0 ? next() : prev();
            }
            x0 = null;
            start();
        });

        start();
    })();