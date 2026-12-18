<?php
$page = [
    'key' => 'gemmes',
    'lang' => 'fr',
    'title' => 'Gemmes',
    'class' => 'gemmes',
    'description' => 'Des pierres de couleur, choisies selon votre demande. Je les examine moi-même et les fais vérifier par un laboratoire indépendant lorsque c’est utile.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Gemmes</p>
  <h1 class="hero__title">Vous cherchez une pierre précise et vous ne pouvez pas être à Bangkok&nbsp;?</h1>
  <p class="hero__lead">Je les examine moi-même et les fais vérifier par un laboratoire indépendant lorsque c’est utile.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">Pourquoi un laboratoire tiers</h2></div>
  <div class="section__body">
    <p>Mon examen éclaire votre choix. Lorsque c’est utile, je m’appuie sur les laboratoires reconnus de Bangkok pour faire vérifier la pierre.</p>
    <div class="photo-grid"><?= photo(21, 'photo--banner') ?></div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Ce que je propose</h2></div>
  <div class="section__body">
    <p class="intro">Je recherche les pierres de couleur dont vous avez besoin, entre Bangkok et Chanthaburi.</p>
    <div class="photo-grid photo-grid--2">
      <?= photo(22) ?>
      <?= photo(24) ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">De votre demande au rapport, comment procédons-nous&nbsp;?</h2>
    <p class="section__sub">Quatre étapes.</p>
  </div>
  <div class="section__body">
    <?= steps([
        ['title' => 'La demande.', 'text' => 'Vous décrivez vos besoins.'],
        ['title' => 'La sélection.', 'text' => "Je cherche, j'examine les pierres et je vous présente celles qui conviennent, avec mes observations."],
        ['title' => 'La validation.', 'text' => 'Vous choisissez et validez les gemmes.'],
        ['title' => "Le rapport d'expertise gemmologique.", 'text' => 'Lorsqu’un rapport est utile, nous choisissons ensemble un laboratoire indépendant qui l’établit et le signe.'],
    ]) ?>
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

<section class="section">
  <div class="section__head"><h2 class="section__title">Travailler ensemble à distance</h2></div>
  <div class="section__body"><p>Décrivez la pierre recherchée dans le formulaire de contact. Je vous transmets mes observations sur la sélection. Nous convenons des photos ou des échanges vidéo utiles pour comparer les pierres, puis des modalités de paiement et d’expédition par écrit. Si un rapport est prévu, vous le recevez avant tout paiement.</p></div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
