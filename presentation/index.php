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
  <h1 class="hero__title">Pourquoi passer par un interlocuteur sur place&nbsp;?</h1>
  <p class="hero__lead hero__lead--lg">J'assure la coordination de vos projets. Je trouve les pierres, je choisis l'atelier et je suis la production.</p>
  <p class="hero__accent">Des mines de Madagascar aux ateliers de Bangkok. Un seul interlocuteur.</p>
  <p class="hero__text hero__text--lg">Le label et sa méthode.</p>
</header>

<section class="section section--aside">
  <div class="section__head"><h2 class="section__title">Ce qu'est Label Guji</h2></div>
  <div class="section__body">
    <p>Label Guji est mon activité de négociant en gemmes et de gemmologue, basée à Bangkok. Il recherche des pierres de couleur, fait établir un rapport d'expertise lorsque c'est utile et conduit leur transformation en bijoux dans des ateliers dignes de confiance.</p>
  </div>
  <div class="section__aside"><?= photo(51) ?></div>
</section>

<section class="section section--aside">
  <div class="section__head">
    <h2 class="section__title">Le métier</h2>
    <p class="section__sub">Négociant et gemmologue.</p>
  </div>
  <div class="section__body">
    <p>Négociant, je trouve et je propose des pierres. Gemmologue (FGA, Gem-A Londres ; AIGS Bangkok), je les examine moi-même et m'assure de leur nature et de leur valeur, avec un laboratoire si besoin.</p>
  </div>
  <div class="section__aside"><?= photo(8, 'photo--short') ?></div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">La méthode</h2>
    <p class="section__sub">En cinq étapes.</p>
  </div>
  <div class="section__body">
    <?= steps([
        'Vous exposez votre demande.',
        "Je cherche, j'examine, je sélectionne.",
        'Vous validez les gemmes.',
        "Lorsque c'est utile, je m'appuie sur un laboratoire reconnu de Bangkok.",
        "Si la pièce doit être réalisée, un atelier partenaire la fabrique et je suis la production jusqu'à l'expédition.",
    ]) ?>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Deux atouts</h2>
    <p class="section__sub">Dans cet ordre.</p>
  </div>
  <div class="section__body">
    <div class="cards cards--2">
      <article class="card">
        <p class="card__num">01</p>
        <h3 class="card__title">Le premier</h3>
        <p class="card__text">Depuis 2006, mon métier me conduit des régions minières aux ateliers de taille et de joaillerie. J’ai passé quinze ans de ma vie professionnelle à Madagascar. Je suis installé à Bangkok depuis 2024.</p>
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

<section class="section">
  <div class="section__head"><h2 class="section__title">La confiance se prouve</h2></div>
  <div class="section__body">
    <p class="quote">Il n'y a pas de confiance, il n'y a que des preuves de confiance.</p>
    <p>Je suis sur place. Je sais où trouver la pierre et l’atelier. Et je vous rends compte de chaque étape, par écrit.</p>
  </div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
