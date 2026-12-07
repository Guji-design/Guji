<?php
/* Plan du site pour les moteurs de recherche, généré depuis inc/routes.php (déclaré dans robots.txt). */
require __DIR__ . '/inc/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="utf-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach ($routes as $key => $route): ?>
<?php foreach (config('langs') as $lang): ?>
  <url>
    <loc><?= e(config('url') . $route[$lang]) ?></loc>
<?php foreach (config('langs') as $alt): ?>
    <xhtml:link rel="alternate" hreflang="<?= $alt ?>" href="<?= e(config('url') . $route[$alt]) ?>"/>
<?php endforeach; ?>
  </url>
<?php endforeach; ?>
<?php endforeach; ?>
</urlset>
