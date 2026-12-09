"""Memproses gambar Gemini untuk hero: potong latar hijau, crop, simpan WebP, hitung posisi layar laptop."""
import json, os
import numpy as np
from PIL import Image
from scipy import ndimage as ndi

BASE = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
SRC = os.path.join(BASE, 'resources', 'hero-src')
OUT = os.path.join(BASE, 'public', 'img', 'hero')
PREVIEW = os.path.join(SRC, '_preview')
os.makedirs(PREVIEW, exist_ok=True)


def smoothstep(x, a, b):
    t = np.clip((x - a) / (b - a), 0, 1)
    return t * t * (3 - 2 * t)


def key_green(path, protect_quad=None, despill_all=False, desat_dark=False, fill_holes=False):
    """Kembalikan RGBA float (0..255) dengan latar hijau dihapus, bayangan jadi alpha hitam."""
    im = np.asarray(Image.open(path).convert('RGB')).astype(np.float32)
    R, G, B = im[..., 0], im[..., 1], im[..., 2]
    border = np.concatenate([im[:10].reshape(-1, 3), im[-10:].reshape(-1, 3),
                             im[:, :10].reshape(-1, 3), im[:, -10:].reshape(-1, 3)])
    bg = np.median(border, axis=0)
    gbg = float(bg[1])

    gdom = G - np.maximum(R, B)
    s = np.where(G > 14, gdom / np.maximum(G, 1), 0)             # kejenuhan hijau
    s = np.clip(s, 0, 1)
    lum_gate = smoothstep(G, 20, 52)                              # piksel sangat gelap = objek
    chroma_gate = 1 - smoothstep(np.maximum(R / np.maximum(G, 1), B / np.maximum(G, 1) * 0.62), 0.26, 0.5)
    bgness = smoothstep(s, 0.45, 0.74) * lum_gate * np.clip(chroma_gate, 0, 1)

    if fill_holes:
        loose = bgness > 0.12
        lab, n = ndi.label(loose)
        edge_labels = np.unique(np.concatenate([lab[0], lab[-1], lab[:, 0], lab[:, -1]]))
        ext = np.isin(lab, edge_labels[edge_labels > 0])
        near_ext = ndi.binary_dilation(ext, iterations=3)
        bgness = np.where(near_ext, bgness, 0)
    alpha_obj = 1 - bgness
    if protect_quad is not None:
        from PIL import ImageDraw
        m = Image.new('L', (im.shape[1], im.shape[0]), 0)
        ImageDraw.Draw(m).polygon([tuple(p) for p in protect_quad], fill=255)
        inside = np.asarray(m) > 0
        inside = ndi.binary_erosion(inside, iterations=1)
        alpha_obj = np.where(inside, 1.0, alpha_obj)
    # pangkas 1px bingkai halo
    alpha_obj = np.clip((alpha_obj - 0.2) / 0.8, 0, 1)

    # bayangan: area latar yang lebih gelap dari warna latar
    shadow = np.clip(1 - G / gbg, 0, 1) * bgness
    shadow = np.clip(shadow * 1.05, 0, 0.85)

    # un-mix warna tepi dan despill hijau
    a = np.maximum(alpha_obj, 1e-3)[..., None]
    mixed = (im - (1 - a) * bg) / a
    mixed = np.clip(mixed, 0, 255)
    edge = (alpha_obj > 0.01) & (alpha_obj < 0.99)
    band = ndi.binary_dilation(alpha_obj < 0.5, iterations=3) & (alpha_obj > 0.01)
    rgb = np.where(edge[..., None], mixed, im)
    mx = np.maximum(rgb[..., 0], rgb[..., 2])
    spill = band | edge
    rgb[..., 1] = np.where(spill, np.minimum(rgb[..., 1], mx + 4), rgb[..., 1])

    if despill_all:
        mx2 = np.maximum(rgb[..., 0], rgb[..., 2])
        rgb[..., 1] = np.minimum(rgb[..., 1], mx2 + 2)
    if desat_dark:
        lum = rgb.mean(axis=2)
        k = (1 - smoothstep(lum, 40, 90))[..., None]
        grey = rgb.mean(axis=2, keepdims=True)
        rgb = rgb * (1 - 0.85 * k) + grey * (0.85 * k)
    total_a = alpha_obj + (1 - alpha_obj) * shadow
    # warna bayangan = hitam
    rgb = rgb * alpha_obj[..., None] / np.maximum(total_a, 1e-3)[..., None]
    out = np.dstack([rgb, total_a * 255])
    return out, alpha_obj


def bbox_of(alpha, thr=0.5, pad=6, min_area=1500):
    lab, n = ndi.label(alpha > thr)
    if n:
        areas = ndi.sum(np.ones_like(alpha), lab, range(1, n + 1))
        keep = [i + 1 for i, a in enumerate(areas) if a >= min_area]
        alpha = np.where(np.isin(lab, keep), alpha, 0)
    ys, xs = np.where(alpha > thr)
    h, w = alpha.shape
    return (max(int(xs.min()) - pad, 0), max(int(ys.min()) - pad, 0),
            min(int(xs.max()) + pad, w), min(int(ys.max()) + pad, h))


