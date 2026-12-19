<div class="library-menu">
<?php foreach ($libraryLinks as [$href, $label, $note]): ?>
  <a class="library-menu__item" href="<?= e($href) ?>"<?= $path === $href ? ' aria-current="page"' : '' ?>>
    <span class="library-menu__label"><?= e(t($label)) ?> <span aria-hidden="true">→</span></span>
    <span class="library-menu__note"><?= e(t($note)) ?></span>
  </a>
<?php endforeach; ?>
</div>
