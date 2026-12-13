<?php
$page = [
    'key' => 'accompagnement',
    'lang' => 'fr',
    'title' => 'Ateliers',
    'class' => 'accompagnement',
    'description' => "Vous avez un projet de joaillerie et cherchez un atelier pour le réaliser ? Je vous accompagne depuis Bangkok.",
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Ateliers</p>
  <h1 class="hero__title">Vous avez un projet de joaillerie et il vous manque l'atelier pour le réaliser ?</h1>
  <p class="hero__lead">J'ai des contacts. Je peux vous aider.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(25, 'is-eager') ?>
  <?= photo(26, 'is-eager') ?>
</div>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Le choix de l'atelier</h2></div>
  <div class="section__body">
    <p>Vous pouvez me fournir vos conceptions assistées par ordinateur (CAO), ou confier la conception à un atelier à Bangkok. Je prends connaissance de la pièce et de ses contraintes avant de choisir l'atelier adapté.</p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Un suivi sur place</h2></div>
  <div class="section__body">
    <p>Je lance la production et suis le travail dans l'atelier. Ma présence me permet de voir les difficultés et d'en discuter avec vous.</p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Un cadre écrit</h2></div>
  <div class="section__body">
    <p>Chaque pièce est différente. Le prix, les délais et les responsabilités sont définis par écrit avant le début du travail.</p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
