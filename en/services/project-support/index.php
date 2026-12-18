<?php
$page = [
    'key' => 'accompagnement',
    'lang' => 'en',
    'title' => 'Project support',
    'class' => 'accompagnement',
    'description' => 'Your creation takes shape: choice of workshop, production, inspection and shipping of your jewellery from Bangkok.',
];
require __DIR__ . '/../../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Project support</p>
  <h1 class="hero__title">Have a jewellery project but need a workshop to make it?</h1>
  <p class="hero__lead">I know workshops and can help you find the right one.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">The terms of engagement</h2></div>
  <div class="section__body">
    <p>Design can be subcontracted in Bangkok, or you can provide your own computer-aided designs (CAD). I choose the workshop, launch production, inspect the piece or pieces, and ship them.</p>
    <p>We agree the confidentiality terms in writing before I share your design with the workshop.</p>
    <div class="photo-grid photo-grid--2 photo-grid--terrain">
      <?= photo(26) ?>
      <?= photo(27) ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">The steps</h2></div>
  <div class="section__body">
    <?= steps([
        'Review of the CAD and the manufacturing constraints.',
        'Choice of a workshop suited to the piece.',
        'Production, with quality control at every stage.',
        'We agree on gemmological checks and, where useful, laboratory reports.',
        'I arrange shipping according to the terms we agree.',
    ]) ?>
    <div class="photo-grid">
      <?= photo(52, 'photo--banner') ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">How do I follow production in the workshop?</h2></div>
  <div class="section__body">
    <p>It comes down to one thing: I am on site.</p>
    <p>There are always problems. The question is who sees them first. I do, because I am in the workshop.</p>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Lead times, prices, responsibility</h2></div>
  <div class="section__body"><p>No published prices: every piece is different. Every commitment, however, is put in writing before work begins.</p></div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../../inc/footer.php'; ?>
