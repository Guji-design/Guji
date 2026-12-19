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
    <p>I examine each stone myself. I consult a recognised independent laboratory in Bangkok when the stone’s value, its presumed origin, possible treatments or your specific requirements warrant it.</p>
    <div class="photo-grid"><?= photo(21, 'photo--banner') ?></div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">What I offer</h2></div>
  <div class="section__body">
    <p class="intro">From Bangkok, I source coloured gemstones that meet your requirements.</p>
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
  <div class="section__body"><p>I arrange shipping for your stone. We agree the terms in writing, taking into account its value and the destination country.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Working together remotely</h2></div>
  <div class="section__body"><p>Tell me which stone you are looking for, your requirements and your budget. I share my shortlist and my observations with you. We can arrange a video call or I can send photographs to help you compare the stones.</p>
    <p>We agree the price, how and when you will pay, and the shipping terms in writing. If a laboratory report is agreed, you receive it before making any payment.</p></div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../../inc/footer.php'; ?>
