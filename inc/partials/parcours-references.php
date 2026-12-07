<?php /* Cartes « Mes références » (data/parcours.<langue>.json). */ ?>
<div class="cards cards--2 cards--refs">
<?php foreach (data('parcours')['references'] as $ref): ?>
  <article class="card card--ref">
    <?= photo($ref['photo']) ?>
    <h3 class="card__name"><?= e($ref['name']) ?></h3>
  </article>
<?php endforeach; ?>
</div>
