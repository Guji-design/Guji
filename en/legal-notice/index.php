<?php
$page = [
    'key' => 'mentions-legales',
    'lang' => 'en',
    'title' => 'Legal notice',
    'class' => 'legal',
    'description' => 'Legal notice for the guji.fr website.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Legal notice</p>
  <h1 class="hero__title">Legal notice.</h1>
  <p class="hero__lead">The legal notice for this website is being prepared.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">Contact</h2></div>
  <div class="section__body"><p>If you have a question about guji.fr, please <a href="<?= e(url('contact')) ?>"><u>contact Guji</u></a>.</p></div>
</section>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
