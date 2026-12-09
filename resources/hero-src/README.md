# Sumber gambar hero

File `img-*.jfif` adalah gambar asli dari Gemini (latar hijau #00FF00 untuk benda). Folder ini TIDAK ikut di-deploy.

- `img-1` latar senja, `img-5` latar lampu kota menyala
- `img-3B`, `img-3C`, `img-2` laptop (setengah terbuka, hampir terbuka, terbuka penuh); `img-3D` dipakai untuk mendeteksi sudut layar
- `img-3A` laptop tertutup (belum dipakai: sudut kamera berbeda dari pose lainnya)
- `img-4` dan `img-4-glow` ponsel mati dan menyala, `img-5b` properti meja

Menghasilkan ulang `public/img/hero/*.webp`:

    pip install numpy scipy pillow
    python resources/hero-src/process.py

Skrip memotong latar hijau (alpha halus, bayangan jadi hitam transparan, despill), meng-crop, dan menghitung
posisi layar laptop. Bila sudut layar berubah, perbarui `matrix3d` di `resources/css/hero-story.css`
(`.hs-site`) dari nilai `screen_quad_crop` pada keluaran skrip.
