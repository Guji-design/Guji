# Système graphique — Label Guji

## Mise à jour éditoriale du 11.12.2026

Les retours du 10.12.2026 remplacent l'ordre de lecture des pages de la maquette initiale :
question et réponse brève en ouverture, photos en bande, trois ou quatre blocs de réponse numérotés,
invitation à écrire, puis devise dans le pied de page. L'accueil présente d'abord les deux services ;
le parcours détaillé reste sur sa propre page. La palette, les polices, les filets et les composants
de la maquette restent la référence visuelle. Les comparaisons pixel avec `docs/maquette/` ne peuvent
plus servir à aligner les sections dont le contenu a changé.

Source : maquette du 27.11.2026 (`docs/maquette/`), page « Gabarit du site — caractéristiques pour
le webmestre » (`docs/maquette/10-gabarit-webmestre.webp`) et mesures pixel faites sur la maquette
à 1280 px de large. Les valeurs ci-dessous sont celles appliquées dans `assets/css/style.css`.

## Esprit

Éditorial, sobre, « papier » : fond ivoire, un panneau central encadré d'un double filet argent,
typographie Garamond, une seule couleur d'accent (le bleu marine). Aucune ombre, aucun dégradé
sauf celui du pied de page, aucun arrondi sauf les pilules (boutons, pastilles) et les pastilles rondes.

## Couleurs

| Variable | Valeur | Usage |
|---|---|---|
| `--marine` | `#0B1F3A` | titres, boutons, liens actifs, pied de page |
| `--anthracite` | `#2F3437` | texte courant |
| `--gris-bleu` | `#5A6068` | sous-titres, légendes, étiquettes de formulaire |
| `--argent` | `#9AA1A9` | filets, cadres, numéros d'étape — **jamais pour du texte à lire** |
| `--ivoire` | `#F5F2EC` | fond de page, fond des cartes et champs, texte sur marine |
| `--ivoire-clair` | `#F8F6F1` | fond du panneau central |
| `--sable` | `#E7E2D8` | emplacements de photo (fond d'attente, bandes des photos « contain ») |

## Polices

- **EB Garamond** 400 (droit et italique), 500 : tout le texte, titres, boutons, légendes.
- **Montserrat** 400, 500 : menu, sélecteur FR | EN, rubriques et liens du pied de page (capitales espacées).

## Tailles (px, largeur 1280)

| Élément | Taille / interligne | Couleur |
|---|---|---|
| Titre de page `h1` | 40 / 1,18 (Accueil : 44 / 1,15) | marine |
| Sous-titre d'en-tête `.hero__lead` | 22 / 1,55 ; `--lg` 24 / 1,5 (Accueil, Présentation) | anthracite |
| Phrase en italique `.hero__accent` | 21 italique | marine |
| Titre de section `h2` | 28 / 1,2 | marine |
| Sous-titre de section | 15 | gris-bleu |
| Texte courant | 19 / 1,6 | anthracite |
| Texte d'introduction `.lead` (Accueil, « Qui, quoi, où ») | 24 / 1,6 | anthracite |
| Citation `.quote` | 30 italique / 1,3 | marine |
| Étapes numérotées | numéro 20 argent (espacement 0,1 em), texte 20 / 1,5 marine | |
| Liste « Deux axes » | 22 | marine |
| Publications (Accueil) | titre 22, source 16 | marine / gris-bleu |
| Titre d'article (Bibliothèque) | 25 ; source 16 ; résumé 18 / 1,55 | |
| Laboratoires | nom 23 ; description 18 | |
| Jalons du parcours | date 22 ; texte 16 / 1,6 | |
| Parcours complet | date 19 (espacement 0,04 em) ; texte 19 / 1,63 | |
| Questions | question 21 ; réponse 18 / 1,6, largeur max 680 | |
| Légende de photo | 15 | anthracite |
| Badge « Photo n° X » | 16, graisse 500, fond marine | ivoire |
| Pastille de rubrique `.eyebrow` | 13, petites capitales, espacement 0,2 em | gris-bleu |
| Menu (Montserrat) | 12, capitales, espacement 0,11 em ; 500 + filet pour la page active | marine |
| Pied de page : rubriques / liens (Montserrat) | 11, capitales, espacement 0,18 / 0,14 em | argent / ivoire |
| Pied de page : devise | 26 italique, centrée | ivoire |

## Mise en page

- **En-tête** fixe, hauteur 137 px (marges 36 px), fond ivoire, filet bas. Logo centré (64 px de haut),
  FR | EN tout à gauche, 3 liens à gauche du logo, 4 à droite, 35 px entre les liens.
- **Panneau central** : largeur max 1200 px, marges latérales 40 px, 48 px sous l'en-tête ;
  filet 1 px + second filet décalé de 5 px (`outline`) ; fond ivoire clair ; marges intérieures 64 / 56 px.
- **En-tête de page** (`.hero`) : pastille, `h1`, sous-titre ; marge basse 24 px (`.hero--loose` : 41 px).
- **Section** : grille « titre 190 px | contenu », écart 40 px, marges 44 px haut et bas, filet au-dessus.
  Variante `.section--aside` : « titre | texte | photo 260 px » (Présentation).
- **Photos** : même hauteur dans une rangée, alignées en haut ; badge puis légende sous la photo.
  Hauteurs : ouverture Accueil 400, « Sur le terrain » Accueil 190, terrains et 3 photos 170,
  portraits 348, Présentation 220 / 200, cartes 130 à 200, bannière Gemmes 360, YouTube 300, vidéos 190.
- **Cartes** : cadre argent, fond ivoire, marges 24 px, même hauteur dans une rangée ; écart 24 px
  (références : 30 px). Cartes Services : contenu calé en bas, bouton pleine largeur.
- **Couvertures d'articles** : cadre 260 × 120, filet argent, fond blanc, image entière centrée.
- **Pied de page** : dégradé de l'ivoire au marine sur 250 px (courbe douce, valeurs relevées dans
  la maquette), puis fond marine. Logo ivoire 84 px ; grille 366 / 294 / 294 px ; devise ; ligne de bas.

