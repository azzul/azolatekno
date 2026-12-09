// Resampler linear bertahap (stateful) untuk memberi ggwave audio 48 kHz persis.
// Resampler internal ggwave tidak andal untuk laju non-kelipatan seperti 44,1 kHz,
// jadi bila browser tidak mau membuka AudioContext 48 kHz, kita yang resample.
export function createLinearResampler(fromRate, toRate) {
    const ratio = fromRate / toRate;
    let pos = 0;
    let last = 0;

    return {
        process(input) {
            const n = input.length;
            if (n === 0) return new Float32Array(0);

            const out = new Float32Array(Math.ceil((n + 1) / ratio) + 1);
            let k = 0;

            while (pos < n - 1) {
                const i0 = Math.floor(pos);
                const t = pos - i0;
                const a = i0 < 0 ? last : input[i0];
                const b = input[i0 + 1];
                out[k++] = a + (b - a) * t;
                pos += ratio;
            }

            pos -= n;
            last = input[n - 1];

            return out.subarray(0, k);
        },
    };
}
