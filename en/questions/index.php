<?php
$page = [
    'key' => 'questions',
    'lang' => 'en',
    'title' => 'Questions',
    'description' => 'Eight questions, short answers: orders, lead times, laboratories, shipping, payment and confidentiality.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Questions</p>
  <h1 class="hero__title">Have a question about stones, workshops or how the work proceeds?</h1>
  <p class="hero__lead">The answers are grouped by subject. You can also tell me what you need.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(22, 'is-eager') ?>
  <?= photo(26, 'is-eager') ?>
</div>

<?php include __DIR__ . '/../../inc/partials/questions.php'; ?>
<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
