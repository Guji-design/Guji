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
  <p class="hero__lead">Comment Guji utilise les informations que vous lui confiez.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">Votre demande</h2></div>
  <div class="section__body"><p>Pour vous répondre, Guji a besoin de votre prénom, de votre nom, de votre courriel et de votre message. La nature de la demande, le pays de livraison, le budget et les pièces jointes sont facultatifs.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Envoi et conservation</h2></div>
  <div class="section__body"><p>Le formulaire transmet votre demande et vos fichiers à Guji par courriel. Le site ne conserve pas de copie de votre message dans une base de données. Les courriels et leurs pièces jointes restent dans la messagerie de Guji. Pour connaître la durée de conservation de vos échanges ou demander leur suppression, vous pouvez répondre directement à mon courriel.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Vos données</h2></div>
  <div class="section__body"><p>Pour demander une copie, une rectification ou une suppression de vos données, ou pour retirer votre consentement, répondez à un courriel de Guji ou utilisez le <a href="<?= e(url('contact')) ?>">formulaire de contact</a>.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Cookies</h2></div>
  <div class="section__body"><p>Le site ne dépose pas de cookie de mesure d’audience.</p></div>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
