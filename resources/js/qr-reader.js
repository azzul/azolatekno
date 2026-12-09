import jsQR from 'jsqr';

const MAX_SIDE = 640;
const SCAN_INTERVAL_MS = 120;

function cameraErrorMessage(err) {
    switch (err && err.name) {
        case 'NotAllowedError':
        case 'SecurityError':
            return 'Izin kamera ditolak. Klik ikon gembok di address bar, izinkan Kamera untuk situs ini, lalu coba lagi.';
        case 'NotFoundError':
        case 'OverconstrainedError':
            return 'Kamera tidak ditemukan di perangkat ini. Anda masih bisa mengunggah gambar QR.';
        case 'NotReadableError':
            return 'Kamera sedang dipakai aplikasi lain atau tidak bisa diakses.';
        default:
            return 'Gagal membuka kamera: ' + (err && err.message ? err.message : 'kesalahan tidak diketahui') + '.';
    }
}

function scanCanvasSource(source, width, height, canvas, ctx) {
    const scale = Math.min(1, MAX_SIDE / Math.max(width, height));
    const w = Math.max(1, Math.round(width * scale));
    const h = Math.max(1, Math.round(height * scale));
    canvas.width = w;
    canvas.height = h;
    ctx.drawImage(source, 0, 0, w, h);
    const image = ctx.getImageData(0, 0, w, h);
    return jsQR(image.data, w, h, { inversionAttempts: 'attemptBoth' });
}

function init() {
    const root = document.getElementById('qr-app');
    if (!root) return;

    const els = {
        video: document.getElementById('qr-video'),
        frame: document.getElementById('qr-frame'),
        toggle: document.getElementById('qr-toggle'),
        file: document.getElementById('qr-file'),
        status: document.getElementById('qr-status'),
        result: document.getElementById('qr-result'),
        text: document.getElementById('qr-text'),
        open: document.getElementById('qr-open'),
        copy: document.getElementById('qr-copy'),
    };

    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });

    let stream = null;
    let timer = null;
    let starting = false;
    let lastValue = '';

    function setStatus(message, tone) {
        els.status.textContent = message;
        els.status.classList.remove('text-red-600', 'text-brand-700', 'text-ink-500');
        els.status.classList.add(tone === 'error' ? 'text-red-600' : tone === 'ok' ? 'text-brand-700' : 'text-ink-500');
    }

    function showResult(value) {
        els.text.textContent = value;
        els.result.classList.remove('hidden');

        // Hanya tampilkan tombol buka untuk http(s); tidak pernah membuka otomatis.
        let safeUrl = null;
        try {
            const u = new URL(value);
            if (u.protocol === 'http:' || u.protocol === 'https:') safeUrl = u.href;
        } catch (e) { /* bukan URL */ }

        if (safeUrl) {
            els.open.href = safeUrl;
            els.open.classList.remove('hidden');
        } else {
            els.open.removeAttribute('href');
            els.open.classList.add('hidden');
        }
    }

    function stopCamera(message) {
        if (timer) clearInterval(timer);
        timer = null;
        if (stream) stream.getTracks().forEach((t) => t.stop());
        stream = null;
        els.video.srcObject = null;
        els.frame.classList.add('hidden');
        els.toggle.textContent = 'Mulai kamera';
        els.toggle.setAttribute('aria-pressed', 'false');
        if (message) setStatus(message, 'info');
    }

    function tick() {
        if (!stream || els.video.readyState < 2 || !els.video.videoWidth) return;
        const code = scanCanvasSource(els.video, els.video.videoWidth, els.video.videoHeight, canvas, ctx);
        if (code && code.data && code.data !== lastValue) {
            lastValue = code.data;
            showResult(code.data);
            setStatus('QR code terbaca. Arahkan ke QR lain untuk memindai lagi.', 'ok');
        }
    }

    async function startCamera() {
        if (stream || starting) return;

        if (!window.isSecureContext) {
            setStatus('Kamera hanya bisa dipakai lewat HTTPS. Buka halaman ini dengan alamat yang diawali https://, atau unggah gambar QR.', 'error');
            return;
        }
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            setStatus('Browser ini tidak mendukung akses kamera. Anda masih bisa mengunggah gambar QR.', 'error');
            return;
        }

        starting = true;
        els.toggle.disabled = true;
        setStatus('Meminta izin kamera...', 'info');

        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' } },
                audio: false,
            });
            els.video.srcObject = stream;
            await els.video.play();

            els.frame.classList.remove('hidden');
            els.toggle.textContent = 'Hentikan kamera';
            els.toggle.setAttribute('aria-pressed', 'true');
            lastValue = '';
            timer = setInterval(tick, SCAN_INTERVAL_MS);
            setStatus('Kamera aktif. Arahkan ke QR code.', 'ok');
        } catch (err) {
            stopCamera();
            setStatus(cameraErrorMessage(err), 'error');
        } finally {
            starting = false;
            els.toggle.disabled = false;
        }
    }

    function scanFile(file) {
        if (!file) return;
        if (!/^image\//.test(file.type)) {
            setStatus('File harus berupa gambar (PNG, JPG, atau WebP).', 'error');
            return;
        }

        const url = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => {
            URL.revokeObjectURL(url);
            const code = scanCanvasSource(img, img.naturalWidth, img.naturalHeight, canvas, ctx);
            if (code && code.data) {
                lastValue = code.data;
                showResult(code.data);
                setStatus('QR code pada gambar berhasil dibaca.', 'ok');
            } else {
                els.result.classList.add('hidden');
                setStatus('Tidak ada QR code yang terbaca pada gambar. Coba gambar yang lebih jelas dan tidak terpotong.', 'error');
            }
        };
        img.onerror = () => {
            URL.revokeObjectURL(url);
            setStatus('Gambar tidak bisa dibuka.', 'error');
        };
        img.src = url;
    }

    els.toggle.addEventListener('click', () => {
        if (stream) stopCamera('Kamera dihentikan.');
        else startCamera();
    });
    els.file.addEventListener('change', () => {
        scanFile(els.file.files && els.file.files[0]);
        els.file.value = '';
    });
    els.copy.addEventListener('click', () => {
        const value = els.text.textContent;
        if (!value) return;
        const done = () => {
            const original = els.copy.textContent;
            els.copy.textContent = 'Tersalin!';
            setTimeout(() => { els.copy.textContent = original; }, 1500);
        };
        const fallback = () => {
            const ta = document.createElement('textarea');
            ta.value = value;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            let ok = false;
            try { ok = document.execCommand('copy'); } catch (e) { /* diabaikan */ }
            ta.remove();
            if (ok) done();
        };
        if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(value).then(done).catch(fallback);
        else fallback();
    });
    window.addEventListener('pagehide', () => { if (stream) stopCamera(); });

    setStatus('Siap. Mulai kamera atau unggah gambar QR.', 'info');
}

init();
