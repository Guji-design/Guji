<?php
$page = [
    'key' => 'gemmes',
    'lang' => 'en',
    'title' => 'Gemstones',
    'class' => 'gemmes',
    'description' => 'Looking for a particular stone when you cannot be in Bangkok or Chanthaburi? I search for and examine stones for you on site.',
];
require __DIR__ . '/../../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Gemstones</p>
  <h1 class="hero__title">Looking for a particular stone but cannot be in Bangkok or Chanthaburi?</h1>
  <p class="hero__lead">I am here. I have worked in the field for over twenty years. I know where to find the right stone.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(22, 'is-eager') ?>
  <?= photo(24, 'is-eager') ?>
</div>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Twenty years in the field</h2></div>
  <div class="section__body">
    <p>From Madagascar's mining areas to the cutting and trading centres of Bangkok and Chanthaburi.</p>
    <p><?= text_link('Explore my background →', url('parcours')) ?></p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">A search shaped by your request</h2></div>
  <div class="section__body">
    <p>You describe what you need. I search for and examine stones, then present those that fit with my observations. You choose and approve the gems.</p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">An independent report</h2></div>
  <div class="section__body">
    <p>My examination informs your choice. An independent laboratory issues and signs the gemmological report. We choose it together according to the stone and your request.</p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../../inc/footer.php'; ?>