## Composants (fonctions PHP de `inc/bootstrap.php`)

- `btn($label, $url)` — bouton principal : pilule marine, texte ivoire 18 px, marges 8 8 8 26 px,
  pastille ronde 38 px ivoire avec flèche ↗ (pivote au survol). `btn--block` : pleine largeur.
- `btn_outline($label, $url, $icon)` — bouton secondaire : contour marine, 16 px, marges 8 × 20 px ;
  icônes `plus`, `down`, `right`, `ne`.
- `text_link($label, $url)` — lien souligné d'un filet argent.
- `steps([...])` — étapes numérotées 01, 02… ; éléments en chaîne ou `['title' => …, 'text' => …]`.
- `cta()` — section finale « Une demande ? » + bouton « Prendre contact ».
- `photo(N, 'classes')` — photo numérotée de `data/photos.json` (texte alternatif et légende selon la langue).
  Les images ouvrent une galerie modale au clic : boutons précédent/suivant, flèches du clavier,
  glissement horizontal sur écran tactile et fermeture par Échap. Les emplacements sans fichier
  ne sont pas interactifs.
- Accordéon des questions : `<details class="faq__item">`, pastille ronde 30 px (− ouvert, + fermé).
- Formulaire : champs 46 px (message 130 px), cadre argent, fond ivoire ; choix en pastilles
  (boutons radio stylés) ; zone de pièces jointes à bord pointillé.

## Écrans étroits (non dessinés dans la maquette)

- ≤ 1080 px : le menu passe dans un panneau déroulant (bouton à deux traits à droite).
- ≤ 900 px : sections sur une colonne, panneau et marges réduits, jalons sur 2 colonnes.
- ≤ 640 px : toutes les grilles sur une colonne.

## États

Survol : filet argent sous les liens du menu, flèche du bouton qui pivote, pastille ronde remplie
de marine. Focus clavier : contour marine 1 px décalé de 3 px. Animations désactivées si
l'utilisateur a choisi « réduire les animations ».
