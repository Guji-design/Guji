<?php
$page = [
    'key' => 'accompagnement',
    'lang' => 'fr',
    'title' => 'Accompagnement de projet',
    'class' => 'accompagnement',
    'description' => "Votre création prend forme : choix de l'atelier, production, contrôle et expédition de vos bijoux depuis Bangkok.",
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Accompagnement de projet</p>
  <h1 class="hero__title">Vous avez un projet de joaillerie et il vous manque l’atelier pour le réaliser&nbsp;?</h1>
  <p class="hero__lead">J’ai des contacts. Je peux vous aider.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">Le cadre de l'engagement</h2></div>
  <div class="section__body">
    <p>Vous pouvez me confier vos fichiers de conception assistée par ordinateur (CAO) ou me demander d’organiser la conception à Bangkok. Je choisis l’atelier, suis la fabrication, contrôle chaque pièce et organise l’expédition.</p>
    <p>Nous convenons par écrit des conditions de confidentialité avant tout envoi de votre conception à l’atelier.</p>
    <div class="photo-grid photo-grid--2 photo-grid--terrain">
      <?= photo(26) ?>
      <?= photo(27) ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Les onze étapes du projet</h2></div>
  <div class="section__body">
    <?= steps([
        'Vous décrivez la pièce, les matières envisagées et la quantité souhaitée.',
        'Nous précisons ce que vous fournissez, du croquis aux pierres.',
        'Nous convenons par écrit des conditions de confidentialité.',
        'Vous fournissez la CAO ou nous organisons sa réalisation à Bangkok.',
        'J’examine les contraintes de fabrication à partir du dessin.',
        'Je sélectionne un atelier adapté à la pièce.',
        'Nous validons les pierres et précisons les contrôles gemmologiques utiles.',
        'Nous fixons par écrit les délais, le prix et les étapes de validation.',
        'Je lance la fabrication et vous rends compte de son avancement.',
        'Je contrôle la pièce terminée en la comparant au dessin validé.',
        'J’organise l’expédition selon les modalités convenues avec vous.',
    ]) ?>
    <h3>Le développement de la pièce</h3>
    <p>Avant de lancer une série, nous décidons si une pièce témoin est nécessaire. Elle permet de vérifier les proportions, le sertissage et les finitions. Nous consignons les caractéristiques retenues dans une fiche technique et précisons les rapports à joindre au dossier.</p>
    <div class="photo-grid">
      <?= photo(52, 'photo--banner') ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Ma présence dans l’atelier</h2></div>
  <div class="section__body">
    <p>Cela tient en un constat : ma présence sur place.</p>
    <p>Des problèmes, il y en a toujours. La question est de savoir qui les voit le premier. Moi, parce que je suis dans l'atelier.</p>
    <p>Nous fixons par écrit les étapes auxquelles vous souhaitez suivre le travail à distance, par vidéo ou en direct depuis l’atelier.</p>
  </div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Délais, prix, responsabilité</h2></div>
  <div class="section__body"><p>Pas de prix affiché : chaque pièce est différente. En revanche, tout engagement est écrit avant le début.</p></div>
</section>

<?= cta() ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
