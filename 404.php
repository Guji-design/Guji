<?php
http_response_code(404);
$english = str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/en/');
$page = [
    'key' => null,
    'lang' => $english ? 'en' : 'fr',
    'title' => $english ? 'Page not found' : 'Page introuvable',
    'description' => $english ? 'This page does not exist.' : "Cette page n'existe pas.",
];
require __DIR__ . '/inc/header.php';
?>
<header class="hero">
  <p class="eyebrow"><?= $english ? 'Error 404' : 'Erreur 404' ?></p>
  <h1 class="hero__title"><?= e($page['description']) ?></h1>
  <p class="hero__lead"><?= $english ? 'The link may be out of date or mistyped.' : 'Le lien est peut-être ancien ou mal saisi.' ?></p>
  <div class="hero__actions"><?= btn($english ? 'Back to the home page' : "Retour à l'accueil", url('accueil')) ?></div>
</header>
<?php require __DIR__ . '/inc/footer.php'; ?>
