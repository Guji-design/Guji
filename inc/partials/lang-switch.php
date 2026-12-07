<?php
/* Sélecteur FR | EN : la langue courante est affichée, l'autre renvoie vers la même page traduite. */
$switchTarget = !empty($page['key']) ? url($page['key'], other_lang()) : url('accueil', other_lang());
?>
<p class="lang-switch">
<?php foreach (config('langs') as $i => $l): ?>
<?php if ($i): ?>
  <span class="lang-switch__sep" aria-hidden="true">|</span>
<?php endif; ?>
<?php if ($l === lang()): ?>
  <span class="lang-switch__current" lang="<?= $l ?>" aria-current="true"><?= strtoupper($l) ?></span>
<?php else: ?>
  <a class="lang-switch__other" href="<?= e($switchTarget) ?>" lang="<?= $l ?>" hreflang="<?= $l ?>" title="<?= e(t('lang.other')) ?>"><?= strtoupper($l) ?></a>
<?php endif; ?>
<?php endforeach; ?>
</p>
