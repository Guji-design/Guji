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
    <p>J’examine personnellement chaque pierre. Lorsque sa valeur, son origine présumée, ses traitements éventuels ou votre demande le justifient, je fais appel à un laboratoire indépendant reconnu à Bangkok.</p>
    <div class="photo-grid"><?= photo(21, 'photo--banner') ?></div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Ce que je propose</h2></div>
  <div class="section__body">
    <p class="intro">Depuis Bangkok, je recherche les pierres de couleur qui répondent à vos critères.</p>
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
  <div class="section__body"><p>J’organise l’expédition de la pierre. Nous convenons par écrit des modalités selon sa valeur et le pays de livraison.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Travailler ensemble à distance</h2></div>
  <div class="section__body"><p>Indiquez-moi la pierre recherchée, vos critères et votre budget. Je vous présente ma sélection et mes observations. Pour comparer les pierres, nous pouvons convenir d’un échange en direct ou d’un envoi de photos.</p>
    <p>Nous fixons par écrit le prix, le mode et la date de paiement ainsi que les conditions d’expédition. Si un rapport de laboratoire est prévu, vous le recevez avant tout paiement.</p></div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
