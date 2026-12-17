<?php
$page = [
    'key' => 'questions',
    'lang' => 'fr',
    'title' => 'Questions',
    'description' => 'Vos questions, des réponses courtes : commande, délais, laboratoires, expédition, paiement et confidentialité.',
];
require __DIR__ . '/../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Questions</p>
  <h1 class="hero__title">Vos questions, des réponses courtes.</h1>
</header>

<?php include __DIR__ . '/../inc/partials/questions.php'; ?>
<?= cta() ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
