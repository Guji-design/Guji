<?php
$page = [
    'key' => 'civisme',
    'lang' => 'fr',
    'title' => 'Civisme',
    'description' => 'Mes actions civiques passées à Madagascar.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow"><?= text_link(t('page.bibliotheque'), url('bibliotheque')) ?></p>
  <h1 class="hero__title">Civisme</h1>
  <p class="hero__lead"><?= e($page['description']) ?></p>
</header>
<?php require __DIR__ . '/../../inc/partials/civisme.php'; ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
