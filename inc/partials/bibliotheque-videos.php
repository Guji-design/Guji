<?php
/* Vignettes agrandissables ; liens vers les vidéos affichés séparément si une adresse est fournie. */
$library = data('bibliotheque');
?>
<?php if ($videoSection === 'youtube'): ?>
<?= photo($library['youtube']['photo'], 'photo--youtube') ?>
<?php if ($library['youtube']['url']): ?>
<p class="more-link"><a class="text-link" href="<?= e($library['youtube']['url']) ?>" target="_blank" rel="noopener"><?= e(t('library.youtube.visit')) ?></a></p>
<?php endif; ?>
<?php else: ?>
<ul class="videos">
<?php foreach ($library['videos'] as $video): ?>
  <li class="video">
    <?= photo($video['photo'], 'photo--video') ?>
    <?php if ($video['url']): ?>
    <p class="video__title"><a class="text-link" href="<?= e($video['url']) ?>" target="_blank" rel="noopener"><?= e($video['title']) ?></a></p>
    <?php else: ?>
    <p class="video__title"><?= e($video['title']) ?></p>
    <?php endif; ?>
  </li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
