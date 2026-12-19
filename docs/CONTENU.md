# Contenu du site — plan, sources, éléments à compléter

Les textes proviennent de la maquette du 27.11.2026 ; les points ouverts, du dossier de passation
remis avec elle. Mettre ce fichier à jour quand un point est réglé.

## Plan du site

Chaque page existe en français et en anglais ; les adresses sont déclarées dans `inc/routes.php`.

| Page | Adresse FR | Adresse EN | Menu actif |
|---|---|---|---|
| Accueil | `/` | `/en/` | Accueil |
| Présentation | `/presentation/` | `/en/about/` | Présentation |
| Services | `/services/` | `/en/services/` | Services |
| Gemmes | `/services/gemmes/` | `/en/services/gemstones/` | Services |
| Accompagnement de projet | `/services/accompagnement-de-projet/` | `/en/services/project-support/` | Services |
| Parcours | `/parcours/` (+ `data/parcours.*.json`) | `/en/background/` | Parcours |
| Bibliothèque | `/bibliotheque/` (ancres `#articles`, `#youtube`, `#documentaires`, + `data/bibliotheque.*.json`) | `/en/library/` | Bibliothèque |
| Civisme | `/bibliotheque/civisme/` (+ `data/civisme.json`) | `/en/library/civic-engagement/` | Bibliothèque |
| Questions | `/questions/` (+ `data/questions.*.json`) | `/en/questions/` | Questions |
| Contact | `/contact/` | `/en/contact/` | Contact |
| Mentions légales | `/mentions-legales/` | `/en/legal-notice/` | — |
| Confidentialité | `/confidentialite/` | `/en/privacy/` | — |

Le fichier d'une page est `<adresse>/index.php`. La rubrique active du menu découle de la clé
`key` de `$page` (champ `nav` de `inc/routes.php` pour les sous-pages de Services).

## Choix faits lors de l'intégration

- Le bouton Civisme sous l’introduction de la Bibliothèque mène aux quatre dossiers sur les
  actions associatives à Madagascar. Les fichiers sont présentés par projet et les PDF en français
  se trouvent dans `documents/civisme/`. Les affiches et panneaux s’ouvrent dans la galerie du site.

- « Parcours complet · 16 étapes » est replié par défaut (dossier de passation : « repliées sous
  Parcours complet ») ; la maquette le montre déplié pour mémoire. Les captures l'ouvrent.
- Questions : toutes les réponses sont dépliées par défaut, comme dans la maquette (pastille « − »).
- Les badges « Photo n° X », « [liens à insérer] » et la note « Quatre petites photos… » sont des
  notes de maquette : classe `note-maquette`, masquées dès que `showMockupNotes` vaut `false`
  (`inc/config.php`).
- Les liens encore inconnus (articles, vidéos, CV) pointent vers `#` ; les renseigner dans les
  fichiers de données (`links`, `url`) et `cvUrl` (`inc/config.php`).
- Formulaire de contact : envoi SMTP vers l'adresse `contact_to` du fichier d'identifiants
  (`../guji-config.php` ou `inc/config.local.php`). Sans ce fichier, le visiteur voit « Le formulaire
  n'est pas encore raccordé ». Protection anti-robots : champ piège + délai minimal de 3 secondes.
  Pièces jointes : 5 fichiers, 10 Mo en tout, formats listés dans `inc/config.php`.
- Version anglaise : rédigée par l'IA à partir du français (décembre 2026), **à relire par Guji**.
  « Expédition assurée » est rendu par « Shipping handled » en attendant la décision ci-dessous.

## À compléter avant la mise en ligne (dossier de passation, partie A)

