<?php
$page = [
    'key' => 'mentions-legales',
    'lang' => 'fr',
    'title' => 'Mentions légales',
    'class' => 'legal',
    'description' => 'Mentions légales du site guji.fr.',
];
require __DIR__ . '/../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Mentions légales</p>
  <h1 class="hero__title">Mentions légales.</h1>
  <p class="hero__lead">Label Guji est l’activité de gemmologie et de négoce de pierres de couleur de Guillaume Soubiraa, à Bangkok, en Thaïlande.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">Hébergement</h2></div>
  <div class="section__body"><p>Le site guji.fr est hébergé par Hostinger.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title"><?= e(t('page.confidentialite')) ?></h2></div>
  <div class="section__body"><p><a href="<?= e(url('confidentialite')) ?>"><u><?= e(t('form.privacy')) ?></u></a></p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Contact</h2></div>
  <div class="section__body"><p>Pour toute question concernant le site guji.fr, vous pouvez <a href="<?= e(url('contact')) ?>"><u>écrire à Guji</u></a>.</p></div>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
