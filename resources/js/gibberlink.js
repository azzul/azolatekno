import ggwave_factory from 'ggwave';
import { createLinearResampler } from './gibberlink-resampler.js';

const AudioCtx = window.AudioContext || window.webkitAudioContext;

const SAMPLE_RATE = 48000;
const CHUNK_SIZE = 1024;
const VOLUME = 10;
const MAX_BYTES = 140;
const MAX_LOG_ENTRIES = 50;

const WORKLET_SOURCE = `
class GibberlinkCapture extends AudioWorkletProcessor {
    constructor() {
        super();
        this.buffer = new Float32Array(${CHUNK_SIZE});
        this.index = 0;
    }
    process(inputs) {
        const channel = inputs[0] && inputs[0][0];
        if (!channel) return true;
        for (let i = 0; i < channel.length; i++) {
            this.buffer[this.index++] = channel[i];
            if (this.index === ${CHUNK_SIZE}) {
                this.port.postMessage(this.buffer, [this.buffer.buffer]);
                this.buffer = new Float32Array(${CHUNK_SIZE});
                this.index = 0;
            }
        }
        return true;
    }
}
registerProcessor('gibberlink-capture', GibberlinkCapture);
`;

function reinterpret(src, Type) {
    const copy = new ArrayBuffer(src.byteLength);
    new src.constructor(copy).set(src);
    return new Type(copy);
}

function pad(n) {
    return String(n).padStart(2, '0');
}

