<?php
$page = [
    'key' => 'gemmes',
    'lang' => 'en',
    'title' => 'Gemstones',
    'class' => 'gemmes',
    'description' => 'Coloured stones, chosen to match your request. I examine the stones myself and have them checked independently when useful.',
];
require __DIR__ . '/../../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Gemstones</p>
  <h1 class="hero__title">Looking for a particular stone but unable to be in Bangkok?</h1>
  <p class="hero__lead">I examine the stones myself and have them checked independently when useful.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">Why an independent laboratory</h2></div>
  <div class="section__body">
    <p>My examination informs your choice. Where useful, I work with recognised laboratories in Bangkok to have the stone checked.</p>
    <div class="photo-grid"><?= photo(21, 'photo--banner') ?></div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">What I offer</h2></div>
  <div class="section__body">
    <p class="intro">I source the coloured stones you need, between Bangkok and Chanthaburi.</p>
    <div class="photo-grid photo-grid--2">
      <?= photo(22) ?>
      <?= photo(24) ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">How do we go from your enquiry to the report?</h2>
    <p class="section__sub">Four steps.</p>
  </div>
  <div class="section__body">
    <?= steps([
        ['title' => 'The request.', 'text' => 'You describe what you need.'],
        ['title' => 'The selection.', 'text' => 'I search, examine the stones and present those that fit, with my observations.'],
        ['title' => 'The approval.', 'text' => 'You choose and approve the gems.'],
        ['title' => 'The gemmological report.', 'text' => 'Where a report is useful, we choose an independent laboratory together to issue and sign it.'],
    ]) ?>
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

<section class="section">
  <div class="section__head"><h2 class="section__title">Working together remotely</h2></div>
  <div class="section__body"><p>Describe the stone you are looking for in the contact form. I share my observations on the shortlist. We decide which photographs or video calls would help you compare the stones, then agree payment and shipping terms in writing. If a laboratory report is agreed, you receive it before making any payment.</p></div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../../inc/footer.php'; ?>
