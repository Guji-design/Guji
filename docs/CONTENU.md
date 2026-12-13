# Contenu du site — plan, sources, éléments à compléter

## Décisions du 10–11.12.2026

- L'accueil répond au besoin du visiteur et présente les deux services ; le Parcours reste séparé.
- L'ouverture des pages éditoriales suit « question, réponse, photos en bande » ; les blocs de réponse
  portent un numéro. Le menu principal met en avant Pierres, Ateliers, Parcours et Contact.
- La devise retenue est « La confiance ne s’accorde pas. Elle se mérite. ». Elle ne figure qu'en
  conclusion, dans le pied de page commun.
- L'invitation est « Décrivez-moi votre besoin. Contactez-moi. » et mène au formulaire avec le bouton
  « Écrire à Guji ».
- Les références nominatives ont été retirées du Parcours tant que les autorisations écrites ne sont
  pas confirmées. Leurs données restent dans `data/parcours.*.json` pour révision ultérieure.
- Les promesses de réponse sous 48 heures et d'expédition assurée ont été retirées là où elles
  figuraient, faute de confirmation dans les retours.
- Les photos existantes s'ouvrent dans une galerie par page. Les vignettes de vidéo gardent leur lien
  externe dans le titre, séparé de l'image.

Les textes proviennent de la maquette du 27.11.2026 ; les points ouverts, du dossier de passation
remis avec elle. Mettre ce fichier à jour quand un point est réglé.

## Plan du site

Chaque page existe en français et en anglais ; les adresses sont déclarées dans `inc/routes.php`.

| Page | Adresse FR | Adresse EN | Menu actif |
|---|---|---|---|
| Accueil | `/` | `/en/` | Logo |
| Présentation | `/presentation/` | `/en/about/` | — (pied de page) |
| Services | `/services/` | `/en/services/` | — |
| Pierres | `/services/gemmes/` | `/en/services/gemstones/` | Pierres |
| Ateliers | `/services/accompagnement-de-projet/` | `/en/services/project-support/` | Ateliers |
| Parcours | `/parcours/` (+ `data/parcours.*.json`) | `/en/background/` | Parcours |
| Bibliothèque | `/bibliotheque/` (ancres `#articles`, `#youtube`, `#documentaires`, + `data/bibliotheque.*.json`) | `/en/library/` | — (pied de page) |
| Questions | `/questions/` (+ `data/questions.*.json`) | `/en/questions/` | — (pied de page) |
| Contact | `/contact/` | `/en/contact/` | Contact |
| Mentions légales | `/mentions-legales/` | `/en/legal-notice/` | — |
| Confidentialité | `/confidentialite/` | `/en/privacy/` | — |

Le fichier d'une page est `<adresse>/index.php`. La rubrique active du menu découle de la clé
`key` de `$page` (champ `nav` de `inc/routes.php` pour les exceptions).

## Choix faits lors de l'intégration

- « Parcours complet · 16 étapes » est replié par défaut (dossier de passation : « repliées sous
  Parcours complet ») ; la maquette le montre déplié pour mémoire. Les captures l'ouvrent.
- Questions : toutes les réponses sont dépliées par défaut, comme dans la maquette (pastille « − »).
- Les badges « Photo n° X » et « [liens à insérer] » sont des notes de maquette : classe
  `note-maquette`, désormais masquées (`showMockupNotes` vaut `false` dans `inc/config.php`).
- Les liens encore inconnus (articles, vidéos, CV) pointent vers `#` ; les renseigner dans les
  fichiers de données (`links`, `url`) et `cvUrl` (`inc/config.php`).
- Formulaire de contact : envoi SMTP vers l'adresse `contact_to` du fichier d'identifiants
  (`../guji-config.php` ou `inc/config.local.php`). Sans ce fichier, le visiteur voit « Le formulaire
  n'est pas encore raccordé ». Protection anti-robots : champ piège + délai minimal de 3 secondes.
  Pièces jointes : 5 fichiers, 10 Mo en tout, formats listés dans `inc/config.php`.
- Version anglaise : rédigée par l'IA à partir du français (décembre 2026), **à relire par Guji**.

## À compléter avant la mise en ligne (dossier de passation, partie A)

| Page | Élément | Qui |
|---|---|---|
| Accueil | Droits et crédits des photos d'ouverture ; courriel en @guji.fr | Guji |
| Présentation | Nombre d'années dans les gemmes ; accord de l'atelier partenaire pour la photo ; mention de la société après immatriculation | Guji |
| Pierres | Valider la formulation « le terrain depuis plus de vingt ans » ; droits et crédits des photos | Guji |
| Ateliers | Types d'ateliers, suivi de production et contrôle qualité à documenter ; accord de confidentialité ; formalités d'export et d'expédition | Guji, juriste |
| Bibliothèque | Titre, année et lien de chaque vidéo ; vignettes CNN et ALO ; rôle dans chaque film ; lecteur de la chaîne YouTube ; liens des articles | Guji |
| Parcours | Période du rôle de directeur de développement (2010–2015 ou 2020–2022) ; lien du CV ; autorisations écrites avant tout affichage des quatre références | Guji |
| Questions | Réponses à rédiger : traitements, origine, naturelles ou synthétiques, paiement, confidentialité (`answer` vide dans `questions.json`) | Guji |
| Contact | Formats et taille des pièces jointes (ou retrait) ; tranches de budget ; adresse @guji.fr ; identifiants SMTP de la boîte d'envoi | Guji, prestataire |
| Version anglaise | Relire la traduction proposée (`en/`, `data/*.en.json`, `inc/i18n.php`) | Guji |

Photos marquées « Image de test générée par IA, à remplacer » : n° 20, 27, 29.

## Mentions légales (partie B) — aucune n'est rédigée

Éditeur (société en cours de constitution), directeur de la publication, hébergeur, politique de
confidentialité (RGPD, PDPA thaïlandaise), bandeau cookies si mesure d'audience, conditions de vente,
crédits photos. À faire valider par un juriste.

## Décisions à trancher (partie D)

| Sujet | Options | Avis du dossier |
|---|---|---|
| Promesse de l'Accompagnement | A. « Chaque étape est sous contrôle. » (en ligne) B. « … documentée. » C. « … vérifiable. » | B ou C |
| « Expédition assurée » | Garantie ou assurance du transport ? | Préciser, sinon retirer le mot |
| Pièces jointes du formulaire | Conservées ou retirées | Retirer |
| Devise sur l'Accueil | Texte du 10.12.2026 retenu | Une seule fois, dans le pied de page |
| Laboratoires cités | Richard Hughes (référence) a cofondé Lotus Gemology | Le signaler, ou ne pas le citer en premier |
| Rôle agro-industriel | 2010–2015 ou 2020–2022 | Réponse de Guji |

## Référencement

Chaque page a un `title` et une `description` dans son en-tête YAML ; un seul `h1` ; texte
alternatif dans `data/photos.json` (FR et EN) ; balises `hreflang` entre les deux langues ;
`sitemap.php` (généré depuis `inc/routes.php`) déclaré dans `robots.txt`.
