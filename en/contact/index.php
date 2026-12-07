<?php
$page = [
    'key' => 'contact',
    'lang' => 'en',
    'title' => 'Contact',
    'description' => 'Tell me about your request: the stone, the piece, its use. I reply within 48 hours, in French or English.',
];
require __DIR__ . '/../../inc/contact-form.php';
$form = contact_form_handle();
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero hero--loose">
  <p class="eyebrow">Contact</p>
  <h1 class="hero__title">Tell me about your request.</h1>
  <p class="hero__lead hero__lead--narrow">The stone, the piece, its use. If you can, specify the species, colour, size, preferred timeframe and delivery country.</p>
  <p class="hero__text">I reply within 48 hours, in French or English.</p>
</header>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Your message</h2>
    <p class="section__sub">A single form.</p>
  </div>
  <div class="section__body">
    <?php contact_form_render($form); ?>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Label Guji</h2>
    <p class="section__sub">Bangkok.</p>
  </div>
  <div class="section__body">
    <p class="contact-line">Label Guji · Bangkok ·<?php if (config('email')): ?> <a class="text-link" href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a><?php endif; ?></p>
    <p class="small-note">Bangkok is on UTC+7. Worth knowing, to avoid misplaced expectations.</p>
  </div>
</section>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
