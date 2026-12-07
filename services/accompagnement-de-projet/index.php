<?php
$page = [
    'key' => 'accompagnement',
    'lang' => 'fr',
    'title' => 'Accompagnement de projet',
    'class' => 'accompagnement',
    'description' => "Votre création prend forme : choix de l'atelier, production, contrôle et expédition de vos bijoux depuis Bangkok.",
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Accompagnement de projet</p>
  <h1 class="hero__title">Votre création prend forme.</h1>
  <p class="hero__lead">Chaque étape est sous contrôle.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">Le cadre de l'engagement</h2></div>
  <div class="section__body">
    <p>La conception peut être sous-traitée à Bangkok ou vous pouvez me fournir vos conceptions assistées par ordinateur (CAO). Je choisis l'atelier, je lance la production, je contrôle la ou les pièces, je l'expédie.</p>
    <p>Votre conception reste la vôtre. Je choisis l'atelier après lecture de votre CAO. Aucune protection n'est sûre à 100 % ; je réduis le risque :.</p>
    <div class="photo-grid photo-grid--2 photo-grid--terrain">
      <?= photo(25) ?>
      <?= photo(26) ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Les étapes</h2></div>
  <div class="section__body">
    <?= steps([
        'Lecture de la CAO et des contraintes de fabrication.',
        "Choix de l'atelier adapté à la pièce.",
        'Production, avec contrôle qualité à chaque étape.',
        'Les gemmes : un rapport de laboratoire est remis pour chaque pièce de centre, un seul pour un lot calibré.',
        'Expédition assurée. La Thaïlande offre toutes les facilités nécessaires à son bon déroulement.',
    ]) ?>
    <div class="photo-grid photo-grid--3 photo-grid--portrait">
      <?= photo(27) ?>
      <?= photo(28) ?>
      <?= photo(29) ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Pourquoi me confier la production ?</h2></div>
  <div class="section__body">
    <p>Cela tient en un constat : ma présence sur place.</p>
    <p>Des problèmes, il y en a toujours. La question est de savoir qui les voit le premier. Moi, parce que je suis dans l'atelier.</p>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Délais, prix, responsabilité</h2></div>
  <div class="section__body"><p>Pas de prix affiché : chaque pièce est différente. En revanche, tout engagement est écrit avant le début.</p></div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