| Page | Élément | Qui |
|---|---|---|
| Accueil | Photos d'ouverture (pierres taillées, CAO ou atelier) ; engagements 02 et 03 à valider ; courriel en @guji.fr | Guji |
| Présentation | Nombre d'années dans les gemmes ; accord de l'atelier partenaire pour la photo ; mention de la société après immatriculation | Guji |
| Gemmes | Confirmer la règle commerciale sur les rapports de laboratoire. La photo n° 21 présente un spécimen anonymisé. | Guji |
| Accompagnement | Accord de confidentialité (modèle) ; protection des fichiers ; sens de « assurée » ; formalités d'export et de douane ; assurance du transport ; contrat ; formulation de la promesse | Guji, juriste |
| Bibliothèque | Titre, année et lien de chaque vidéo ; vignettes CNN et ALO ; rôle dans chaque film ; lecteur de la chaîne YouTube ; liens des articles | Guji |
| Parcours | Période du rôle de directeur de développement (2010–2015 ou 2020–2022) ; lien du CV ; témoignages et fonction des quatre références | Guji |
| Questions | Les 14 réponses sont rédigées en français et en anglais. Les quatre propositions sur les traitements, la provenance, les synthèses et le paiement sont à relire sur le staging. | Guji |
| Contact | Formats et taille des pièces jointes (ou retrait) ; tranches de budget ; adresse @guji.fr ; identifiants SMTP de la boîte d'envoi | Guji, prestataire |
| Version anglaise | Relire la traduction proposée (`en/`, `data/*.en.json`, `inc/i18n.php`) | Guji |

La photo de test n° 29 est retirée de l’affichage. Le portrait de Bangkok est un photogramme de Gem Adventurer (2026). Le geste de sertissage est illustré par un photogramme du documentaire ALO (21 min 54 s). L’original haute définition de la photo n° 5 a été retrouvé dans les archives du voyage en Birmanie.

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
| Devise sur l'Accueil | Présente sous le bouton et dans le pied de page | Une seule fois, sous le bouton |
| Laboratoires cités | Richard Hughes (référence) a cofondé Lotus Gemology | Le signaler, ou ne pas le citer en premier |
| Rôle agro-industriel | 2010–2015 ou 2020–2022 | Réponse de Guji |

## Suivi du PDF annoté du 14 décembre 2026

- Le staging conserve l’ouverture de la refonte et la devise en fin d’accueil. Les dates ont été retirées en attendant un récit associé.
- Le texte suit la décision éditoriale du 14 décembre sur les laboratoires de Bangkok. Lorsqu’un rapport est prévu, il précède le paiement. La règle commerciale définitive reste à confirmer.
- Lien rétabli vers la page officielle de Follow the Zebra. Le CV et les autres liens manquants ne sont pas affichés. Le visuel n° 23 (750 px) a été retiré de la page Gemmes en attendant un original ou un remplacement documenté. La FAQ sur la confidentialité des conceptions reprend les conditions écrites annoncées sur la page Accompagnement.
- Audit du 14 décembre, points 1 à 6 validés. Vingt ans de terrain, dont quinze ans de vie professionnelle à Madagascar. Bangkok comme base commerciale. Rapport selon les besoins, communiqué avant paiement si prévu. Onze étapes, pièce témoin selon le projet et suivi à distance convenu par écrit. Civisme reprend les chiffres du bilan 2012 (p. 3) et du compte rendu d’octobre 2018 (p. 2). Ne pas attribuer de nouvelle responsabilité personnelle sans source. Les photos et les liens vidéo restent hors périmètre. Mission Idyl : coordination de la production et contrôle qualité à Bangkok. Les CV publics abrégés reprennent le CV du 24 juin 2026 et la chronologie de Parcours. Le nom Idyl renvoie à https://idyl.com/ dans les deux chronologies.
- Civisme : l’extrait du bilan Vez’tival reprend les pages originales 1, 4, 7, 17 et 99. Il est proposé en téléchargement en français. L’archive comprend aussi les pages 1 et 17 du Bulletin du Sud-Ouest n° 1 (février 2016) et l’encadré sur le lancement officiel du Vez’tival (page 2 du dossier d’octobre 2016, en français et en malgache). Sélection et publication validées par Guji.
- Le formulaire exige un consentement et renvoie vers la page Confidentialité. Avant publication publique, préciser la durée de conservation des courriels et faire valider le texte par un juriste. Mentions légales provisoires. Compléter les coordonnées et la qualité de l’éditeur, la direction de publication, la forme et l’immatriculation éventuelles et les coordonnées de l’entité Hostinger contractante avant publication publique.

## Référencement

Chaque page a un `title` et une `description` dans son tableau PHP `$page` ; un seul `h1` ; texte
alternatif dans `data/photos.json` (FR et EN) ; balises `hreflang` entre les deux langues ;
`sitemap.php` (généré depuis `inc/routes.php`) déclaré dans `robots.txt`.
