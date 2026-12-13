<?php
$page = [
    'key' => 'contact',
    'lang' => 'fr',
    'title' => 'Contact',
    'description' => "Décrivez-moi votre besoin : la pierre, l'atelier ou le projet. Écrivez à Label Guji depuis la page Contact.",
];
require __DIR__ . '/../inc/contact-form.php';
$form = contact_form_handle();
require __DIR__ . '/../inc/header.php';
?>
<header class="hero hero--loose">
  <p class="eyebrow">Contact</p>
  <h1 class="hero__title">Quel est votre besoin ?</h1>
  <p class="hero__lead hero__lead--narrow">La pierre, la pièce, l'usage. Si vous le pouvez, précisez l'espèce, la couleur, la taille, le délai souhaité et le pays de livraison.</p>
</header>

<div class="photo-grid photo-grid--2 photo-grid--opening photo-grid--service">
  <?= photo(1, 'is-eager') ?>
  <?= photo(26, 'is-eager') ?>
</div>

<section class="section">
  <div class="section__head">
    <h2 class="section__title">Votre message</h2>
    <p class="section__sub">Un seul formulaire.</p>
  </div>
  <div class="section__body">
    <?php contact_form_render($form); ?>
  </div>
</section>

<?php require __DIR__ . '/../inc/footer.php'; ?>
