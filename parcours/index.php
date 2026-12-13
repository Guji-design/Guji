<?php
$page = [
    'key' => 'parcours',
    'lang' => 'fr',
    'title' => 'Parcours',
    'description' => 'Madagascar (Tana et Ilakaka), puis la Thaïlande (Bangkok et Chanthaburi) : le parcours de Label Guji en huit jalons.',
];
require __DIR__ . '/../inc/header.php';
$parcours = data('parcours');
?>
<header class="hero hero--loose">
  <p class="eyebrow">Parcours</p>
  <h1 class="hero__title hero__title--wide">Madagascar (Tana et Ilakaka), puis la Thaïlande (Bangkok et Chanthaburi).</h1>
</header>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Huit jalons</h2>
    <p class="section__sub">Du plus ancien au plus récent.</p>
  </div>
  <div class="section__body">
    <?php include __DIR__ . '/../inc/partials/parcours-jalons.php'; ?>
    <p class="timeline__cv"><?= btn_outline('Télécharger le CV (PDF)', config('cvUrl') ?: '#', 'down') ?></p>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Sur le terrain</h2>
    <p class="section__sub">Quatre terrains.</p>
  </div>
  <div class="section__body">
    <div class="photo-grid photo-grid--2 photo-grid--terrain">
      <?php foreach ($parcours['terrains'] as $n): ?><?= photo($n) ?><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Mes références</h2>
    <p class="section__sub">Quatre personnalités.</p>
  </div>
  <div class="section__body">
    <p class="intro">Cette vie d'exploration m'aura permis de croiser le chemin de ces 4 personnalités du monde des gemmes.</p>
    <?php include __DIR__ . '/../inc/partials/parcours-references.php'; ?>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Mes articles</h2></div>
  <div class="section__body">
    <p>Ils sont réunis dans la Bibliothèque.</p>
    <p class="more-link"><?= text_link('Aller à la Bibliothèque →', url('bibliotheque')) ?></p>
  </div>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
