<?php
$page = [
    'key' => 'accompagnement',
    'lang' => 'en',
    'title' => 'Workshops',
    'class' => 'accompagnement',
    'description' => 'Have a jewellery project and need a workshop to make it? I can support you from Bangkok.',
];
require __DIR__ . '/../../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Workshops</p>
  <h1 class="hero__title">Have a jewellery project but need a workshop to make it?</h1>
  <p class="hero__lead">I have contacts. I can help.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(25, 'is-eager') ?>
  <?= photo(26, 'is-eager') ?>
</div>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Choosing a workshop</h2></div>
  <div class="section__body">
    <p>You can provide your computer-aided designs (CAD), or have a workshop in Bangkok develop the design. I review the piece and its constraints before choosing a suitable workshop.</p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Follow-up on site</h2></div>
  <div class="section__body">
    <p>I start production and follow the work in the workshop. Being there allows me to spot difficulties and discuss them with you.</p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Written terms</h2></div>
  <div class="section__body">
    <p>Every piece is different. Price, timescales and responsibilities are set out in writing before work begins.</p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../../inc/footer.php'; ?>
