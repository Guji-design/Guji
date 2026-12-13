<?php
$page = [
    'key' => 'accueil',
    'lang' => 'en',
    'title' => 'Label Guji',
    'description' => 'Coloured stones and jewellery, from Bangkok. Examined by a gemmologist, assessed by an independent laboratory.',
];
require __DIR__ . '/../inc/header.php';
?>
<header class="hero hero--home">
  <p class="eyebrow">Label Guji</p>
  <h1 class="hero__title">Reliable information. A written commitment.</h1>
  <p class="hero__lead hero__lead--lg">Coloured stones and jewellery, from Bangkok. Examined by a gemmologist, assessed by an independent laboratory.</p>
  <div class="hero__actions"><?= btn('Get in touch', url('contact')) ?></div>
</header>

<div class="motto">
  <div class="motto__row">
    <p class="motto__quote"><?= e(t('motto')) ?></p>
    <p class="motto__dates"><span>26.6.2006 →</span><span>26.6.2026 →</span></p>
  </div>
  <p class="motto__note">Symbols guide humankind.</p>
</div>

<div class="photo-grid photo-grid--2 photo-grid--opening">
  <?= photo(1, 'is-eager') ?>
  <?= photo(2, 'is-eager') ?>
</div>

<section class="section">
  <div class="section__head"><h2 class="section__title">Who, what, where</h2></div>
  <div class="section__body">
    <p class="lead">I am a gemmologist and gem dealer. Based in Bangkok, at the heart of the world capital of the coloured-stone trade.</p>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">My commitments</h2>
    <p class="section__sub">Three, in writing.</p>
  </div>
  <div class="section__body">
    <?= steps([
        'A reply within 48 hours.',
        'The laboratory report before any payment.',
        'Confidentiality for your designs, in writing.',
    ]) ?>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Two areas</h2></div>
  <div class="section__body">
    <ul class="link-list">
      <li><a class="link-list__item" href="<?= url('gemmes') ?>"><span>Gemstones</span><span class="round-icon"><?= arrow() ?></span></a></li>
      <li><a class="link-list__item" href="<?= url('accompagnement') ?>"><span>Project support</span><span class="round-icon"><?= arrow() ?></span></a></li>
    </ul>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Latest publications</h2></div>
  <div class="section__body">
    <ul class="pub-list">
<?php foreach (array_slice(data('bibliotheque')['articles'], 0, 3) as $i => $article): ?>
      <li class="pub-list__item">
        <a class="pub-list__title" href="<?= url('bibliotheque', null, 'article-' . ($i + 1)) ?>"><?= e($article['title']) ?></a>
        <p class="pub-list__meta"><?= e($article['shortSource']) ?></p>
      </li>
<?php endforeach; ?>
    </ul>
    <p class="more-link"><?= text_link('The whole Library →', url('bibliotheque')) ?></p>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">In the field</h2>
    <p class="section__sub">Photos already published.</p>
  </div>
  <div class="section__body">
    <div class="photo-grid photo-grid--2 photo-grid--small">
      <?= photo(3) ?>
      <?= photo(4) ?>
      <?= photo(5) ?>
      <?= photo(6) ?>
    </div>
    <p class="mockup-note note-maquette">Four small photos; the portrait no longer opens the page.</p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
