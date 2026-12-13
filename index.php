<?php
$page = [
    'key' => 'accueil',
    'lang' => 'fr',
    'title' => 'Label Guji',
    'description' => 'Vous cherchez une pierre ou un atelier sans pouvoir être sur place ? Label Guji vous accompagne depuis Bangkok et Chanthaburi.',
];
require __DIR__ . '/inc/header.php';
?>
<header class="hero hero--home">
  <p class="eyebrow">Bangkok · Chanthaburi</p>
  <h1 class="hero__title">Vous cherchez une pierre ou un atelier, et vous ne pouvez pas être sur place ?</h1>
  <p class="hero__lead hero__lead--lg">J'y suis. Je sais où trouver la bonne pierre et l'atelier qui saura la travailler.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening">
  <?= photo(1, 'is-eager') ?>
  <?= photo(2, 'is-eager') ?>
</div>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Une pierre précise</h2></div>
  <div class="section__body">
    <p>Vous me décrivez ce que vous cherchez. Je cherche à Bangkok et à Chanthaburi.</p>
    <p><?= text_link('Voir la recherche de pierres →', url('gemmes')) ?></p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Un atelier pour votre projet</h2></div>
  <div class="section__body">
    <p>Je sais où trouver l'atelier ou l'usine qui convient à votre projet de joaillerie.</p>
    <p><?= text_link('Voir l’accompagnement de projet →', url('accompagnement')) ?></p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Vingt ans de terrain</h2></div>
  <div class="section__body">
    <p>Des zones minières de Madagascar aux centres de taille et de négoce de Bangkok et de Chanthaburi.</p>
    <p><?= text_link('Sur quoi repose ma connaissance du terrain ? →', url('parcours')) ?></p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
