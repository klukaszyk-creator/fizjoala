#!/usr/bin/env python3
"""Kadrowanie i wyrównanie koloru zdjęć do strony FizjoAla.

Przykład:
  python3 narzedzia/obrobka_zdjec.py zdjecie.jpg motyw/fizjoala/assets/img/hero.webp \
      --proporcje 4:5 --szerokosc 1200 --fokus 0.55,0.22 --miejsce 0.5,0.24

--fokus   punkt na zdjęciu źródłowym (0–1), zwykle twarz
--miejsce gdzie ten punkt ma wypaść w kadrze (0–1); 0.3 w pionie = twarz w górnej trzeci
--zoom    1.0 = największy możliwy kadr, mniej = ciaśniej

Wymaga: pip install pillow pillow-heif numpy scikit-image
"""
import argparse
import numpy as np
from PIL import Image, ImageOps, ImageFilter
from skimage import color

try:
    import pillow_heif
    pillow_heif.register_heif_opener()
except ImportError:
    pass


def wczytaj(sciezka):
    im = ImageOps.exif_transpose(Image.open(sciezka)).convert('RGB')
    a = np.asarray(im)
    # obcina czarne pasy ze zrzutów ekranu z telefonu
    w = np.where(a.mean(axis=(1, 2)) > 14)[0]
    k = np.where(a.mean(axis=(0, 2)) > 14)[0]
    return Image.fromarray(a[w[0]:w[-1] + 1, k[0]:k[-1] + 1])


def kadruj(im, proporcje, fokus, miejsce, zoom):
    W, H = im.size
    cw, ch = (H * proporcje, H) if W / H > proporcje else (W, W / proporcje)
    cw, ch = cw * zoom, ch * zoom
    x = min(max(0, fokus[0] * W - miejsce[0] * cw), W - cw)
    y = min(max(0, fokus[1] * H - miejsce[1] * ch), H - ch)
    return im.crop((round(x), round(y), round(x + cw), round(y + ch)))


def wyrownaj(im, balans=0.8):
    """Balans bieli wg neutralnych powierzchni, ekspozycja, wspólny ciepły ton."""
    lab = color.rgb2lab(np.asarray(im).astype(np.float32) / 255)
    L, A, B = lab[..., 0], lab[..., 1], lab[..., 2]
    neutralne = (L > 25) & (L < 92) & (np.hypot(A, B) < 18)
    if neutralne.sum() > 500:
        A -= balans * (np.median(A[neutralne]) - 1.0)
        B -= balans * (np.median(B[neutralne]) - 5.0)
    p1, p99 = np.percentile(L, [0.8, 99.5])
    L = (L - p1) * min(1.35, 91 / max(1, p99 - p1)) + 4
    gam = np.clip(np.log(0.56) / np.log(max(np.median(L), 5) / 100), 0.75, 1.3)
    x = np.clip(L / 100, 0, 1) ** gam
    x = x - 0.03 * np.sin(2 * np.pi * x)          # łagodna krzywa S
    L = (0.035 + x * 0.94) * 100                  # matowe czernie
    A *= 0.93
    B *= 0.93
    C = np.hypot(A, B)                            # wycisza jaskrawe kolory
    k = np.where(C > 38, (38 + (C - 38) * 0.45) / np.maximum(C, 1e-3), 1.0)
    A *= k
    B *= k
    jasne = np.clip((L - 60) / 40, 0, 1)
    ciemne = np.clip((40 - L) / 40, 0, 1)
    B += 2.2 * jasne + 1.0 * ciemne               # ciepłe światła, czekoladowe cienie
    A += 0.6 * jasne + 1.2 * ciemne
    out = color.lab2rgb(np.stack([L, A, B], -1))
    return Image.fromarray((np.clip(out, 0, 1) * 255 + 0.5).astype(np.uint8))


def para(t):
    a, b = (float(v) for v in t.replace(':', ',').split(','))
    return a, b


if __name__ == '__main__':
    p = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    p.add_argument('zrodlo')
    p.add_argument('wynik')
    p.add_argument('--proporcje', default='4:5')
    p.add_argument('--szerokosc', type=int, default=1200)
    p.add_argument('--fokus', default='0.5,0.35')
    p.add_argument('--miejsce', default='0.5,0.35')
    p.add_argument('--zoom', type=float, default=1.0)
    p.add_argument('--jakosc', type=int, default=80)
    a = p.parse_args()
    pw, ph = para(a.proporcje)
    im = kadruj(wczytaj(a.zrodlo), pw / ph, para(a.fokus), para(a.miejsce), a.zoom)
    im = wyrownaj(im).resize((a.szerokosc, round(a.szerokosc * ph / pw)), Image.LANCZOS)
    im = im.filter(ImageFilter.UnsharpMask(radius=1.2, percent=55, threshold=2))
    im.save(a.wynik, 'WEBP', quality=a.jakosc, method=6)
    print(a.wynik, im.size)
