<?php
/*
 * Réglages publics du site (versionnés). Les identifiants SMTP ne vont PAS ici :
 * voir inc/config.local.example.php.
 */
return [
    'name' => 'Label Guji',
    'url' => 'https://guji.fr',

    // Adresse affichée sur la page Contact (vide = non affichée).
    'email' => '',

    // Lien du CV au format PDF (ex. /documents/cv-label-guji.pdf). Vide = lien inactif.
    'cvUrl' => '/documents/cv-guillaume-soubiraa-fr.pdf',
    'cvUrlEn' => '/documents/cv-guillaume-soubiraa-en.pdf',

    // Badges « Photo n° X », « [liens à insérer] »… de la maquette. Passer à false avant la mise en ligne.
    'showMockupNotes' => false,

    'langs' => ['fr', 'en'],

    // Menu principal : clés de inc/routes.php. Libellés dans inc/i18n.php.
    'nav' => [
        'left' => ['accueil', 'presentation', 'services'],
        'right' => ['parcours', 'bibliotheque', 'questions', 'contact'],
    ],

    // Colonnes du pied de page : [clé du titre dans i18n, [[route, ancre], …]]
    'footer' => [
        ['footer.site', [['accueil'], ['presentation'], ['parcours'], ['questions'], ['contact']]],
        ['footer.services', [['gemmes'], ['accompagnement']]],
        ['footer.library', [['bibliotheque', 'articles', 'footer.articles'], ['bibliotheque', 'documentaires', 'nav.videos'], ['civisme']]],
    ],
    'legal' => ['mentions-legales', 'confidentialite'],

    // Formulaire de contact : pièces jointes acceptées.
    'attachments' => [
        'maxFiles' => 5,
        'maxTotalMb' => 10,
        'extensions' => ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'heic', 'stl', '3dm', 'obj', 'zip'],
    ],
];
