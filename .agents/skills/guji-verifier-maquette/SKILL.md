---
name: guji-verifier-maquette
description: Vérifie au pixel près que le site guji.fr reste fidèle à la maquette de référence (docs/maquette) grâce à des captures Playwright et des mesures Pillow. À utiliser après une modification visuelle, ou quand l'utilisateur signale un écart avec la maquette.
---

# Vérifier la fidélité à la maquette

La maquette de référence est dans `docs/maquette/` : une image WebP par page, 1280 px de large
(`01-accueil` … `09-contact`, `10-gabarit-webmestre` pour les valeurs du webmestre).

## Procédure

```
- [ ] 1. Lancer le serveur : npm run dev (serveur PHP, port 8090), en arrière-plan
- [ ] 2. Capturer : npm run capture -- [page…]   (pages : accueil presentation parcours services
         gemmes accompagnement bibliotheque questions contact ;
         version anglaise : préfixe en-, ex. en-accueil)
- [ ] 3. Regarder .captures/<page>-comparaison.png (maquette à gauche, site à droite)
- [ ] 4. Mesurer les écarts : python3 scripts/mesurer.py filets <page>
- [ ] 5. Zoomer sur une zone : python3 scripts/mesurer.py lignes <page> x0 x1 y0 y1
- [ ] 6. Corriger style.css, recapturer, recommencer jusqu'à écart ≤ 5 px par section
```

## Lire les mesures

- `filets` liste la position verticale des séparateurs de section dans la maquette et le site.
  Un écart qui apparaît entre deux filets désigne la section fautive.
- `lignes` liste chaque ligne de texte ou objet : `y` début-fin, hauteur `h`, étendue `x`.
  - Largeur différente pour un même texte → taille de police : cible ≈ taille × largeur maquette / largeur site.
  - Même largeur mais position décalée → marge ou interligne.
  - Colonne de contenu : x 326 à 1184 ; colonne des titres : x 96 à 286 (à 1280 px).
- Les pages anglaises (`en-…`) sont comparées à la maquette française : les longueurs de texte
  diffèrent, seuls la mise en page, les couleurs et les espacements doivent correspondre.
- Les captures ouvrent tous les `<details>` (la maquette montre le parcours complet déplié).
- Pour une capture mobile : `WIDTH=390 node scripts/capture.mjs <page>` (pas de comparaison :
  la maquette ne dessine pas le mobile ; vérifier lisibilité et absence de débordement).

## Points sensibles déjà calibrés

- En-tête 137 px, panneau à 48 px dessous, double filet décalé de 5 px : identiques au pixel.
- Tailles de sous-titre différentes selon la page (`hero__lead` 22 px, `--lg` 24 px) et marge basse
  de l'en-tête de page (`hero--loose` sur Présentation, Parcours, Services, Contact) : voulu, car mesuré.
- Dégradé du pied de page : arrêts de couleur relevés dans la maquette, ne pas simplifier.

Prérequis : PHP en ligne de commande, Playwright (`npm install` l'installe ; navigateurs :
`npx playwright install chromium` ou Chrome système), Python 3 avec Pillow.
