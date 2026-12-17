<?php
$page = [
    'key' => 'questions',
    'lang' => 'en',
    'title' => 'Questions',
    'description' => 'Your questions, answered briefly: orders, lead times, laboratories, shipping, payment and confidentiality.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Questions</p>
  <h1 class="hero__title">Your questions, answered briefly.</h1>
</header>

<?php include __DIR__ . '/../../inc/partials/questions.php'; ?>
<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
