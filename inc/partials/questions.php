<?php
/* Questions par thème (data/questions.<langue>.json). Une réponse vide n'affiche que la question. */
$groups = data('questions');
foreach ($groups as $group): ?>
<section class="section section--answer">
  <div class="section__head"><h2 class="section__title"><?= e($group['theme']) ?></h2></div>
  <div class="section__body">
    <div class="faq">
<?php foreach ($group['items'] as $item): ?>
      <details class="faq__item" open>
        <summary class="faq__question">
          <span><?= e($item['q']) ?></span>
          <span class="faq__toggle" aria-hidden="true"></span>
        </summary>
<?php if ($item['a']): ?>
        <div class="faq__answer"><p><?= e($item['a']) ?></p></div>
<?php endif; ?>
      </details>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>
