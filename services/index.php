<?php
$page = [
    'key' => 'services',
    'lang' => 'fr',
    'title' => 'Services',
    'description' => 'Deux activités, un seul interlocuteur : gemmes et accompagnement de projet, depuis Bangkok.',
];
require __DIR__ . '/../inc/header.php';
?>
<header class="hero hero--loose">
  <p class="eyebrow">Services</p>
  <h1 class="hero__title">Une pierre, un atelier : par où commencer&nbsp;?</h1>
  <p class="hero__lead">Je coordonne la recherche des pierres, le choix de l'atelier et le travail des créateurs de bijoux.</p>
</header>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Deux entrées</h2>
    <p class="section__sub">Une ligne chacune.</p>
  </div>
  <div class="section__body">
    <div class="cards cards--2 cards--services">
      <article class="card card--service">
        <?= photo(19) ?>
        <p class="card__num">01</p>
        <h3 class="card__title card__title--lg">Gemmes</h3>
        <p class="card__text">Des pierres de couleur, sélectionnées selon vos attentes, retaillées si nécessaire, expertisées par un laboratoire tiers lorsque c’est utile.</p>
        <?= btn('Voir les gemmes', url('gemmes'), 'btn--block') ?>
      </article>
      <article class="card card--service">
        <?= photo(20) ?>
        <p class="card__num">02</p>
        <h3 class="card__title card__title--lg">Accompagnement de projet</h3>
        <p class="card__text">Une idée devient un projet : je réunis la pierre, le créateur et l'atelier qui lui conviennent, puis je veille à sa réalisation.</p>
        <?= btn("Voir l'accompagnement", url('accompagnement'), 'btn--block') ?>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Délais et prix</h2></div>
  <div class="section__body"><p>Fixés après examen de votre demande.</p></div>
</section>
<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
