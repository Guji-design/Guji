# Site guji.fr — Label Guji

Site vitrine bilingue (français, anglais) de Label Guji, gemmologue et négociant en pierres de
couleur à Bangkok. Il reproduit la maquette du 27.11.2026 (`docs/maquette/`). **La maquette fait
foi** : toute modification visuelle doit rester fidèle à son esthétique (voir `docs/DESIGN.md`).

## Commandes

```bash
npm install          # une fois (Playwright, pour les captures)
npm run dev          # serveur PHP local : http://localhost:8090 (aucune compilation)
npm run lint         # vérifie la syntaxe de tous les fichiers PHP
npm run capture      # captures 1280 px de toutes les pages dans .captures/ (serveur dev lancé)
python3 scripts/mesurer.py filets accueil   # compare la position des sections avec la maquette
```

## Pile technique

- **PHP 8.1+ sans framework ni dépendance.** Chaque page est un `index.php` qui définit `$page`
  puis inclut l'en-tête et le pied de page communs :

  ```php
  <?php
  $page = ['key' => 'parcours', 'lang' => 'fr', 'title' => 'Parcours', 'description' => '…'];
  require __DIR__ . '/../inc/header.php';
  ?>
  … contenu de la page …
  <?php require __DIR__ . '/../inc/footer.php'; ?>
  ```
- Une seule feuille de style : `assets/css/style.css` (CSS natif, variables CSS, aucun framework).
- Un seul script : `assets/js/main.js` (menu mobile, liste des pièces jointes du formulaire).
- Polices Google Fonts : EB Garamond (texte) et Montserrat (menu, pied de page).
- **Déploiement** : l'hébergement récupère le dépôt Git, dont la racine est la racine du site.
  Rien à compiler : pousser suffit. `.htaccess` bloque `inc/`, `data/`, `docs/`, `scripts/`…
  Hébergeur : Hostinger (LiteSpeed). Le **staging** (branche `develop`) est protégé par mot de passe
  (utilisateur `guillaumesoubira`, empreinte dans `.htpasswd`) ; la règle de `.htaccess` dépend du nom
  d'hôte (libre sur guji.fr, www.guji.fr, local.guji.fr, localhost) et est identique dans `main`.
  Le chemin absolu de `AuthUserFile` doit correspondre au compte Hostinger du staging.
- **Formulaire de contact** : envoi SMTP par `inc/contact-form.php` + `inc/mailer.php`. Les
  identifiants ne sont jamais versionnés : `../guji-config.php` (au-dessus de la racine du site)
  ou `inc/config.local.php` (ignoré par Git), sur le modèle de `inc/config.local.example.php`.
  En local, Mailpit (FlyEnv) reçoit les messages : SMTP `127.0.0.1:1025`, interface http://localhost:8025.

## Arborescence

```
index.php, 404.php, sitemap.php, robots.txt, .htaccess, .user.ini
presentation/ parcours/ services/ services/gemmes/ services/accompagnement-de-projet/
bibliotheque/ questions/ contact/ mentions-legales/ confidentialite/      Pages FR (index.php)
en/ en/about/ en/background/ en/services/ en/services/gemstones/
en/services/project-support/ en/library/ en/questions/ en/contact/
en/legal-notice/ en/privacy/                                              Pages EN (index.php)
inc/
  header.php, footer.php     En-tête et pied de page communs à toutes les pages
  bootstrap.php              Fonctions : t(), url(), data(), photo(), btn(), btn_outline(),
                             text_link(), steps(), cta(), arrow(), e()
  config.php                 Réglages publics : menu, pied de page, courriel affiché, CV,
                             notes de maquette, règles des pièces jointes
  routes.php                 Adresse de chaque page en FR et en EN (sélecteur de langue, menu)
  i18n.php                   Textes communs FR / EN (menu, pied de page, boutons, formulaire)
  contact-form.php, mailer.php   Formulaire de contact et envoi SMTP
  partials/                  logo.svg, lang-switch.php, blocs partagés FR/EN (parcours,
                             bibliothèque, questions)
data/
  photos.json                Les 41 photos numérotées (fichier, légende, alt ; champs *_en)
  parcours.fr.json / .en.json, bibliotheque.fr.json / .en.json, questions.fr.json / .en.json
assets/  css/style.css, js/main.js, photos/*.webp, img/ (logos, favicon)
documents/                   Fichiers téléchargeables (ex. CV en PDF)
docs/
  DESIGN.md      Système graphique : couleurs, polices, tailles, composants, mesures
  CONTENU.md     Plan du site, éléments à compléter, décisions en attente
  PHOTOS.md      Correspondance numéro de photo → fichier → page
  maquette/      Maquette de référence, une image par page (1280 px de large)
scripts/
  router.php     Routeur du serveur de développement (reproduit .htaccess)
  capture.mjs    Captures Playwright + comparaison côte à côte avec la maquette (FR et EN)
  mesurer.py     Mesures pixel maquette / site (nécessite Pillow)
.agents/skills/  Procédures pour les agents IA (modifier le site, vérifier la fidélité)
```

