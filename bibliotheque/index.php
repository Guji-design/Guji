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
  <h1 class="hero__title">Mes publications et les films auxquels j'ai participé.</h1>
  <p class="hero__lead">Mes articles, ma chaîne, et les documentaires de mon parcours.</p>
  <p class="hero__actions"><?= btn_outline(t('page.civisme'), url('civisme'), 'right') ?></p>
</header>

<section class="section" id="articles">
  <div class="section__head">
    <h2 class="section__title">Articles</h2>
    <p class="section__sub">Du plus récent au plus ancien.</p>
  </div>
  <div class="section__body">
    <?php include __DIR__ . '/../inc/partials/bibliotheque-articles.php'; ?>
  </div>
</section>

<section class="section" id="youtube">
  <div class="section__head"><h2 class="section__title">La chaîne YouTube</h2></div>
  <div class="section__body">
    <?php $videoSection = 'youtube'; include __DIR__ . '/../inc/partials/bibliotheque-videos.php'; ?>
  </div>
</section>

<section class="section" id="documentaires">
  <div class="section__head"><h2 class="section__title">Documentaires vidéos</h2></div>
  <div class="section__body">
    <?php $videoSection = 'documentaires'; include __DIR__ . '/../inc/partials/bibliotheque-videos.php'; ?>
  </div>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
