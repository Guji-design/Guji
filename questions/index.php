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
  <h1 class="hero__title">Huit questions, des réponses courtes.</h1>
</header>

<?php include __DIR__ . '/../inc/partials/questions.php'; ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
