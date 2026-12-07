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
</body>
</html>
