<?php
$page = [
    'key' => 'presentation',
    'lang' => 'fr',
    'title' => 'Présentation',
    'description' => "J'assure la coordination de vos projets : je trouve les pierres, je choisis l'atelier, je suis la production. Des mines de Madagascar aux ateliers de Bangkok.",
];
require __DIR__ . '/../inc/header.php';
?>
<header class="hero hero--loose">
  <p class="eyebrow">Présentation</p>
  <h1 class="hero__title">Qui peut vous aider sur place, de la pierre à l'atelier ?</h1>
  <p class="hero__lead hero__lead--lg">Je trouve les pierres, je choisis l'atelier, je suis la production.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(7, 'is-eager') ?>
  <?= photo(8, 'is-eager') ?>
</div>

<section class="section section--answer">
  <div class="section__head"><h2 class="section__title">Ce qu'est Label Guji</h2></div>
  <div class="section__body">
    <p>Label Guji est mon activité de négociant en gemmes et de gemmologue, basée à Bangkok. Il recherche des pierres de couleur, fait établir leur rapport d'expertise et conduit leur transformation en bijoux dans des ateliers dignes de confiance.</p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head">
    <h2 class="section__title">Le métier</h2>
    <p class="section__sub">Négociant et gemmologue.</p>
  </div>
  <div class="section__body">
    <p>Négociant, je trouve et je propose des pierres. Gemmologue (FGA, Gem-A Londres ; AIGS Bangkok), je les examine moi-même et m'assure de leur nature et de leur valeur, avec un laboratoire si besoin.</p>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head">
    <h2 class="section__title">La méthode</h2>
    <p class="section__sub">En cinq étapes.</p>
  </div>
  <div class="section__body">
    <?= steps([
        'Vous exposez votre demande.',
        "Je cherche, j'examine, je sélectionne.",
        'Vous validez les gemmes.',
        "Un laboratoire tiers signe le rapport d'expertise gemmologique.",
        "Si la pièce doit être réalisée, un atelier partenaire la fabrique et je suis la production jusqu'à l'expédition.",
    ]) ?>
  </div>
</section>

<section class="section section--answer">
  <div class="section__head">
    <h2 class="section__title">Deux atouts</h2>
    <p class="section__sub">Dans cet ordre.</p>
  </div>
  <div class="section__body">
    <div class="cards cards--2">
      <article class="card">
        <p class="card__num">01</p>
        <h3 class="card__title">Le premier</h3>
        <p class="card__text">L'accès aux pierres : à Madagascar, où j'ai passé quinze ans de vie professionnelle ; à Bangkok, où je suis installé depuis 2024, et à Chanthaburi, où j'ai commencé en 2006.</p>
        <div class="card__media"><?= photo(9) ?></div>
      </article>
      <article class="card">
        <p class="card__num">02</p>
        <h3 class="card__title">Le second</h3>
        <p class="card__text">Savoir trouver l'atelier ou l'usine qui convient à chaque projet.</p>
        <div class="card__media"><?= photo(10) ?></div>
      </article>
    </div>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
