<?php
/*
 * En-tête commun : <head>, bandeau (sélecteur FR | EN, menu, logo) et ouverture du panneau central.
 * Inclus en tête de chaque page après la définition de $page ; refermé par inc/footer.php.
 */
require_once __DIR__ . '/bootstrap.php';

$title = ($page['key'] ?? '') === 'accueil' || empty($page['title'])
    ? config('name')
    : $page['title'] . ' · ' . config('name');
$path = !empty($page['key']) ? url($page['key']) : '/';
$bodyClass = $page['class'] ?? nav_key();
?>
<!doctype html>
<html lang="<?= lang() ?>"<?= config('showMockupNotes') ? ' class="maquette"' : '' ?>>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($page['description'] ?? '') ?>">
<?php if (!empty($page['key'])): ?>
  <link rel="canonical" href="<?= e(config('url') . $path) ?>">
<?php foreach (config('langs') as $l): ?>
  <link rel="alternate" hreflang="<?= $l ?>" href="<?= e(config('url') . url($page['key'], $l)) ?>">
<?php endforeach; ?>
  <link rel="alternate" hreflang="x-default" href="<?= e(config('url') . url($page['key'], 'fr')) ?>">
<?php else: ?>
  <meta name="robots" content="noindex">
<?php endif; ?>
  <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e(config('name')) ?>">
  <meta property="og:title" content="<?= e($page['title'] ?? config('name')) ?>">
  <meta property="og:description" content="<?= e($page['description'] ?? '') ?>">
  <meta property="og:url" content="<?= e(config('url') . $path) ?>">
  <meta property="og:locale" content="<?= e(t('locale')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;1,400&family=Montserrat:wght@400;500&display=swap">
  <link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(ROOT . '/assets/css/style.css') ?>">
  <script src="/assets/js/main.js?v=<?= filemtime(ROOT . '/assets/js/main.js') ?>" defer></script>
</head>
<body class="page-<?= e($bodyClass ?: 'autre') ?>">
  <a class="skip-link" href="#contenu"><?= e(t('skip')) ?></a>
  <header class="site-header">
    <div class="site-header__inner">
      <div class="site-header__side site-header__side--left">
        <?php include INC . '/partials/lang-switch.php'; ?>
        <nav class="nav nav--left" aria-label="<?= e(t('nav.left')) ?>">
<?php foreach (config('nav')['left'] as $key): ?>
          <a class="nav__link<?= nav_key() === $key ? ' is-active' : '' ?>" href="<?= e(url($key)) ?>"<?= nav_key() === $key ? ' aria-current="page"' : '' ?>><?= e(t("page.$key")) ?></a>
<?php endforeach; ?>
        </nav>
      </div>

      <a class="site-header__logo logo" href="<?= e(url('accueil')) ?>" aria-label="<?= e(t('home.label')) ?>">
        <?php include INC . '/partials/logo.svg'; ?>
      </a>

      <div class="site-header__side site-header__side--right">
        <nav class="nav nav--right" aria-label="<?= e(t('nav.right')) ?>">
<?php foreach (config('nav')['right'] as $key): ?>
<?php if ($key === 'bibliotheque'): ?>
          <div class="nav__group">
<?php endif; ?>
          <a class="nav__link<?= nav_key() === $key ? ' is-active' : '' ?>" href="<?= e(url($key)) ?>"<?= $path === url($key) ? ' aria-current="page"' : '' ?>><?= e(t("page.$key")) ?></a>
<?php if ($key === 'bibliotheque'): ?>
            <div class="nav__submenu">
              <a class="nav__link<?= $path === url('civisme') ? ' is-active' : '' ?>" href="<?= e(url('civisme')) ?>"<?= $path === url('civisme') ? ' aria-current="page"' : '' ?>><?= e(t('page.civisme')) ?></a>
            </div>
          </div>
<?php endif; ?>
<?php endforeach; ?>
        </nav>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-mobile">
          <span class="menu-toggle__bar"></span><span class="menu-toggle__bar"></span>
          <span class="visually-hidden"><?= e(t('menu')) ?></span>
        </button>
      </div>
    </div>

    <nav id="menu-mobile" class="menu-mobile" aria-label="<?= e(t('nav.mobile')) ?>" hidden>
<?php foreach (array_merge(config('nav')['left'], config('nav')['right']) as $key): ?>
      <a class="menu-mobile__link<?= nav_key() === $key ? ' is-active' : '' ?>" href="<?= e(url($key)) ?>"<?= $path === url($key) ? ' aria-current="page"' : '' ?>><?= e(t("page.$key")) ?></a>
<?php if ($key === 'bibliotheque'): ?>
      <a class="menu-mobile__link menu-mobile__link--child<?= $path === url('civisme') ? ' is-active' : '' ?>" href="<?= e(url('civisme')) ?>"<?= $path === url('civisme') ? ' aria-current="page"' : '' ?>><?= e(t('page.civisme')) ?></a>
<?php endif; ?>
<?php endforeach; ?>
    </nav>
  </header>

  <main id="contenu" class="main">
    <div class="panel">
