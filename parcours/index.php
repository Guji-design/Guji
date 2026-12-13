<?php
$page = [
    'key' => 'parcours',
    'lang' => 'fr',
    'title' => 'Parcours',
    'description' => 'Sur quoi repose ma connaissance du terrain ? Formation en gemmologie, travail à Madagascar et présence à Bangkok et Chanthaburi.',
];
require __DIR__ . '/../inc/header.php';
$parcours = data('parcours');
?>
<header class="hero">
  <p class="eyebrow">Parcours</p>
  <h1 class="hero__title">Sur quoi repose ma connaissance du terrain ?</h1>
  <p class="hero__lead">Sur une formation en gemmologie et des années de travail, de Madagascar à la Thaïlande.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(11, 'is-eager') ?>
  <?= photo(26, 'is-eager') ?>
</div>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Une formation vérifiable</h2></div>
  <div class="section__body">
    <p>Diplôme FGA de Gem-A, obtenu à Londres en 2006 (n° 713.349). Formation aux traitements et aux synthèses à l'AIGS, à Bangkok, la même année.</p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Des années sur le terrain</h2></div>
  <div class="section__body">
    <?php include __DIR__ . '/../inc/partials/parcours-jalons.php'; ?>
    <?php if (config('cvUrl')): ?><p class="timeline__cv"><?= btn_outline('Télécharger le CV (PDF)', config('cvUrl'), 'down') ?></p><?php endif; ?>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Des articles publiés</h2></div>
  <div class="section__body">
    <p>Mes articles sont réunis dans la Bibliothèque.</p>
    <p><?= text_link('Lire les articles →', url('bibliotheque', null, 'articles')) ?></p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
