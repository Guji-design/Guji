<?php
$page = [
    'key' => 'accueil',
    'lang' => 'fr',
    'title' => 'Label Guji',
    'description' => 'Pierres de couleur et bijoux, depuis Bangkok. Examinés par un gemmologue, expertisés si nécessaire par un laboratoire indépendant.',
];
require __DIR__ . '/inc/header.php';
?>
<header class="journey">
  <?= photo(3, 'is-eager') ?>
  <div class="journey-copy">
    <h1>Des mines de Madagascar<br> aux ateliers de Bangkok.</h1>
    <p>Pierres de couleur et joaillerie sur mesure</p>
    <a href="<?= url('parcours') ?>">Découvrir mon parcours →</a>
  </div>
</header>
<section class="choices">
  <div><?= photo(1) ?><h2>Gemmes</h2><?= text_link('Rechercher une pierre →', url('gemmes')) ?></div>
  <div><?= photo(10) ?><h2>Joaillerie</h2><?= text_link('Confier un projet →', url('accompagnement')) ?></div>
</section>
<section class="profile">
  <?= photo(51) ?>
  <div><h2>Guillaume Soubiraa</h2>
  <p>Vingt ans de terrain, des mines de Madagascar aux ateliers de Bangkok.</p>
  <p>Gemmologue FGA et négociant, je sélectionne vos pierres à Bangkok et à Chanthaburi. Pour un bijou sur mesure, je choisis l’atelier et suis la fabrication jusqu’au contrôle final.</p>
  <?= text_link('Ma méthode →', url('presentation')) ?></div>
</section>
<section class="section">
  <div class="section__head">
    <h2 class="section__title">Sur le terrain</h2>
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
    <h2 class="section__title">Mes engagements</h2>
  </div>
  <div class="section__body">
    <?= steps([
        'Une réponse sous 48 heures.',
        'Lorsqu’un rapport de laboratoire est prévu, vous le recevez avant tout paiement.',
        'La confidentialité de vos conceptions, par écrit.',
    ]) ?>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Dernières publications</h2></div>
  <div class="section__body">
    <ul class="pub-list">
<?php foreach (array_slice(data('bibliotheque')['articles'], 0, 3) as $i => $article): ?>
      <li class="pub-list__item">
        <a class="pub-list__title" href="<?= url('bibliotheque', null, 'article-' . ($i + 1)) ?>"><?= e($article['title']) ?></a>
        <p class="pub-list__meta"><?= e($article['shortSource']) ?></p>
      </li>
<?php endforeach; ?>
    </ul>
    <p class="more-link"><?= text_link('Toute la Bibliothèque →', url('bibliotheque')) ?></p>
  </div>
</section>

<div class="motto">
  <div class="motto__row">
    <p class="motto__quote"><?= e(t('motto')) ?></p>
  </div>
  <p class="motto__note">Les symboles guident les Hommes.</p>
</div>

<?= cta() ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
