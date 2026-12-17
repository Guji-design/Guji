<?php
$page = [
    'key' => 'parcours',
    'lang' => 'fr',
    'title' => 'Parcours',
    'description' => 'Madagascar (Tana et Ilakaka), puis la Thaïlande (Bangkok et Chanthaburi) : le parcours de Label Guji en huit jalons.',
];
require __DIR__ . '/../inc/header.php';
$parcours = data('parcours');
?>
<header class="hero hero--loose">
  <p class="eyebrow">Parcours</p>
  <h1 class="hero__title hero__title--wide">Sur quoi repose ma connaissance du terrain&nbsp;?</h1>
  <p class="hero__lead">Madagascar (Tana et Ilakaka), puis la Thaïlande (Bangkok et Chanthaburi).</p>
</header>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Huit jalons</h2>
    <p class="section__sub">Du plus ancien au plus récent.</p>
  </div>
  <div class="section__body">
    <?php include __DIR__ . '/../inc/partials/parcours-jalons.php'; ?>
    <?php if (config('cvUrl')): ?>
    <p class="timeline__cv"><?= btn_outline('Télécharger le CV (PDF)', config('cvUrl'), 'down') ?></p>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Sur le terrain</h2>
  </div>
  <div class="section__body">
    <div class="photo-grid photo-grid--2 photo-grid--terrain">
      <?php foreach ($parcours['terrains'] as $n): ?><?= photo($n) ?><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Mes articles</h2></div>
  <div class="section__body">
    <p>Ils sont réunis dans la Bibliothèque.</p>
    <p class="more-link"><?= text_link('Aller à la Bibliothèque →', url('bibliotheque')) ?></p>
  </div>
</section>
<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
