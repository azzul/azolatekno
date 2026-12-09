// Hero scroll-story beranda. Hanya menulis variabel CSS dari progres scroll; semua gerak dikerjakan CSS.
(() => {
    const root = document.querySelector('[data-hero-story]');
    if (!root) return;

    const stage = root.querySelector('.hs-stage');
    const lap = root.querySelector('.hs-lap');
    const inner = root.querySelector('.hs-lap-inner');
    const steps = [...root.querySelectorAll('.hs-steps li')];
    const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
    const smooth = (t) => { t = clamp(t); return t * t * (3 - 2 * t); };
    const seg = (p, a, b) => smooth((p - a) / (b - a));
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const mobile = window.matchMedia('(max-width: 1023px)');
    const copy = root.querySelector('.hs-copy');
    const fin = root.querySelector('.hs-fin');

    // Layar laptop memakai koordinat foto asli (791 px lebar); skala mengikuti lebar laptop yang tampil.
    const fit = () => {
        if (lap && inner) inner.style.setProperty('--s', (lap.clientWidth / 791).toFixed(5));
    };
    fit();
    if ('ResizeObserver' in window && lap) new ResizeObserver(fit).observe(lap);
    else window.addEventListener('resize', fit, { passive: true });

    // Foto tahap berikutnya dimuat setelah halaman selesai (tidak menyaingi gambar utama / LCP).
    const warmUp = () => {
        root.querySelectorAll('img[loading="lazy"]').forEach((img) => {
            img.loading = 'eager';
            if (img.decode) img.decode().catch(() => {});
        });
    };
    if (document.readyState === 'complete') setTimeout(warmUp, 200);
    else window.addEventListener('load', () => setTimeout(warmUp, 200), { once: true });

    if (reduce) {
        stage.classList.add('is-static');
        steps.forEach((li, i) => li.classList.toggle('on', i === steps.length - 1));
        return;
    }

    root.classList.add('is-live');

    let ticking = false;
    let lastStep = -1;

    const frame = () => {
        ticking = false;
        const rect = root.getBoundingClientRect();
        const range = Math.max(1, rect.height - stage.offsetHeight);
        const p = clamp(-rect.top / range);
        const s = stage.style;

        // laptop: pose setengah terbuka -> hampir terbuka -> terbuka penuh
        const ab = seg(p, 0.06, 0.2);
        const bc = seg(p, 0.2, 0.34);
        s.setProperty('--oa', (1 - ab).toFixed(3));
        s.setProperty('--ob', (ab * (1 - bc)).toFixed(3));
        s.setProperty('--oc', bc.toFixed(3));

        // tampilan website di layar, lalu terbangun bertahap
        s.setProperty('--screen', seg(p, 0.34, 0.42).toFixed(3));
        s.setProperty('--build', seg(p, 0.4, 0.62).toFixed(3));

        // kecepatan, peringkat, pesan pelanggan
        s.setProperty('--speed', seg(p, 0.5, 0.66).toFixed(3));
        s.setProperty('--rank', seg(p, 0.64, 0.76).toFixed(3));
        s.setProperty('--phone', seg(p, 0.74, 0.84).toFixed(3));
        s.setProperty('--chat', seg(p, 0.78, 0.96).toFixed(3));
        s.setProperty('--lights', seg(p, 0.7, 0.92).toFixed(3));

        // kamera mendekat pelan dan latar bergeser sedikit (parallax)
        s.setProperty('--push', p.toFixed(3));
        s.setProperty('--par', p.toFixed(3));

        // layar sempit: teks memudar agar adegan terlihat, lalu ajakan akhir muncul
        const c = mobile.matches ? 1 - seg(p, 0.28, 0.4) : 1;
        const f = mobile.matches ? seg(p, 0.9, 0.97) : 0;
        s.setProperty('--copy', c.toFixed(3));
        s.setProperty('--fin', f.toFixed(3));
        if (copy) copy.classList.toggle('off', c < 0.02);
        if (fin) fin.classList.toggle('on', f > 0.5);

        const idx = p < 0.38 ? 0 : p < 0.64 ? 1 : p < 0.8 ? 2 : 3;
        if (idx !== lastStep) {
            lastStep = idx;
            steps.forEach((li, i) => li.classList.toggle('on', i === idx));
        }
    };

    const onScroll = () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(frame);
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    frame();
})();
