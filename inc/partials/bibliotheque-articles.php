<?php /* Liste des articles (data/bibliotheque.<langue>.json). */ ?>
<ol class="articles">
<?php foreach (data('bibliotheque')['articles'] as $i => $article): $links = $article['links']; ?>
  <li class="article" id="article-<?= $i + 1 ?>">
    <div class="article__cover"><?= photo($article['photo'], 'photo--cover') ?></div>
    <div class="article__body">
      <h3 class="article__title"><?= e($article['title']) ?></h3>
      <p class="article__source"><?= e($article['source']) ?></p>
      <p class="article__summary"><?= e($article['summary']) ?></p>
      <p class="article__links">
        <a class="text-link" href="<?= e($links['origin'] ?: '#') ?>"><?= e(t('library.origin')) ?></a>
        <span class="article__sep" aria-hidden="true">·</span>
        <a class="text-link" href="<?= e($links['publisher'] ?: '#') ?>"><?= e(t('library.publisher')) ?></a>
        <span class="article__sep" aria-hidden="true">·</span>
        <a class="text-link" href="<?= e($links['pdf'] ?: '#') ?>"><?= e(t('library.pdf')) ?></a>
<?php if (!$links['origin'] || !$links['publisher'] || !$links['pdf']): ?>
        <span class="article__todo note-maquette"><?= e(t('library.todo')) ?></span>
<?php endif; ?>
      </p>
    </div>
  </li>
<?php endforeach; ?>
</ol>
