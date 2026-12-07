"""Mesures pixel entre la maquette (docs/maquette/*.webp) et une capture (.captures/*.png).

Prérequis : python3 + Pillow, et des captures à jour (npm run capture).

  python3 scripts/mesurer.py filets accueil
      → position verticale de chaque filet horizontal (séparateurs de sections), maquette vs site
  python3 scripts/mesurer.py lignes accueil 326 1184 1900 2300
      → lignes de texte/objets dans la zone x0..x1 / y0..y1 : y, hauteur, étendue horizontale

Lecture : une largeur de ligne plus grande dans la maquette = police plus grande
(taille cible ≈ taille actuelle × largeur maquette / largeur site).
"""
import sys
from itertools import zip_longest
from PIL import Image

MAQUETTES = {
    "accueil": "01-accueil",
    "presentation": "02-presentation",
    "parcours": "03-parcours",
    "services": "04-services",
    "gemmes": "05-gemmes",
    "accompagnement": "06-accompagnement-de-projet",
    "bibliotheque": "07-bibliotheque",
    "questions": "08-questions",
    "contact": "09-contact",
}
MAQUETTES.update({f"en-{key}": value for key, value in MAQUETTES.items()})


def load(key):
    ref = Image.open(f"docs/maquette/{MAQUETTES[key]}.webp").convert("L")
    site = Image.open(f".captures/{key}.png").convert("L")
    return ref, site


def filets(im):
    px, (w, h) = im.load(), im.size
    return [y for y in range(190, h - 700) if sum(1 for x in range(100, 1180, 4) if px[x, y] < 200) > 255]


def lignes(im, x0, x1, y0, y1, seuil=170):
    px, (w, h) = im.load(), im.size
    out, cur = [], None
    for y in range(y0, min(y1, h)):
        xs = [x for x in range(x0, x1) if px[x, y] < seuil]
        if not xs:
            continue
        if cur and y == cur[1] + 1:
            cur = [cur[0], y, min(cur[2], min(xs)), max(cur[3], max(xs))]
        else:
            if cur:
                out.append(cur)
            cur = [y, y, min(xs), max(xs)]
    if cur:
        out.append(cur)
    return out


def fmt(r):
    return f"y{r[0]}-{r[1]} h{r[1] - r[0] + 1} x{r[2]}-{r[3]}" if r else ""


if __name__ == "__main__":
    mode, key = sys.argv[1], sys.argv[2]
    ref, site = load(key)
    print(f"hauteur de page : maquette {ref.size[1]}  site {site.size[1]}")
    if mode == "filets":
        for a, b in zip_longest(filets(ref), filets(site)):
            print(f"{a!s:>6} {b!s:>6} {'' if a is None or b is None else f'{b - a:+d}'}")
    else:
        x0, x1, y0, y1 = map(int, sys.argv[3:7])
        print(f"{'maquette':>30} | {'site':>30}")
        for a, b in zip_longest(lignes(ref, x0, x1, y0, y1), lignes(site, x0, x1, y0, y1)):
            print(f"{fmt(a):>30} | {fmt(b):>30}")
