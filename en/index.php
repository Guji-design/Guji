<?php
$page = [
    'key' => 'accueil',
    'lang' => 'en',
    'title' => 'Label Guji',
    'description' => 'Looking for a gemstone or workshop when you cannot be there in person? Label Guji can help from Bangkok and Chanthaburi.',
];
require __DIR__ . '/../inc/header.php';
?>
<header class="hero hero--home">
  <p class="eyebrow">Bangkok · Chanthaburi</p>
  <h1 class="hero__title">Looking for a stone or a workshop but cannot be there in person?</h1>
  <p class="hero__lead hero__lead--lg">I am here. I know where to find the right stone and the workshop to work with it.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening">
  <?= photo(1, 'is-eager') ?>
  <?= photo(2, 'is-eager') ?>
</div>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">A particular stone</h2></div>
  <div class="section__body">
    <p>Tell me what you are looking for. I search in Bangkok and Chanthaburi.</p>
    <p><?= text_link('Explore gemstone sourcing →', url('gemmes')) ?></p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">A workshop for your project</h2></div>
  <div class="section__body">
    <p>I know how to find the workshop or factory suited to your jewellery project.</p>
    <p><?= text_link('Explore project support →', url('accompagnement')) ?></p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Twenty years in the field</h2></div>
  <div class="section__body">
    <p>From Madagascar's mining areas to the cutting and trading centres of Bangkok and Chanthaburi.</p>
    <p><?= text_link('What is my knowledge of the field based on? →', url('parcours')) ?></p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