def save_webp(arr, path, quality=82, size=None):
    im = Image.fromarray(np.clip(arr, 0, 255).astype(np.uint8), 'RGBA')
    if size:
        im = im.resize(size, Image.LANCZOS)
    im.save(path, 'WEBP', quality=quality, method=6, alpha_quality=72)
    return os.path.getsize(path), im.size


def preview(arr, name, bgcolor=(30, 38, 52)):
    im = Image.fromarray(np.clip(arr, 0, 255).astype(np.uint8), 'RGBA')
    base = Image.new('RGBA', im.size, bgcolor + (255,))
    base.alpha_composite(im)
    base = base.convert('RGB'); base.thumbnail((900, 700))
    base.save(os.path.join(PREVIEW, name + '-key.jpg'), quality=88)


def main():
    meta = {}
    os.makedirs(OUT, exist_ok=True)

    # ---- latar (tanpa potong) ----
    for src, dst in (('img-1.jfif', 'scene-dusk.webp'), ('img-5.jfif', 'scene-lights.webp')):
        im = Image.open(os.path.join(SRC, src)).convert('RGB')
        im.save(os.path.join(OUT, dst), 'WEBP', quality=74, method=6)
        meta[dst] = {'w': im.size[0], 'h': im.size[1], 'bytes': os.path.getsize(os.path.join(OUT, dst))}

    # ---- posisi layar laptop dari versi UI terang (img-3D) ----
    d = np.asarray(Image.open(os.path.join(SRC, 'img-3D.jfif')).convert('RGB')).astype(np.float32)
    R, G, B = d[..., 0], d[..., 1], d[..., 2]
    light = (np.minimum(np.minimum(R, G), B) > 150) & ((G - np.maximum(R, B)) < 25)
    lab, n = ndi.label(light)
    sizes = ndi.sum(light, lab, range(1, n + 1))
    big = int(np.argmax(sizes)) + 1
    ys, xs = np.where(lab == big)
    pts = np.stack([xs, ys], 1).astype(np.float64)
    tl = pts[np.argmin(pts[:, 0] + pts[:, 1])]
    br = pts[np.argmax(pts[:, 0] + pts[:, 1])]
    tr = pts[np.argmax(pts[:, 0] - pts[:, 1])]
    bl = pts[np.argmin(pts[:, 0] - pts[:, 1])]
    quad = [tl, tr, br, bl]
    meta['screen_quad_full'] = [[float(x), float(y)] for x, y in quad]
    meta['quad_pts'] = [(float(x), float(y)) for x, y in quad]

    # ---- laptop: 3 pose berbagi crop yang sama ----
    lap_src = {'laptop-a': 'img-3B.jfif', 'laptop-b': 'img-3C.jfif', 'laptop-c': 'img-2.jfif'}
    keyed = {k: key_green(os.path.join(SRC, v), protect_quad=(meta['quad_pts'] if k == 'laptop-c' else None), fill_holes=True) for k, v in lap_src.items()}
    boxes = [bbox_of(a) for _, a in keyed.values()]
    box = (min(b[0] for b in boxes), min(b[1] for b in boxes), max(b[2] for b in boxes), max(b[3] for b in boxes))
    meta['laptop_box'] = box
    meta['screen_quad_crop'] = [[x - box[0], y - box[1]] for x, y in meta['quad_pts']]
    for name, (arr, _) in keyed.items():
        crop = arr[box[1]:box[3], box[0]:box[2]]
        by, sz = save_webp(crop, os.path.join(OUT, name + '.webp'), 70)
        meta[name] = {'bytes': by, 'size': sz}
        preview(arr, name)

    # ---- ponsel ----
    for name, src in (('phone-off', 'img-4.jfif'), ('phone-on', 'img-4-glow.jfif')):
        arr, al = key_green(os.path.join(SRC, src), despill_all=(name == 'phone-off'), desat_dark=(name == 'phone-off'), fill_holes=True)
        meta['_' + name] = bbox_of(al, pad=48)
        keyed[name] = (arr, al)
    pb = [meta['_phone-off'], meta['_phone-on']]
    pbox = (min(b[0] for b in pb), min(b[1] for b in pb), max(b[2] for b in pb), max(b[3] for b in pb))
    meta['phone_box'] = pbox
    for name in ('phone-off', 'phone-on'):
        arr = keyed[name][0]
        by, sz = save_webp(arr[pbox[1]:pbox[3], pbox[0]:pbox[2]], os.path.join(OUT, name + '.webp'), 82)
        meta[name] = {'bytes': by, 'size': sz}
        preview(arr, name)

    # ---- properti ----
    arr, al = key_green(os.path.join(SRC, 'img-5b.jfif'), despill_all=True)
    pr = bbox_of(al, pad=40)
    meta['props_box'] = pr
    by, sz = save_webp(arr[pr[1]:pr[3], pr[0]:pr[2]], os.path.join(OUT, 'props.webp'), 82)
    meta['props'] = {'bytes': by, 'size': sz}
    preview(arr, 'props')

    meta.pop('quad_pts', None)
    for k in list(meta):
        if k.startswith('_'):
            del meta[k]
    with open(os.path.join(PREVIEW, 'meta.json'), 'w') as f:
        json.dump(meta, f, indent=1, default=float)
    print(json.dumps(meta, indent=1, default=float))


if __name__ == '__main__':
    main()
