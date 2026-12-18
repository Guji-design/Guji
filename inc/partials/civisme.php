<?php $archive = data('civisme'); ?>
<?php foreach ($archive['projects'] as $project): ?>
<section class="section civic-archive">
  <div class="section__head">
    <h2 class="section__title"><?= e(localized($project, 'title')) ?></h2>
    <p class="section__sub civic-archive__period"><?= e(localized($project, 'period')) ?></p>
  </div>
  <div class="section__body">
    <p><?= e(localized($project, 'summary')) ?></p>
    <?php if (!empty($project['documents'])): ?>
      <h3 class="article__title civic-archive__heading"><?= e(localized($project, 'documentTitle')) ?></h3>
      <ul class="civic-archive__documents">
        <?php foreach ($project['documents'] as $document): ?>
          <li>
            <a class="civic-archive__document" href="<?= e('/documents/civisme/' . $document['file']) ?>" download>
              <?= photo($document['cover'], 'civic-archive__cover') ?>
              <span class="civic-archive__title"><?= e(localized($document, 'title')) ?>
                <span class="civic-archive__pages"><?= (int) $document['pages'] ?> <?= $document['pages'] === 1 ? 'page' : 'pages' ?></span>
              </span>
              <span class="civic-archive__format"><?= e(localized(isset($document['pdfLabel']) ? $document : $archive, 'pdfLabel')) ?>
                <?php if (isset($document['size'])): ?> · <?= e(localized($document, 'size')) ?><?php endif; ?>
                <?= arrow('down') ?>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <?php if (!empty($project['photos'])): ?>
      <details class="civic-archive__gallery">
        <summary><?= e(localized($project, 'galleryTitle')) ?></summary>
        <div class="photo-grid photo-grid--3">
          <?php foreach ($project['photos'] as $number): ?>
            <?= photo($number) ?>
          <?php endforeach; ?>
        </div>
      </details>
    <?php endif; ?>
  </div>
</section>
<?php endforeach; ?>
