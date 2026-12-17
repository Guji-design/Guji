<?php /* Liste des articles (data/bibliotheque.<langue>.json). */ ?>
<ol class="articles">
<?php foreach (data('bibliotheque')['articles'] as $i => $article): $links = $article['links']; ?>
  <li class="article<?= isset($article['photo']) ? '' : ' article--text' ?>" id="article-<?= $i + 1 ?>">
<?php if (isset($article['photo'])): ?>
    <div class="article__cover"><?= photo($article['photo'], 'photo--cover') ?></div>
<?php endif; ?>
    <div class="article__body">
      <h3 class="article__title"><?= e($article['title']) ?></h3>
      <p class="article__source"><?= e($article['source']) ?></p>
      <p class="article__summary"><?= e($article['summary']) ?></p>
<?php $available = array_filter($links); ?>
<?php if ($available || config('showMockupNotes')): ?>
      <p class="article__links">
<?php foreach ($available as $kind => $href): ?>
        <?= text_link(t('library.' . $kind), $href) ?>
<?php endforeach; ?>
<?php if (count($available) < count($links)): ?>
        <span class="article__todo note-maquette"><?= e(t('library.todo')) ?></span>
<?php endif; ?>
      </p>
<?php endif; ?>
    </div>
  </li>
<?php endforeach; ?>
</ol>
