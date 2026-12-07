<?php
/*
 * Identifiants d'envoi du formulaire de contact. NE PAS VERSIONNER LE FICHIER RÉEL.
 *
 * Copier ce fichier, au choix (le premier trouvé est utilisé) :
 *   1. un dossier AU-DESSUS de la racine du site : ../guji-config.php (recommandé sur l'hébergement) ;
 *   2. inc/config.local.php (ignoré par Git et bloqué par .htaccess).
 *
 * secure : 'ssl' (port 465), 'tls' (STARTTLS, port 587) ou '' (aucun chiffrement, tests locaux).
 */
return [
    'contact_to' => 'contact@guji.fr',
    'smtp' => [
        'host' => 'smtp.exemple.fr',
        'port' => 465,
        'secure' => 'ssl',
        'user' => 'contact@guji.fr',
        'pass' => 'mot-de-passe',
        'from' => 'contact@guji.fr',
        'from_name' => 'Site guji.fr',
    ],
];
