<?php
/*
 * Vidéos de la Bibliothèque. $videoSection : 'youtube' (vignette de la chaîne) ou 'documentaires'.
 * Une vignette sans adresse (« url » vide) s'affiche sans lien.
 */
$library = data('bibliotheque');
$linked = function (string $url, string $inner): string {
    return $url
        ? '<a class="video-link" href="' . e($url) . '" target="_blank" rel="noopener">' . $inner . '</a>'
        : $inner;
};
?>
<?php if ($videoSection === 'youtube'): ?>
<?= $linked($library['youtube']['url'], photo($library['youtube']['photo'], 'photo--youtube')) ?>
<?php else: ?>
<ul class="videos">
<?php foreach (array_filter($library['videos'], fn ($video) => $video['url']) as $video): ?>
  <li class="video">
    <?= $linked($video['url'], photo($video['photo'], 'photo--video') . '<p class="video__title">' . e($video['title']) . '</p>') ?>
  </li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
