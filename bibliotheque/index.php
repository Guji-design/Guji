<?php
$page = [
    'key' => 'bibliotheque',
    'lang' => 'fr',
    'title' => 'Bibliothèque',
    'description' => 'Mes articles sur les gemmes et mes actions civiques à Madagascar.',
];
require __DIR__ . '/../inc/header.php';
$library = data('bibliotheque');
?>
<header class="hero">
  <p class="eyebrow">Bibliothèque</p>
  <h1 class="hero__title">Mes publications</h1>
  <p class="hero__lead">Mes articles sur les gemmes et mes actions civiques à Madagascar.</p>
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

<?php if ($library['youtube']['url']): ?>
<section class="section" id="youtube">
  <div class="section__head"><h2 class="section__title">La chaîne YouTube</h2></div>
  <div class="section__body">
    <?php $videoSection = 'youtube'; include __DIR__ . '/../inc/partials/bibliotheque-videos.php'; ?>
  </div>
</section>
<?php endif; ?>

<?php if (array_filter(array_column($library['videos'], 'url'))): ?>
<section class="section" id="documentaires">
  <div class="section__head"><h2 class="section__title">Documentaires vidéos</h2></div>
  <div class="section__body">
    <?php $videoSection = 'documentaires'; include __DIR__ . '/../inc/partials/bibliotheque-videos.php'; ?>
  </div>
</section>
<?php endif; ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
