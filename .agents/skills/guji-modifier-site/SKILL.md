---
name: guji-modifier-site
description: Modifie le site guji.fr (Label Guji, PHP, bilingue FR/EN) — textes, traductions, photos, pages, sections, menu, questions, articles, vidéos, parcours, formulaire de contact — en respectant la maquette et le système graphique. À utiliser pour toute demande de modification, d'ajout ou de suppression de contenu ou de mise en page sur ce site.
---

# Modifier le site Label Guji

Lire d'abord `AGENTS.md` (arborescence, conventions). Pour toute modification visuelle, lire aussi
`docs/DESIGN.md`. Pour un point de contenu en attente, consulter `docs/CONTENU.md`.

## 1. Situer la modification

| Demande | Où intervenir |
|---|---|
| Texte d'une page | `<page>/index.php` **et** `en/<page-en>/index.php` (correspondances dans `inc/routes.php`) |
| Menu, pied de page, devise, boutons communs | `inc/i18n.php` (FR + EN), ordre dans `inc/config.php` |
| Structure de l'en-tête / du pied de page | `inc/header.php`, `inc/footer.php` (communs à toutes les pages) |
| Photo (remplacer, légende, cadrage) | `data/photos.json` + `assets/photos/` — procédure dans `docs/PHOTOS.md` |
| Jalons, étapes du parcours, références | `data/parcours.fr.json` + `data/parcours.en.json` |
| Articles, liens, YouTube, documentaires | `data/bibliotheque.fr.json` + `.en.json` |
| Questions / réponses | `data/questions.fr.json` + `.en.json` (réponse vide = question seule) |
| Courriel affiché, CV, notes de maquette, pièces jointes | `inc/config.php` |
| Style | `assets/css/style.css` — variables en tête de fichier |

## 2. Gabarits à réutiliser

Section standard (titre à gauche, contenu à droite) :

```php
<section class="section">
  <div class="section__head">
    <h2 class="section__title">Titre</h2>
    <p class="section__sub">Sous-titre facultatif.</p>
  </div>
  <div class="section__body">
    <p>Texte.</p>
  </div>
</section>
```

Fonctions disponibles dans toutes les pages (`inc/bootstrap.php`, déjà chargé par `header.php`) :

- `<?= btn('Prendre contact', url('contact')) ?>` — bouton principal
- `<?= btn_outline('Télécharger le CV (PDF)', $url, 'down') ?>` — bouton secondaire
- `<?= steps(['Étape un.', 'Étape deux.']) ?>` ou `steps([['title' => 'La demande.', 'text' => '…']])`
- `<?= photo(12) ?>` ; grilles : `<div class="photo-grid photo-grid--2 photo-grid--terrain">`, `photo-grid--3`
- Cartes : `<div class="cards cards--2"><article class="card">…</article></div>`
- `<?= cta() ?>` — section finale « Une demande ? » / « An enquiry? »
- `url('cle')` — adresse d'une page dans la langue courante ; `t('cle')` — texte de `inc/i18n.php`
- `data('parcours')` — fichier de données dans la langue courante ; `e($texte)` — échappement HTML

Nouvelle page :
1. Déclarer la clé et ses deux adresses dans `inc/routes.php`.
2. Copier une page proche (FR et EN), adapter `$page` (`key`, `lang`, `title`, `description`)
   et la profondeur des `require __DIR__ . '/../inc/header.php'`.
3. Ajouter le libellé `page.<clé>` dans `inc/i18n.php` (FR et EN), puis la clé au menu ou au pied
   de page dans `inc/config.php` si besoin ; ajouter la page au tableau de `docs/CONTENU.md`.

## 3. Règles

- Rester fidèle à la maquette : mêmes couleurs, polices, tailles, filets, espacements. Ne pas
  introduire d'ombres, d'arrondis (hors pilules), de nouvelles couleurs ni de bibliothèques.
- Toujours modifier les deux langues. L'anglais est une adaptation naturelle (orthographe
  britannique), pas un mot-à-mot ; signaler à l'utilisateur toute traduction à faire relire.
- Français soigné : espace avant `: ; ? !`, guillemets `« »`, pas d'emoji, pas de superlatifs.
  Ne pas réécrire un texte existant sans demande explicite.
- Un seul `h1` par page ; toute photo a un texte alternatif (`alt` et `alt_en`).
- Nouvelle photo : WebP, 1600 px de large au plus, nom de fichier descriptif en minuscules avec tirets.
- Ne jamais versionner d'identifiants (SMTP…) : ils vont dans `inc/config.local.php` ou `../guji-config.php`.
- Garder `docs/*.md` à jour si la modification change la structure, le design ou un point « à compléter ».

## 4. Vérifier

1. `npm run lint` sans erreur ; `npm run dev`, puis chaque page modifiée répond 200 (FR et EN).
2. Modification visuelle : appliquer le skill `guji-verifier-maquette` (captures + comparaison).
3. Contrôler la version mobile : `WIDTH=390 node scripts/capture.mjs <page>` puis lire la capture.
4. Formulaire modifié : envoyer un message de test et le lire dans Mailpit (http://localhost:8025).
