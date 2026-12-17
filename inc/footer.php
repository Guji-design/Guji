<?php
/*
 * Pied de page commun : ferme le panneau central ouvert par inc/header.php.
 */
?>
    </div>
  </main>

  <footer class="site-footer">
    <div class="site-footer__inner">
      <div class="site-footer__top">
        <div class="site-footer__brand">
          <a class="site-footer__logo logo" href="<?= e(url('accueil')) ?>" aria-label="<?= e(t('home.label')) ?>">
            <?php include INC . '/partials/logo.svg'; ?>
          </a>
          <p class="site-footer__address"><?= implode('<br>', array_map('e', t('address'))) ?></p>
        </div>
<?php foreach (config('footer') as [$heading, $links]): ?>
        <nav class="site-footer__col" aria-label="<?= e(t($heading)) ?>">
          <p class="site-footer__heading"><?= e(t($heading)) ?></p>
          <ul class="site-footer__links">
<?php foreach ($links as $link): ?>
<?php if (($link[1] ?? '') === 'youtube' && !data('bibliotheque')['youtube']['url']) continue; ?>
            <li><a href="<?= e(url($link[0], null, $link[1] ?? '')) ?>"><?= e(t($link[2] ?? 'page.' . $link[0])) ?></a></li>
<?php endforeach; ?>
          </ul>
        </nav>
<?php endforeach; ?>
      </div>

      <p class="site-footer__motto"><?= e(t('motto')) ?></p>

      <div class="site-footer__bottom">
        <p class="site-footer__copy"><?= e(t('copyright')) ?></p>
        <p class="site-footer__legal"><?= implode(' · ', array_map(
            fn ($key) => '<a href="' . e(url($key)) . '">' . e(t("page.$key")) . '</a>',
            config('legal')
        )) ?></p>
        <?php include INC . '/partials/lang-switch.php'; ?>
      </div>
    </div>
  </footer>
  <dialog class="gallery" aria-label="<?= e(t('gallery.label')) ?>" data-gallery>
    <button class="gallery__close" type="button" aria-label="<?= e(t('gallery.close')) ?>" data-gallery-close><svg class="gallery__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 5l14 14M19 5L5 19" /></svg></button>
    <button class="gallery__nav gallery__nav--previous" type="button" aria-label="<?= e(t('gallery.previous')) ?>" data-gallery-previous><svg class="gallery__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7" /></svg></button>
    <figure class="gallery__figure">
      <img class="gallery__image" alt="" data-gallery-image>
      <figcaption class="gallery__caption"><span data-gallery-caption></span><span class="gallery__count" data-gallery-count></span></figcaption>
    </figure>
    <button class="gallery__nav gallery__nav--next" type="button" aria-label="<?= e(t('gallery.next')) ?>" data-gallery-next><svg class="gallery__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7" /></svg></button>
  </dialog>
</body>
</html>
