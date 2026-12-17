<?php
$page = [
    'key' => 'civisme',
    'lang' => 'en',
    'title' => 'Civic engagement',
    'description' => 'My past civic work in Madagascar.',
];
require __DIR__ . '/../../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow"><?= text_link(t('page.bibliotheque'), url('bibliotheque')) ?></p>
  <h1 class="hero__title">Civic engagement</h1>
  <p class="hero__lead"><?= e($page['description']) ?></p>
</header>
<?php require __DIR__ . '/../../../inc/partials/civisme.php'; ?>
<?php require __DIR__ . '/../../../inc/footer.php'; ?>
