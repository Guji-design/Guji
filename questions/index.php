<?php
$page = [
    'key' => 'questions',
    'lang' => 'fr',
    'title' => 'Questions',
    'description' => 'Huit questions, des réponses courtes : commande, délais, laboratoires, expédition, paiement et confidentialité.',
];
require __DIR__ . '/../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Questions</p>
  <h1 class="hero__title">Vous avez une question sur les pierres, les ateliers ou le déroulement ?</h1>
  <p class="hero__lead">Les réponses sont regroupées par sujet. Vous pouvez aussi me décrire votre besoin.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(22, 'is-eager') ?>
  <?= photo(26, 'is-eager') ?>
</div>

<?php include __DIR__ . '/../inc/partials/questions.php'; ?>
<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
