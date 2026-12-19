<?php
$page = [
    'key' => 'accueil',
    'lang' => 'en',
    'title' => 'Label Guji',
    'description' => 'Coloured stones and jewellery, from Bangkok. Examined by a gemmologist, assessed by an independent laboratory when useful.',
];
require __DIR__ . '/../inc/header.php';
?>
<header class="journey">
  <?= photo(3, 'is-eager') ?>
  <div class="journey-copy">
    <h1>From the mines of Madagascar<br> to the workshops of Bangkok.</h1>
    <p>Coloured gemstones and bespoke jewellery</p>
    <a href="<?= url('parcours') ?>">Explore my story →</a>
  </div>
</header>
<section class="choices">
  <div><?= photo(1) ?><h2>Gemstones</h2><?= text_link('Find a gemstone →', url('gemmes')) ?></div>
  <div><?= photo(10) ?><h2>Jewellery</h2><?= text_link('Discuss a project →', url('accompagnement')) ?></div>
</section>
<section class="profile">
  <?= photo(51) ?>
  <div><h2>Guillaume Soubiraa</h2>
  <p>Twenty years in the field, from the mines of Madagascar to the workshops of Bangkok.</p>
  <p>As an FGA gemmologist and gemstone dealer based in Bangkok, I select your stones and guide you through the creation of your bespoke jewellery.</p>
  <?= text_link('How I work →', url('presentation')) ?></div>
</section>
<section class="section">
  <div class="section__head">
    <h2 class="section__title">In the field</h2>
  </div>
  <div class="section__body">
    <div class="photo-grid photo-grid--2 photo-grid--small">
      <?= photo(8) ?>
      <?= photo(4) ?>
      <?= photo(5) ?>
      <?= photo(6) ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">My commitments</h2>
  </div>
  <div class="section__body">
    <?= steps([
        'A reply within 48 hours.',
        'When a laboratory report is agreed, you receive it before making any payment.',
        'Confidentiality for your designs, in writing.',
    ]) ?>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Latest publications</h2></div>
  <div class="section__body">
    <ul class="pub-list">
<?php foreach (array_slice(data('bibliotheque')['articles'], 0, 3) as $i => $article): ?>
      <li class="pub-list__item">
        <a class="pub-list__link" href="<?= url('bibliotheque', null, 'article-' . ($i + 1)) ?>">
          <?= photo($article['photo'], 'pub-list__cover') ?>
          <span>
            <span class="pub-list__title"><?= e($article['title']) ?></span>
            <span class="pub-list__meta"><?= e($article['shortSource']) ?></span>
          </span>
        </a>
      </li>
<?php endforeach; ?>
    </ul>
    <p class="more-link"><?= text_link('The whole Library →', url('bibliotheque')) ?></p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
