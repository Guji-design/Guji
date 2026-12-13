<?php
$page = [
    'key' => 'gemmes',
    'lang' => 'fr',
    'title' => 'Pierres',
    'class' => 'gemmes',
    'description' => 'Vous cherchez une pierre précise sans pouvoir être à Bangkok ou à Chanthaburi ? Je recherche et examine les pierres pour vous sur place.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Pierres</p>
  <h1 class="hero__title">Vous cherchez une pierre précise et vous ne pouvez pas être à Bangkok ou à Chanthaburi ?</h1>
  <p class="hero__lead">J'y suis. Je connais le terrain depuis plus de vingt ans. Je sais où trouver la bonne pierre.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(22, 'is-eager') ?>
  <?= photo(24, 'is-eager') ?>
</div>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Vingt ans de terrain</h2></div>
  <div class="section__body">
    <p>Des zones minières de Madagascar aux centres de taille et de négoce de Bangkok et de Chanthaburi.</p>
    <p><?= text_link('Voir mon parcours →', url('parcours')) ?></p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Une recherche selon votre demande</h2></div>
  <div class="section__body">
    <p>Vous décrivez vos besoins. Je cherche, j'examine les pierres et je vous présente celles qui conviennent, avec mes observations. Vous choisissez et validez les gemmes.</p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Un rapport indépendant</h2></div>
  <div class="section__body">
    <p>Mon examen éclaire votre choix. Un laboratoire tiers établit et signe le rapport d'expertise gemmologique. Il est choisi avec vous selon la pierre et votre demande.</p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