## Où modifier quoi

| Besoin | Fichier |
|---|---|
| Texte d'une page | `<page>/index.php` **et** sa version `en/…/index.php` |
| En-tête, pied de page (structure) | `inc/header.php`, `inc/footer.php` |
| Libellés du menu, pied de page, devise, adresse, boutons | `inc/i18n.php` (FR et EN) |
| Ordre du menu, colonnes du pied de page, courriel, CV, notes de maquette | `inc/config.php` |
| Adresse (URL) d'une page | `inc/routes.php` + déplacer le dossier |
| Photo : remplacer, légende, cadrage | `data/photos.json` + `assets/photos/` (voir `docs/PHOTOS.md`) |
| Parcours (jalons, étapes, références) | `data/parcours.fr.json` et `.en.json` |
| Articles, vidéos, liens | `data/bibliotheque.fr.json` et `.en.json` |
| Questions / réponses | `data/questions.fr.json` et `.en.json` |
| Couleurs, tailles, espacements | `assets/css/style.css` (jetons en tête de fichier) |
| Formulaire : champs, messages | `inc/contact-form.php`, textes dans `inc/i18n.php` |
| Formulaire : destinataire, serveur SMTP | `../guji-config.php` ou `inc/config.local.php` (hors Git) |

## Conventions

- **Deux langues** : toute modification de texte se fait en français **et** en anglais. L'anglais
  est une adaptation, pas un mot-à-mot. Nouvelle page : la déclarer dans `inc/routes.php` et créer
  les deux fichiers `index.php`.
- **Typographie** : en français, espace avant `: ; ? !`, guillemets `« … »`, `n°` ; en anglais,
  guillemets `“ … ”`, pas d'espace avant la ponctuation, orthographe britannique (colour, jewellery).
- **Textes** : ne pas reformuler les textes de la maquette sans demande explicite ; ils ont été
  pesés (cf. `docs/CONTENU.md`, « Décisions à trancher »). Pas d'emoji, pas de superlatifs.
- **Échappement** : tout texte venant des données passe par `e()` ; les fonctions de
  `bootstrap.php` échappent déjà leurs arguments.
- **Structure d'une page** : un `<header class="hero">` (pastille `eyebrow`, `h1`, sous-titre),
  puis des `<section class="section">` à deux colonnes (titre 190 px à gauche, contenu à droite),
  séparées par un filet. Terminer par `<?= cta() ?>` (« Une demande ? ») si la maquette le prévoit.
- **Un seul `h1` par page** ; `h2` pour les titres de section, `h3` pour cartes et éléments de liste.
- **Photos** : toujours via `<?= photo(N) ?>` (numéro de `data/photos.json`), jamais de `<img>` en dur.
  Format WebP, 1600 px de large au plus.
- **CSS** : réutiliser les variables (`--marine`, `--filet`…) et les classes existantes avant d'en créer.
- **Notes de maquette** : les badges « Photo n° X », « [liens à insérer] » et autres annotations
  portent la classe `note-maquette`. Elles s'affichent tant que `showMockupNotes` vaut `true`
  dans `inc/config.php` ; passer à `false` avant la mise en ligne définitive.

## Vérification avant de terminer

1. `npm run lint` sans erreur, et la page répond : `curl -s -o /dev/null -w '%{http_code}' localhost:8090/<page>/`.
2. Pour toute modification visuelle : `npm run dev`, puis `npm run capture -- <page> en-<page>` et
   comparer `.captures/<page>-comparaison.png` (maquette à gauche, site à droite). Détails dans
   `.agents/skills/guji-verifier-maquette/SKILL.md`.
3. Vérifier aussi l'affichage mobile : `WIDTH=390 node scripts/capture.mjs <page>`.
