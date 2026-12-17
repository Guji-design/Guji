<?php
/*
 * Une entrée par page : clé => adresse dans chaque langue.
 * « nav » : rubrique du menu mise en évidence (par défaut, la clé elle-même).
 * Ajouter une page = créer ses fichiers index.php (FR et EN) et la déclarer ici.
 */
return [
    'accueil' => ['fr' => '/', 'en' => '/en/'],
    'presentation' => ['fr' => '/presentation/', 'en' => '/en/about/'],
    'services' => ['fr' => '/services/', 'en' => '/en/services/'],
    'gemmes' => ['fr' => '/services/gemmes/', 'en' => '/en/services/gemstones/', 'nav' => 'services'],
    'accompagnement' => ['fr' => '/services/accompagnement-de-projet/', 'en' => '/en/services/project-support/', 'nav' => 'services'],
    'parcours' => ['fr' => '/parcours/', 'en' => '/en/background/'],
    'bibliotheque' => ['fr' => '/bibliotheque/', 'en' => '/en/library/'],
    'civisme' => ['fr' => '/bibliotheque/civisme/', 'en' => '/en/library/civic-engagement/', 'nav' => 'bibliotheque'],
    'questions' => ['fr' => '/questions/', 'en' => '/en/questions/'],
    'contact' => ['fr' => '/contact/', 'en' => '/en/contact/'],
    'mentions-legales' => ['fr' => '/mentions-legales/', 'en' => '/en/legal-notice/', 'nav' => ''],
    'confidentialite' => ['fr' => '/confidentialite/', 'en' => '/en/privacy/', 'nav' => ''],
];
