<?php
$page = [
    'key' => 'gemmes',
    'lang' => 'en',
    'title' => 'Gemstones',
    'class' => 'gemmes',
    'description' => 'Coloured stones, chosen to match your request. Examined by me, assessed by an independent laboratory.',
];
require __DIR__ . '/../../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Gemstones</p>
  <h1 class="hero__title">Coloured stones, chosen to match your request.</h1>
  <p class="hero__lead">Examined by me, assessed by an independent laboratory.</p>
</header>

<div class="banner">
  <?= photo(21, 'photo--banner') ?>
</div>

<section class="section">
  <div class="section__head"><h2 class="section__title">Why an independent laboratory</h2></div>
  <div class="section__body">
    <p>My examination informs your choice. An independent report attests. The two complement each other.</p>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">What I offer</h2></div>
  <div class="section__body">
    <p class="intro">I source the coloured stones you need, between Bangkok and Chanthaburi.</p>
    <div class="photo-grid photo-grid--3">
      <?= photo(22) ?>
      <?= photo(23) ?>
      <?= photo(24) ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">How do we proceed?</h2>
    <p class="section__sub">Four steps.</p>
  </div>
  <div class="section__body">
    <?= steps([
        ['title' => 'The request.', 'text' => 'You describe what you need.'],
        ['title' => 'The selection.', 'text' => 'I search, examine the stones and present those that fit, with my observations.'],
        ['title' => 'The approval.', 'text' => 'You choose and approve the gems.'],
        ['title' => 'The gemmological report.', 'text' => 'It is issued and signed by an independent laboratory: Lotus Gemology, GIA, AIGS or GIT, chosen with you according to the stone and your request.'],
    ]) ?>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Laboratories</h2>
    <p class="section__sub">Four names, in no particular order.</p>
  </div>
  <div class="section__body">
    <p class="intro">An independent, recognised laboratory that signs the report in its own name. It is chosen with you according to the stone, its use and the budget.</p>
    <ul class="labs">
      <li class="labs__item"><h3 class="labs__name">Lotus Gemology</h3><p class="labs__desc">Bangkok. Gemmological laboratory: coloured stones, origin and treatments.</p></li>
      <li class="labs__item"><h3 class="labs__name">GIA</h3><p class="labs__desc">Bangkok laboratory: coloured stones and diamonds, origin determination.</p></li>
      <li class="labs__item"><h3 class="labs__name">AIGS</h3><p class="labs__desc">Bangkok. Gemmological institute.</p></li>
      <li class="labs__item"><h3 class="labs__name">GIT</h3><p class="labs__desc">Gem and Jewelry Institute of Thailand, Bangkok. Thai public body for gem and jewellery testing.</p></li>
    </ul>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Lead times and prices</h2></div>
  <div class="section__body"><p>They depend on the stone, the request and, if needed, recutting. I give them after examination.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Shipping</h2></div>
  <div class="section__body"><p>I arrange shipping.</p></div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../../inc/footer.php'; ?>
