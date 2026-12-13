<?php
$page = [
    'key' => 'services',
    'lang' => 'en',
    'title' => 'Services',
    'description' => 'Looking for a stone or a workshop for your project? Two services and one point of contact on site in Bangkok.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Services</p>
  <h1 class="hero__title">Looking for a stone or a workshop for your project?</h1>
  <p class="hero__lead">I coordinate the search for stones and the choice of workshop from Bangkok.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(19, 'is-eager') ?>
  <?= photo(26, 'is-eager') ?>
</div>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Stones for your request</h2></div>
  <div class="section__body">
    <p>I search for and examine coloured stones that suit your project.</p>
    <p><?= text_link('Explore gemstone sourcing →', url('gemmes')) ?></p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">A workshop for your piece</h2></div>
  <div class="section__body">
    <p>I choose a workshop in Bangkok and follow the work on site.</p>
    <p><?= text_link('Explore project support →', url('accompagnement')) ?></p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Terms agreed with you</h2></div>
  <div class="section__body"><p>Timescales and price are set after reviewing your request.</p></div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
