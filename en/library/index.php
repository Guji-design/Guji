<?php
$page = [
    'key' => 'bibliotheque',
    'lang' => 'en',
    'title' => 'Library',
    'description' => 'My publications and the films I have taken part in: articles, YouTube channel and documentaries.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Library</p>
  <h1 class="hero__title">Where can you see my publications and the films I have taken part in?</h1>
  <p class="hero__lead">They are gathered here: articles, a YouTube channel and documentaries.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(30, 'is-eager') ?>
  <?= photo(36, 'is-eager') ?>
</div>

<section class="section section--answer" id="articles">
  <div class="section__head">
    <h2 class="section__title">Articles</h2>
    <p class="section__sub">Most recent first.</p>
  </div>
  <div class="section__body">
    <?php include __DIR__ . '/../../inc/partials/bibliotheque-articles.php'; ?>
  </div>
</section>

<section class="section section--answer" id="youtube">
  <div class="section__head"><h2 class="section__title">The YouTube channel</h2></div>
  <div class="section__body">
    <?php $videoSection = 'youtube'; include __DIR__ . '/../../inc/partials/bibliotheque-videos.php'; ?>
  </div>
</section>

<section class="section section--answer" id="documentaires">
  <div class="section__head"><h2 class="section__title">Video documentaries</h2></div>
  <div class="section__body">
    <?php $videoSection = 'documentaires'; include __DIR__ . '/../../inc/partials/bibliotheque-videos.php'; ?>
  </div>
</section>
<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
