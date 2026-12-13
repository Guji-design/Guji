<?php
$page = [
    'key' => 'parcours',
    'lang' => 'en',
    'title' => 'Background',
    'description' => 'What is my knowledge of the field based on? Gemmology training, work in Madagascar and a presence in Bangkok and Chanthaburi.',
];
require __DIR__ . '/../../inc/header.php';
$parcours = data('parcours');
?>
<header class="hero">
  <p class="eyebrow">Background</p>
  <h1 class="hero__title">What is my knowledge of the field based on?</h1>
  <p class="hero__lead">Gemmology training and years of work, from Madagascar to Thailand.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(11, 'is-eager') ?>
  <?= photo(26, 'is-eager') ?>
</div>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Documented training</h2></div>
  <div class="section__body">
    <p>FGA diploma from Gem-A, awarded in London in 2006 (no. 713.349). Training in treatments and synthetics at AIGS in Bangkok that same year.</p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Years in the field</h2></div>
  <div class="section__body">
    <?php include __DIR__ . '/../../inc/partials/parcours-jalons.php'; ?>
    <?php if (config('cvUrl')): ?><p class="timeline__cv"><?= btn_outline('Download the CV (PDF)', config('cvUrl'), 'down') ?></p><?php endif; ?>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Published articles</h2></div>
  <div class="section__body">
    <p>My articles are gathered in the Library.</p>
    <p><?= text_link('Read the articles →', url('bibliotheque', null, 'articles')) ?></p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
