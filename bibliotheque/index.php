<?php
$page = [
    'key' => 'bibliotheque',
    'lang' => 'fr',
    'title' => 'Bibliothèque',
    'description' => "Mes publications et les films auxquels j'ai participé : articles, chaîne YouTube et documentaires.",
];
require __DIR__ . '/../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Bibliothèque</p>
  <h1 class="hero__title">Où voir mes publications et les films auxquels j'ai participé ?</h1>
  <p class="hero__lead">Ils sont réunis ici : articles, chaîne YouTube et documentaires.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(30, 'is-eager') ?>
  <?= photo(36, 'is-eager') ?>
</div>

<section class="section section--answer" id="articles">
  <div class="section__head">
    <h2 class="section__title">Articles</h2>
    <p class="section__sub">Du plus récent au plus ancien.</p>
  </div>
  <div class="section__body">
    <?php include __DIR__ . '/../inc/partials/bibliotheque-articles.php'; ?>
  </div>
</section>

<section class="section section--answer" id="youtube">
  <div class="section__head"><h2 class="section__title">La chaîne YouTube</h2></div>
  <div class="section__body">
    <?php $videoSection = 'youtube'; include __DIR__ . '/../inc/partials/bibliotheque-videos.php'; ?>
  </div>
</section>

<section class="section section--answer" id="documentaires">
  <div class="section__head"><h2 class="section__title">Documentaires vidéos</h2></div>
  <div class="section__body">
    <?php $videoSection = 'documentaires'; include __DIR__ . '/../inc/partials/bibliotheque-videos.php'; ?>
  </div>
</section>
<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
