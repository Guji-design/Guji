<?php
$page = [
    'key' => 'contact',
    'lang' => 'en',
    'title' => 'Contact',
    'description' => 'Tell me what you need: a stone, a workshop or a jewellery project. Write to Label Guji from the contact page.',
];
require __DIR__ . '/../../inc/contact-form.php';
$form = contact_form_handle();
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero hero--loose">
  <p class="eyebrow">Contact</p>
  <h1 class="hero__title">What do you need?</h1>
  <p class="hero__lead hero__lead--narrow">The stone, the piece, its use. If you can, specify the species, colour, size, preferred timeframe and delivery country.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(1, 'is-eager') ?>
  <?= photo(26, 'is-eager') ?>
</div>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Your message</h2>
    <p class="section__sub">A single form.</p>
  </div>
  <div class="section__body">
    <?php contact_form_render($form); ?>
  </div>
</section>

<?php require __DIR__ . '/../../inc/footer.php'; ?>
