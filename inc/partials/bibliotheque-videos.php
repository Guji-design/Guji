<?php
$library = data('bibliotheque');
$videos = [$library['youtube'], ...$library['videos']];
?>
<ul class="videos">
<?php foreach ($videos as $video): ?>
  <li class="video"<?= $video['photo'] === $library['youtube']['photo'] ? ' id="youtube"' : '' ?>>
    <?php if ($video['url']): ?>
    <a class="video-link" href="<?= e($video['url']) ?>" target="_blank" rel="noopener">
    <?php endif; ?>
      <?= photo($video['photo'], 'video__cover') ?>
      <span class="video__title"><?= e($video['title']) ?></span>
    <?php if ($video['url']): ?>
    </a>
    <?php endif; ?>
  </li>
<?php endforeach; ?>
</ul>