function clockNow() {
    const d = new Date();
    return `${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
}

function micErrorMessage(err) {
    switch (err && err.name) {
        case 'NotAllowedError':
        case 'SecurityError':
            return 'Izin mikrofon ditolak. Klik ikon gembok di address bar, izinkan Mikrofon untuk situs ini, lalu coba lagi.';
        case 'NotFoundError':
        case 'OverconstrainedError':
            return 'Mikrofon tidak ditemukan di perangkat ini.';
        case 'NotReadableError':
            return 'Mikrofon sedang dipakai aplikasi lain atau tidak bisa diakses.';
        default:
            return 'Gagal mengakses mikrofon: ' + (err && err.message ? err.message : 'kesalahan tidak diketahui') + '.';
    }
}

function init() {
    const root = document.getElementById('gl-app');
    if (!root) return;

    const els = {
        text: document.getElementById('gl-text'),
        count: document.getElementById('gl-count'),
        mode: document.getElementById('gl-mode'),
        play: document.getElementById('gl-play'),
        txStatus: document.getElementById('gl-tx-status'),
        listen: document.getElementById('gl-listen'),
        rxStatus: document.getElementById('gl-rx-status'),
        level: document.getElementById('gl-level'),
        levelTrack: document.getElementById('gl-level-track'),
        log: document.getElementById('gl-log'),
        logEmpty: document.getElementById('gl-log-empty'),
        warning: document.getElementById('gl-warning'),
    };

    const encoder = new TextEncoder();
    const decoder = new TextDecoder('utf-8');

    let g = null;
    let txInstance = null;
    let txCtx = null;
    let playing = false;

    let rxCtx = null;
    let rxInstance = null;
    let rxStream = null;
    let rxSource = null;
    let rxNode = null;
    let rxMute = null;
    let rxResampler = null;
    let rxPending = new Float32Array(0);
    let listening = false;
    let starting = false;
    let level = 0;
    let levelTimer = null;

    function setStatus(el, message, tone) {
        el.textContent = message;
        el.classList.remove('text-red-600', 'text-brand-700', 'text-ink-500');
        el.classList.add(tone === 'error' ? 'text-red-600' : tone === 'ok' ? 'text-brand-700' : 'text-ink-500');
    }

    function makeInstance() {
        const params = g.getDefaultParameters();
        params.sampleRateInp = SAMPLE_RATE;
        params.sampleRateOut = SAMPLE_RATE;
        params.soundMarkerThreshold = 4;
        return g.init(params);
    }

    function updateCount() {
        const chars = els.text.value.length;
        els.count.textContent = chars + '/140';
    }

    // ---------- Teks ke Suara ----------

    async function playText() {
        if (!g || playing) return;

        const text = els.text.value.trim();
        if (!text) {
            setStatus(els.txStatus, 'Tulis teks yang ingin dikirim lebih dulu.', 'error');
            els.text.focus();
            return;
        }
        if (encoder.encode(text).length > MAX_BYTES) {
            setStatus(els.txStatus, 'Teks terlalu panjang. Batasnya 140 byte, karakter beraksen atau emoji memakan lebih dari 1 byte.', 'error');
            return;
        }
        if (!AudioCtx) {
            setStatus(els.txStatus, 'Browser ini tidak mendukung Web Audio.', 'error');
            return;
        }

        playing = true;
        els.play.disabled = true;

        try {
            if (!txCtx || txCtx.state === 'closed') {
                try {
                    txCtx = new AudioCtx({ sampleRate: SAMPLE_RATE });
                } catch (e) {
                    txCtx = new AudioCtx();
                }
            }
            await txCtx.resume();

            const protocol = g.ProtocolId['GGWAVE_PROTOCOL_' + els.mode.value];
            const waveform = g.encode(txInstance, text, protocol, VOLUME);
            const samples = reinterpret(waveform, Float32Array);

            const buffer = txCtx.createBuffer(1, samples.length, SAMPLE_RATE);
            buffer.getChannelData(0).set(samples);

            const source = txCtx.createBufferSource();
            source.buffer = buffer;
            source.connect(txCtx.destination);
            source.onended = () => {
                playing = false;
                els.play.disabled = false;
                setStatus(els.txStatus, 'Selesai diputar. Anda bisa memainkannya lagi.', 'ok');
            };
            source.start(0);

            const seconds = (samples.length / SAMPLE_RATE).toFixed(1);
            setStatus(els.txStatus, 'Memainkan suara (' + seconds + ' detik). Dekatkan perangkat penerima ke speaker.', 'info');
        } catch (err) {
            playing = false;
            els.play.disabled = false;
            setStatus(els.txStatus, 'Gagal membuat atau memutar suara: ' + (err && err.message ? err.message : 'kesalahan tidak diketahui') + '.', 'error');
        }
    }

    // ---------- Suara ke Teks ----------

    function addLog(message) {
        if (els.logEmpty) els.logEmpty.classList.add('hidden');

        const item = document.createElement('li');
        item.className = 'flex items-start gap-3 rounded-xl bg-ink-50 px-4 py-3';

        const time = document.createElement('span');
        time.className = 'shrink-0 pt-0.5 text-xs tabular-nums text-ink-400';
        time.textContent = clockNow();

        const body = document.createElement('span');
        body.className = 'min-w-0 break-words text-sm text-ink-900';
        body.textContent = message;

        item.append(time, body);
        els.log.prepend(item);

        while (els.log.children.length > MAX_LOG_ENTRIES) {
            els.log.lastElementChild.remove();
        }
    }

    function renderLevel() {
        els.level.style.width = Math.round(level) + '%';
        els.levelTrack.setAttribute('aria-valuenow', String(Math.round(level)));
        level *= 0.85;
    }

    function stopLevelMeter() {
        if (levelTimer) clearInterval(levelTimer);
        levelTimer = null;
        level = 0;
        els.level.style.width = '0%';
        els.levelTrack.setAttribute('aria-valuenow', '0');
    }

    function decodeBlock(block) {
        const result = g.decode(rxInstance, new Int8Array(block.buffer, block.byteOffset, block.byteLength));
        if (result && result.length > 0) {
            addLog(decoder.decode(result));
        }
    }

    function handleCapture(raw) {
        let sum = 0;
        for (let i = 0; i < raw.length; i++) sum += raw[i] * raw[i];
        const rms = Math.sqrt(sum / raw.length);
        level = Math.max(level, Math.min(100, Math.sqrt(rms) * 200));

        const samples = rxResampler ? rxResampler.process(raw) : raw;
        if (samples.length === 0) return;

        const merged = new Float32Array(rxPending.length + samples.length);
        merged.set(rxPending);
        merged.set(samples, rxPending.length);

        let offset = 0;
        while (merged.length - offset >= CHUNK_SIZE) {
            decodeBlock(merged.slice(offset, offset + CHUNK_SIZE));
            offset += CHUNK_SIZE;
        }
        rxPending = merged.slice(offset);
    }

    async function attachCapture(ctx, source) {
        rxMute = ctx.createGain();
        rxMute.gain.value = 0;
        rxMute.connect(ctx.destination);

        if (ctx.audioWorklet && typeof AudioWorkletNode !== 'undefined') {
            try {
                const url = URL.createObjectURL(new Blob([WORKLET_SOURCE], { type: 'application/javascript' }));
                try {
                    await ctx.audioWorklet.addModule(url);
                } finally {
                    URL.revokeObjectURL(url);
                }
                rxNode = new AudioWorkletNode(ctx, 'gibberlink-capture');
                rxNode.port.onmessage = (e) => handleCapture(e.data);
                source.connect(rxNode);
                rxNode.connect(rxMute);
                return;
            } catch (e) {
                rxNode = null;
            }
        }

        rxNode = ctx.createScriptProcessor(CHUNK_SIZE, 1, 1);
        rxNode.onaudioprocess = (e) => handleCapture(new Float32Array(e.inputBuffer.getChannelData(0)));
        source.connect(rxNode);
        rxNode.connect(rxMute);
    }

    async function startListening() {
        if (listening || starting) return;

        if (!window.isSecureContext) {
            setStatus(els.rxStatus, 'Mikrofon hanya bisa dipakai lewat HTTPS. Buka halaman ini dengan alamat yang diawali https://.', 'error');
            return;
        }
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || !AudioCtx) {
            setStatus(els.rxStatus, 'Browser ini tidak mendukung akses mikrofon. Coba Chrome, Edge, Firefox, atau Safari versi terbaru.', 'error');
            return;
        }

        starting = true;
        els.listen.disabled = true;
        setStatus(els.rxStatus, 'Meminta izin mikrofon...', 'info');

        try {
            try {
                rxStream = await navigator.mediaDevices.getUserMedia({
                    audio: { echoCancellation: false, autoGainControl: false, noiseSuppression: false },
                });
            } catch (err) {
                setStatus(els.rxStatus, micErrorMessage(err), 'error');
                return;
            }

            // ggwave paling andal pada 48 kHz. Resampler bawaannya gagal di 44,1 kHz,
            // jadi minta konteks 48 kHz; bila ditolak, resample sendiri.
            try {
                rxCtx = new AudioCtx({ sampleRate: SAMPLE_RATE });
                rxSource = rxCtx.createMediaStreamSource(rxStream);
            } catch (e) {
                if (rxCtx) {
                    try { await rxCtx.close(); } catch (e2) { /* diabaikan */ }
                }
                rxCtx = new AudioCtx();
                rxSource = rxCtx.createMediaStreamSource(rxStream);
            }
            await rxCtx.resume();

            rxResampler = rxCtx.sampleRate === SAMPLE_RATE ? null : createLinearResampler(rxCtx.sampleRate, SAMPLE_RATE);
            rxPending = new Float32Array(0);
            rxInstance = makeInstance();

            await attachCapture(rxCtx, rxSource);

            listening = true;
            level = 0;
            els.listen.textContent = 'Berhenti mendengarkan';
            els.listen.setAttribute('aria-pressed', 'true');
            els.listen.classList.remove('btn-primary');
            els.listen.classList.add('btn-outline');
            setStatus(els.rxStatus, 'Mendengarkan... mainkan suara dari perangkat lain di dekat mikrofon.', 'ok');
            if (!levelTimer) levelTimer = setInterval(renderLevel, 60);
        } catch (err) {
            await stopListening();
            setStatus(els.rxStatus, 'Gagal memulai pendengar: ' + (err && err.message ? err.message : 'kesalahan tidak diketahui') + '.', 'error');
        } finally {
            starting = false;
            els.listen.disabled = false;
        }
    }

    async function stopListening(message) {
        listening = false;
        stopLevelMeter();

        if (rxNode) {
            try {
                if (rxNode.port) rxNode.port.onmessage = null;
                rxNode.onaudioprocess = null;
            } catch (e) { /* diabaikan */ }
        }
        [rxSource, rxNode, rxMute].forEach((node) => {
            try { if (node) node.disconnect(); } catch (e) { /* diabaikan */ }
        });
        if (rxStream) rxStream.getTracks().forEach((track) => track.stop());
        if (rxCtx) {
            try { await rxCtx.close(); } catch (e) { /* diabaikan */ }
        }
        if (rxInstance !== null) {
            try { g.free(rxInstance); } catch (e) { /* diabaikan */ }
        }

        rxCtx = rxInstance = rxStream = rxSource = rxNode = rxMute = rxResampler = null;
        rxPending = new Float32Array(0);

        els.listen.textContent = 'Mulai mendengarkan';
        els.listen.setAttribute('aria-pressed', 'false');
        els.listen.classList.remove('btn-outline');
        els.listen.classList.add('btn-primary');
        if (message) setStatus(els.rxStatus, message, 'info');
    }

    // ---------- Inisialisasi ----------

    els.text.addEventListener('input', updateCount);
    updateCount();

    els.play.addEventListener('click', playText);
    els.listen.addEventListener('click', () => {
        if (listening) {
            stopListening('Pendengar dihentikan.');
        } else {
            startListening();
        }
    });
    window.addEventListener('pagehide', () => { if (listening) stopListening(); });

    if (!window.isSecureContext && els.warning) {
        els.warning.classList.remove('hidden');
    }

    els.play.disabled = true;
    els.listen.disabled = true;
    setStatus(els.txStatus, 'Memuat mesin audio...', 'info');

    ggwave_factory({ print: () => {}, printErr: () => {} })
        .then((lib) => {
            g = lib;
            txInstance = makeInstance();
            els.play.disabled = false;
            els.listen.disabled = false;
            setStatus(els.txStatus, 'Siap. Tulis teks lalu klik Mainkan suara.', 'info');
            setStatus(els.rxStatus, 'Siap. Klik Mulai mendengarkan dan izinkan mikrofon.', 'info');
        })
        .catch(() => {
            setStatus(els.txStatus, 'Mesin audio gagal dimuat. Muat ulang halaman atau coba browser lain.', 'error');
            setStatus(els.rxStatus, 'Mesin audio gagal dimuat.', 'error');
        });
}

init();
