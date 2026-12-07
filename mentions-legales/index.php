<?php
$page = [
    'key' => 'mentions-legales',
    'lang' => 'fr',
    'title' => 'Mentions légales',
    'class' => 'legal',
    'description' => 'Mentions légales du site guji.fr.',
];
require __DIR__ . '/../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Mentions légales</p>
  <h1 class="hero__title">Mentions légales.</h1>
  <p class="hero__lead">Page en cours de rédaction : les mentions dépendent de la forme de la société, en cours de constitution.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">Éditeur du site</h2></div>
  <div class="section__body"><p>À compléter : nom, forme, siège, numéro d'immatriculation ; directeur de la publication ; coordonnées.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Hébergeur</h2></div>
  <div class="section__body"><p>À compléter : nom et adresse de l'hébergeur.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Crédits photos</h2></div>
  <div class="section__body"><p>À compléter : crédits des photos et accords d'image.</p></div>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
