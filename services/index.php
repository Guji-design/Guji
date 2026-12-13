<?php
$page = [
    'key' => 'services',
    'lang' => 'fr',
    'title' => 'Services',
    'description' => 'Vous cherchez une pierre ou un atelier pour votre projet ? Deux activités, un seul interlocuteur sur place à Bangkok.',
];
require __DIR__ . '/../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Services</p>
  <h1 class="hero__title">Vous cherchez une pierre ou un atelier pour votre projet ?</h1>
  <p class="hero__lead">Je coordonne la recherche des pierres et le choix de l'atelier depuis Bangkok.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(19, 'is-eager') ?>
  <?= photo(26, 'is-eager') ?>
</div>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Des pierres selon votre demande</h2></div>
  <div class="section__body">
    <p>Je cherche et examine les pierres de couleur qui conviennent à votre projet.</p>
    <p><?= text_link('Voir la recherche de pierres →', url('gemmes')) ?></p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Un atelier adapté à votre pièce</h2></div>
  <div class="section__body">
    <p>Je choisis un atelier à Bangkok et suis le travail sur place.</p>
    <p><?= text_link('Voir l’accompagnement de projet →', url('accompagnement')) ?></p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Des conditions définies avec vous</h2></div>
  <div class="section__body"><p>Les délais et le prix sont fixés après examen de votre demande.</p></div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
