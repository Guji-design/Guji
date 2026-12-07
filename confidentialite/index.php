<?php
$page = [
    'key' => 'confidentialite',
    'lang' => 'fr',
    'title' => 'Confidentialité',
    'class' => 'legal',
    'description' => 'Politique de confidentialité du site guji.fr.',
];
require __DIR__ . '/../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Confidentialité</p>
  <h1 class="hero__title">Politique de confidentialité.</h1>
  <p class="hero__lead">Page en cours de rédaction, à faire valider par un juriste.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">Données du formulaire</h2></div>
  <div class="section__body"><p>À compléter : données collectées par le formulaire de contact, finalité, durée de conservation, droits d'accès et de suppression (RGPD pour les visiteurs européens ; loi thaïlandaise PDPA). Les messages sont transmis par courriel et ne sont pas conservés sur le serveur du site.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Cookies</h2></div>
  <div class="section__body"><p>Le site ne dépose aucun cookie de mesure d'audience. Un bandeau de consentement sera ajouté si des mesures d'audience le sont.</p></div>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
