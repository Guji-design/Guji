<?php
$page = [
    'key' => 'accueil',
    'lang' => 'fr',
    'title' => 'Label Guji',
    'description' => 'Pierres de couleur et bijoux, depuis Bangkok. Examinés par un gemmologue, expertisés par un laboratoire indépendant.',
];
require __DIR__ . '/inc/header.php';
?>
<header class="hero hero--home">
  <p class="eyebrow">Label Guji</p>
  <h1 class="hero__title">Une information fiable. Un engagement écrit.</h1>
  <p class="hero__lead hero__lead--lg">Pierres de couleur et bijoux, depuis Bangkok. Examinés par un gemmologue, expertisés par un laboratoire indépendant.</p>
  <div class="hero__actions"><?= btn('Prendre contact', url('contact')) ?></div>
</header>

<div class="motto">
  <div class="motto__row">
    <p class="motto__quote"><?= e(t('motto')) ?></p>
    <p class="motto__dates"><span>26.6.2006 →</span><span>26.6.2026 →</span></p>
  </div>
  <p class="motto__note">Les symboles guident les Hommes.</p>
</div>

<div class="photo-grid photo-grid--2 photo-grid--opening">
  <?= photo(1, 'is-eager') ?>
  <?= photo(2, 'is-eager') ?>
</div>

<section class="section">
  <div class="section__head"><h2 class="section__title">Qui, quoi, où</h2></div>
  <div class="section__body">
    <p class="lead">Je suis gemmologue et négociant. Basé à Bangkok, au cœur de la capitale mondiale du négoce de pierres de couleur.</p>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Mes engagements</h2>
    <p class="section__sub">Trois, par écrit.</p>
  </div>
  <div class="section__body">
    <?= steps([
        'Une réponse sous 48 heures.',
        'Le rapport du laboratoire avant tout paiement.',
        'La confidentialité de vos conceptions, par écrit.',
    ]) ?>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Deux axes</h2></div>
  <div class="section__body">
    <ul class="link-list">
      <li><a class="link-list__item" href="<?= url('gemmes') ?>"><span>Gemmes</span><span class="round-icon"><?= arrow() ?></span></a></li>
      <li><a class="link-list__item" href="<?= url('accompagnement') ?>"><span>Accompagnement de projet</span><span class="round-icon"><?= arrow() ?></span></a></li>
    </ul>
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

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Sur le terrain</h2>
    <p class="section__sub">Photos déjà publiées.</p>
  </div>
  <div class="section__body">
    <div class="photo-grid photo-grid--2 photo-grid--small">
      <?= photo(3) ?>
      <?= photo(4) ?>
      <?= photo(5) ?>
      <?= photo(6) ?>
    </div>
    <p class="mockup-note note-maquette">Quatre petites photos ; le portrait n’ouvre plus la page.</p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
