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
  <h1 class="hero__title">Vous avez un projet de joaillerie et il vous manque l’atelier pour le réaliser&nbsp;?</h1>
  <p class="hero__lead">J’ai des contacts. Je peux vous aider.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">Le cadre de l'engagement</h2></div>
  <div class="section__body">
    <p>La conception peut être sous-traitée à Bangkok ou vous pouvez me fournir vos conceptions assistées par ordinateur (CAO). Je choisis l'atelier, je lance la production, je contrôle la ou les pièces, je l'expédie.</p>
    <p>Nous convenons par écrit des conditions de confidentialité avant tout envoi de votre conception à l’atelier.</p>
    <div class="photo-grid photo-grid--2 photo-grid--terrain">
      <?= photo(26) ?>
      <?= photo(27) ?>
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
        'Nous convenons des vérifications gemmologiques et, lorsque c’est utile, des rapports de laboratoire.',
        'J’organise l’expédition selon les modalités convenues avec vous.',
    ]) ?>
    <div class="photo-grid">
      <?= photo(52, 'photo--banner') ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Comment suis-je la production à l’atelier&nbsp;?</h2></div>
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
