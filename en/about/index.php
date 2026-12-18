<?php
$page = [
    'key' => 'presentation',
    'lang' => 'en',
    'title' => 'About',
    'description' => 'I coordinate your projects: I find the stones, choose the workshop and oversee production. From the mines of Madagascar to the workshops of Bangkok.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero hero--loose">
  <p class="eyebrow">About</p>
  <h1 class="hero__title">Why work with someone on the ground?</h1>
  <p class="hero__lead hero__lead--lg">I coordinate your project. I find the stones, choose the workshop and oversee production.</p>
  <p class="hero__accent">From the mines of Madagascar to the workshops of Bangkok. A single point of contact.</p>
  <p class="hero__text hero__text--lg">The label and its method.</p>
</header>

<section class="section section--aside">
  <div class="section__head"><h2 class="section__title">What Label Guji is</h2></div>
  <div class="section__body">
    <p>Label Guji is my business as a gem dealer and gemmologist, based in Bangkok. It sources coloured stones, has them assessed by a laboratory when useful and oversees their transformation into jewellery in trustworthy workshops.</p>
  </div>
  <div class="section__aside"><?= photo(51) ?></div>
</section>

<section class="section section--aside">
  <div class="section__head">
    <h2 class="section__title">The profession</h2>
    <p class="section__sub">Dealer and gemmologist.</p>
  </div>
  <div class="section__body">
    <p>As a dealer, I find and offer stones. As a gemmologist (FGA, Gem-A London; AIGS Bangkok), I examine them myself and make sure of their nature and value, with a laboratory when needed.</p>
  </div>
  <div class="section__aside"><?= photo(8, 'photo--short') ?></div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">The method</h2>
    <p class="section__sub">In five steps.</p>
  </div>
  <div class="section__body">
    <?= steps([
        'You set out your request.',
        'I search, examine and select.',
        'You approve the gems.',
        'Where useful, I work with a recognised laboratory in Bangkok.',
        'If the piece is to be made, a partner workshop produces it and I follow production through to shipping.',
    ]) ?>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Two strengths</h2>
    <p class="section__sub">In this order.</p>
  </div>
  <div class="section__body">
    <div class="cards cards--2">
      <article class="card">
        <p class="card__num">01</p>
        <h3 class="card__title">The first</h3>
        <p class="card__text">Since 2006, my work has taken me from mining regions to gem cutting and jewellery workshops. I spent fifteen years of my working life in Madagascar. I have been based in Bangkok since 2024.</p>
        <div class="card__media"><?= photo(9) ?></div>
      </article>
      <article class="card">
        <p class="card__num">02</p>
        <h3 class="card__title">The second</h3>
        <p class="card__text">Knowing how to find the right workshop or factory for each project.</p>
        <div class="card__media"><?= photo(10) ?></div>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Trust is proven</h2></div>
  <div class="section__body">
    <p class="quote">There is no trust, only proofs of trust.</p>
    <p>I am on the ground. I know where to find the stone and the workshop, and I report back to you in writing at every step.</p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
