<?php
$page = [
    'key' => 'services',
    'lang' => 'en',
    'title' => 'Services',
    'description' => 'Two activities, one point of contact: gemstones and project support, from Bangkok.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero hero--loose">
  <p class="eyebrow">Services</p>
  <h1 class="hero__title">A gemstone, a workshop: where do you start?</h1>
  <p class="hero__lead">I coordinate the sourcing of stones, the choice of workshop and the work of jewellery designers.</p>
</header>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Two ways in</h2>
    <p class="section__sub">One line each.</p>
  </div>
  <div class="section__body">
    <div class="cards cards--2 cards--services">
      <article class="card card--service">
        <?= photo(19) ?>
        <p class="card__num">01</p>
        <h3 class="card__title card__title--lg">Gemstones</h3>
        <p class="card__text">Coloured stones, selected to match your expectations, recut if necessary, assessed by an independent laboratory where useful.</p>
        <?= btn('See gemstones', url('gemmes'), 'btn--block') ?>
      </article>
      <article class="card card--service">
        <?= photo(20) ?>
        <p class="card__num">02</p>
        <h3 class="card__title card__title--lg">Project support</h3>
        <p class="card__text">An idea becomes a project: I bring together the stone, the designer and the workshop that suit it, then see it through to completion.</p>
        <?= btn('See project support', url('accompagnement'), 'btn--block') ?>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Lead times and prices</h2></div>
  <div class="section__body"><p>Set after reviewing your request.</p></div>
</section>
<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
