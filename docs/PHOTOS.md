# Photos

Toutes les photos sont dans `assets/photos/` (WebP) et décrites dans `data/photos.json`,
indexées par leur numéro de maquette. Une page les insère avec `<?= photo(N) ?>`.
Les photos présentes sur une même page se parcourent dans l'ordre d'affichage dans la galerie.
Un emplacement sans fichier n'ouvre pas la galerie.
La table ci-dessous conserve les numéros de la maquette initiale ; certaines photos sont réutilisées
sur d'autres pages depuis la refonte éditoriale du 11.12.2026. Le code des pages indique leur emploi actuel.

## Remplacer une photo

1. Convertir l'image en WebP, 1600 px de large au plus, qualité ~82 :
   `python3 -c "from PIL import Image; im=Image.open('source.jpg').convert('RGB'); im.thumbnail((1600,1600)); im.save('assets/photos/nom.webp', quality=82, method=6); print(im.size)"`
2. Dans `data/photos.json`, mettre à jour `file`, `width`, `height` (valeurs affichées), `alt`, `caption`
   et leurs versions anglaises `alt_en`, `caption_en` (à défaut, le français s'affiche aussi en anglais).
3. Cadrage : `position` (ex. `"center 30%"`) déplace le cadrage d'une photo recadrée ;
   `"fit": "contain"` montre l'image entière sur le fond `background` (sable par défaut).
4. Photo absente : `"file": ""` et `"placeholder": "[texte]"` (et `placeholder_en`) affichent un emplacement sable.

## Correspondance

Légendes ci-dessous en français ; les versions anglaises sont dans `data/photos.json`.

| N° | Fichier | Légende | Page |
|---|---|---|---|
| 1 | pierres-de-couleur-taillees | Pierres de couleur taillées | Accueil |
| 2 | cao-dessin-montre | — | Accueil |
| 3 | ilakaka-madagascar | Ilakaka, Madagascar. | Accueil |
| 4 | birmanie-2006 | Birmanie, 2006 | Accueil |
| 5 | cristal-rubis-birman-rangoon-2006 | Cristal de rubis birman (enchères Emporium), Rangoon, 2006 | Accueil |
| 6 | saphirs-bruts-madagascar-2008 | Saphirs bruts, Madagascar, 2008 | Accueil |
| 7 | portrait-ilakaka-2018 | Ilakaka, 2018 | Présentation |
| 8 | pierres-brutes-et-taillees-madagascar-2008 | Pierres brutes et pierres taillées, Madagascar, 2008 | Présentation |
| 9 | pierres-brutes | Pierres brutes | Présentation |
| 10 | atelier-de-taille | Atelier de taille | Présentation |
| 11 | terrain-madagascar | Madagascar | Parcours |
| 12 | terrain-asie-centrale-panjshir-2006 | Asie centrale, 2006 (Afghanistan, Panjshir) | Parcours |
| 13 | terrain-tanzanie-tunduru | Tanzanie, district de Tunduru | Parcours |
| 14 | terrain-thailande | Thaïlande | Parcours |
| 15 | reference-richard-hughes | (nom sur la carte) | Parcours |
| 16 | reference-vincent-pardieu | (nom sur la carte) | Parcours |
| 17 | reference-piat | (nom sur la carte) | Parcours |
| 18 | reference-vlad-yavorskyy | (nom sur la carte) | Parcours |
| 19 | pierres-brutes | Pierres brutes | Services |
| 20 | montre-test-ia | Image de test générée par IA, à remplacer | Services |
| 21 | *(à fournir)* | Un rapport signé par un laboratoire tiers. | Gemmes |
| 22 | saphirs-bruts-madagascar-2008 | Pierres brutes, Madagascar, 2008 | Gemmes |
| 23 | pierres-brutes-ilakaka | Pierres brutes, Ilakaka | Gemmes |
| 24 | pierres-de-couleur-taillees | Pierres de couleur taillées | Gemmes |
| 25 | cao-dessin-montre | — | Accompagnement |
| 26 | atelier-de-taille-meule | Atelier de taille | Accompagnement |
| 27 | bague-saphir-test-ia | Image de test générée par IA, à remplacer | Accompagnement |
| 28 | bague-piece-achevee | Une pièce achevée | Accompagnement |
| 29 | montre-portee-test-ia | Image de test générée par IA, à remplacer | Accompagnement |
| 30–35 | article-* | (couvertures d'articles) | Bibliothèque |
| 36 | youtube-different-rules | (chaîne YouTube) | Bibliothèque |
| 37–41 | video-* | (titre de la vidéo) | Bibliothèque |

Plusieurs numéros partagent le même fichier (1 et 24, 2 et 25, 6 et 22, 9 et 19) : remplacer
le fichier change toutes les pages qui l'utilisent ; pour n'en changer qu'une, créer un nouveau fichier.
