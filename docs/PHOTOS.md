# Photos

Toutes les photos sont dans `assets/photos/` (WebP) et décrites dans `data/photos.json`,
indexées par leur numéro de maquette. Une page les insère avec `<?= photo(N) ?>`.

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
| 2 | cao-dessin-montre | — | Photothèque |
| 3 | ilakaka-madagascar | Vue aérienne d’Ilakaka, Madagascar, 19 avril 2018. (Série Photos Ilak ciel du 19 avril 2018, recoupée avec Vue Ilakaka - 190418 TIFF.jpg, EXIF et relief. Vue voisine, fichier exact et auteur à identifier) | Accueil |
| 4 | birmanie-2006 | Birmanie, 2006 | Accueil |
| 5 | cristal-rubis-birman-rangoon-2006-hd | Cristal de rubis birman (enchères Emporium), Rangoon, 2006 | Accueil |
| 6 | saphirs-bruts-madagascar-2008 | Saphirs bruts, Madagascar, 4 août 2008. Photo : Vincent Pardieu. (Mada August 2008 by VP / 04 aug 2008 / DSC_3314.JPG) | Accueil |
| 7 | portrait-ilakaka-2018 | Ilakaka, 2018 | Archives du site |
| 8 | pierres-brutes-et-taillees-madagascar-2008 | Pierres brutes et pierres taillées, Madagascar, 4 août 2008. Photo : Vincent Pardieu. (Mada August 2008 by VP / 04 aug 2008 / DSC_3343.JPG) | Accueil, Présentation |
| 9 | pierres-brutes | Pierres brutes | Présentation |
| 10 | atelier-de-taille | Taille d’une pierre sur un disque de lapidaire. (Lieu, date et crédit à identifier) | Accueil, Présentation |
| 11 | terrain-madagascar | Mineurs dans une exploitation de saphirs, Madagascar, 4 août 2008. Photo : Vincent Pardieu. (Mada August 2008 by VP / 04 aug 2008 / DSC_3353.JPG, attribution des photos 6, 8 et 11 par recoupement entre « Best Of Vince », « Mada August 2008 by VP » et la mission de Vincent Pardieu mentionnée dans Parcours en 2008) | Parcours |
| 12 | terrain-asie-centrale-panjshir-2006 | Asie centrale, 2006 (Afghanistan, Panjshir) | Parcours |
| 13 | terrain-tanzanie-tunduru | Tanzanie, district de Tunduru | Parcours |
| 14 | terrain-thailande | Lapidaires à Chanthaburi, Thaïlande, 31 mai 2006. (Photos taille Chantha 2006 / PICT0945.JPG) | Parcours |
| 15 | reference-richard-hughes | (nom sur la carte) | Parcours |
| 16 | reference-vincent-pardieu | (nom sur la carte) | Parcours |
| 17 | reference-piat | (nom sur la carte) | Parcours |
| 18 | reference-vlad-yavorskyy | (nom sur la carte) | Parcours |
| 19 | calibres-alignes | Lot de pierres calibrées, 27 avril 2013. (pierres / DSC00893.JPG) | Services |
| 20 | etabli-lapidaire-pierres | Établi de lapidaire, 12 décembre 2016. (Lapidairerie / GUIL0554.JPG) | Services |
| 21 | rapport-gemmologique-specimen-anonymise | Détail d’un rapport spécimen. Champs et identifiants masqués. | Gemmes |
| 22 | mine-artisanale-ilakaka-g-soubiraa | Mine artisanale d’Ilakaka, Madagascar. Photo : Guillaume Soubiraa, GEMMES n° 6, 2025. (GEMMES n° 6, p. 74, fig. 4. Année de publication) | Gemmes |
| 23 | pierres-brutes-ilakaka | Pierres brutes, Ilakaka | Gemmes |
| 24 | pierres-tri-etabli | Pierres de couleur et plateau de tri, 12 décembre 2016. (Lapidairerie / GUIL0595.JPG) | Gemmes |
| 25 | cao-dessin-montre | — | Accompagnement |
| 26 | atelier-de-taille-meule | Le lapidaire ajuste la pierre contre la meule. (Lieu, date et crédit à identifier) | Accompagnement |
| 27 | controle-outil-atelier | Contrôle à l’atelier de taille | Accompagnement |
| 28 | bague-piece-achevee | Une pièce achevée | Accompagnement |
| 29 | montre-portee-test-ia | Image de test générée par IA, à remplacer | Accompagnement |
| 30–35 | article-* | (couvertures d'articles) | Bibliothèque |
| 36 | youtube-different-rules | (chaîne YouTube) | Bibliothèque |
| 37–41 | video-* | (titre de la vidéo) | Bibliothèque |
| 42–43 | civisme-affiche-* | Deux versions de l’affiche sur la protection de l’enfance | Civisme |
| 44–46 | civisme-sud-ouest-* | Panneaux du Sud-Ouest malgache | Civisme |
| 47–50 | civisme-tulear-* | Kakémonos de Tuléar | Civisme |
| 51 | portrait-guillaume-bangkok-2026 | Bangkok, 2026. Photogramme de Gem Adventurer. | Accueil, Présentation |
| 52 | sertissage-bague-alo | Sertissage d’une pierre dans une bague. Photogramme du documentaire ALO (2020). (ALO, 21 min 54 s. Année de sortie du film) | Accompagnement de projet |
| 53 à 64 | civisme-* | Premières pages des PDF, dans l’ordre des documents de l’archive. Le titre du lien décrit chaque couverture. | Civisme |

La photo n° 5 provient du fichier original DSCN0496.JPG, classé dans les archives Myanmar (MCC).

Les photos 2 et 25 partagent le même fichier. Les nouvelles photos d’atelier et de pierres proviennent des archives du projet de site. Leurs légendes ne précisent ni date ni lieu lorsque ces informations restent à confirmer.
