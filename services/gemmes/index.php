<?php
$page = [
    'key' => 'gemmes',
    'lang' => 'fr',
    'title' => 'Gemmes',
    'class' => 'gemmes',
    'description' => 'Des pierres de couleur, choisies selon votre demande. Examinées par mes soins, expertisées par un laboratoire tiers.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Gemmes</p>
  <h1 class="hero__title">Des pierres de couleur, choisies selon votre demande.</h1>
  <p class="hero__lead">Examinées par mes soins, expertisées par un laboratoire tiers.</p>
</header>

<div class="banner">
  <?= photo(21, 'photo--banner') ?>
</div>

<section class="section">
  <div class="section__head"><h2 class="section__title">Pourquoi un laboratoire tiers</h2></div>
  <div class="section__body">
    <p>Mon examen éclaire votre choix. Le rapport d'un tiers atteste. Les deux se complètent.</p>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Ce que je propose</h2></div>
  <div class="section__body">
    <p class="intro">Je recherche les pierres de couleur dont vous avez besoin, entre Bangkok et Chanthaburi.</p>
    <div class="photo-grid photo-grid--3">
      <?= photo(22) ?>
      <?= photo(23) ?>
      <?= photo(24) ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Comment procédons-nous ?</h2>
    <p class="section__sub">Quatre étapes.</p>
  </div>
  <div class="section__body">
    <?= steps([
        ['title' => 'La demande.', 'text' => 'Vous décrivez vos besoins.'],
        ['title' => 'La sélection.', 'text' => "Je cherche, j'examine les pierres et je vous présente celles qui conviennent, avec mes observations."],
        ['title' => 'La validation.', 'text' => 'Vous choisissez et validez les gemmes.'],
        ['title' => "Le rapport d'expertise gemmologique.", 'text' => 'Il est établi et signé par un laboratoire tiers : Lotus Gemology, GIA, AIGS ou GIT, choisi avec vous selon la pierre et votre demande.'],
    ]) ?>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Laboratoires</h2>
    <p class="section__sub">Quatre noms, sans classement.</p>
  </div>
  <div class="section__body">
    <p class="intro">Un laboratoire indépendant, reconnu, qui signe le rapport sous son propre nom. Il est choisi avec vous selon la pierre, l'usage et le budget.</p>
    <ul class="labs">
      <li class="labs__item"><h3 class="labs__name">Lotus Gemology</h3><p class="labs__desc">Bangkok. Laboratoire de gemmologie : pierres de couleur, origine et traitements.</p></li>
      <li class="labs__item"><h3 class="labs__name">GIA</h3><p class="labs__desc">Laboratoire de Bangkok : pierres de couleur et diamants, détermination d'origine.</p></li>
      <li class="labs__item"><h3 class="labs__name">AIGS</h3><p class="labs__desc">Bangkok. Institut de gemmologie.</p></li>
      <li class="labs__item"><h3 class="labs__name">GIT</h3><p class="labs__desc">Gem and Jewelry Institute of Thailand, Bangkok. Organisme public thaïlandais d'essai des gemmes et des bijoux.</p></li>
    </ul>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Délais et prix</h2></div>
  <div class="section__body"><p>Ils dépendent de la pierre, de la demande et, si besoin, de sa retaille. Je vous les indique après examen.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Expédition</h2></div>
  <div class="section__body"><p>J'organise l'expédition.</p></div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
