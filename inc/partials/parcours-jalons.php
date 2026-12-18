<?php
/* Parcours : huit jalons puis « Parcours complet » repliable (data/parcours.<langue>.json). */
$parcours = data('parcours');
$leadIn = static function (array $item): string {
    $lead = e($item['lead']);
    if (!empty($item['url'])) {
        $lead = '<a href="' . e($item['url']) . '">' . $lead . '</a>';
    }
    return ($lead ? '<span class="lead-in">' . $lead . '</span> ' : '') . e($item['text']);
};
?>
<ol class="milestones">
<?php foreach ($parcours['jalons'] as $j): ?>
  <li class="milestones__item">
    <p class="milestones__date"><?= e($j['date']) ?></p>
    <p class="milestones__text"><?= $leadIn($j) ?></p>
  </li>
<?php endforeach; ?>
</ol>

<details class="timeline" data-timeline>
  <summary class="btn-outline timeline__toggle">
    <span><?= e(t('parcours.full', count($parcours['etapes']))) ?></span>
    <span class="timeline__icon"><?= arrow('plus') ?></span>
  </summary>
  <ol class="timeline__list">
<?php foreach ($parcours['etapes'] as $step): ?>
    <li class="timeline__item">
      <p class="timeline__date"><?= e($step['date']) ?></p>
      <p class="timeline__text"><?= $leadIn($step) ?></p>
    </li>
<?php endforeach; ?>
  </ol>
</details>
