<?php
$page = [
    'key' => 'contact',
    'lang' => 'fr',
    'title' => 'Contact',
    'description' => "Décrivez-moi votre demande : la pierre, la pièce, l'usage. Je réponds sous 48 heures, en français ou en anglais.",
];
require __DIR__ . '/../inc/contact-form.php';
$form = contact_form_handle();
require __DIR__ . '/../inc/header.php';
?>
<header class="hero hero--loose">
  <p class="eyebrow">Contact</p>
  <h1 class="hero__title">Décrivez-moi votre demande.</h1>
  <p class="hero__lead hero__lead--narrow">La pierre, la pièce, l'usage. Si vous le pouvez, précisez l'espèce, la couleur, la taille, le délai souhaité et le pays de livraison.</p>
  <p class="hero__text">Je réponds sous 48 heures, en français ou en anglais.</p>
</header>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Votre message</h2>
    <p class="section__sub">Un seul formulaire.</p>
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
    <p class="small-note">Bangkok est à UTC+7. Une ligne évite des attentes déplacées.</p>
  </div>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
