<?php
$page = [
    'key' => 'parcours',
    'lang' => 'en',
    'title' => 'Background',
    'description' => 'Madagascar (Tana and Ilakaka), then Thailand (Bangkok and Chanthaburi): the background of Label Guji in eight milestones.',
];
require __DIR__ . '/../../inc/header.php';
$parcours = data('parcours');
?>
<header class="hero hero--loose">
  <p class="eyebrow">Background</p>
  <h1 class="hero__title hero__title--wide">Madagascar (Tana and Ilakaka), then Thailand (Bangkok and Chanthaburi).</h1>
</header>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Eight milestones</h2>
    <p class="section__sub">From earliest to latest.</p>
  </div>
  <div class="section__body">
    <?php include __DIR__ . '/../../inc/partials/parcours-jalons.php'; ?>
    <p class="timeline__cv"><?= btn_outline('Download the CV (PDF)', config('cvUrl') ?: '#', 'down') ?></p>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">In the field</h2>
    <p class="section__sub">Four places.</p>
  </div>
  <div class="section__body">
    <div class="photo-grid photo-grid--2 photo-grid--terrain">
      <?php foreach ($parcours['terrains'] as $n): ?><?= photo($n) ?><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">My references</h2>
    <p class="section__sub">Four figures.</p>
  </div>
  <div class="section__body">
    <p class="intro">This life of exploration led me to cross paths with these four figures of the gem world.</p>
    <?php include __DIR__ . '/../../inc/partials/parcours-references.php'; ?>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">My articles</h2></div>
  <div class="section__body">
    <p>They are gathered in the Library.</p>
    <p class="more-link"><?= text_link('Go to the Library →', url('bibliotheque')) ?></p>
  </div>
</section>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
