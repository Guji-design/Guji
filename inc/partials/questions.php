<?php
/* Questions par thème (data/questions.<langue>.json). Seules les questions avec une réponse sont publiées. */
$groups = data('questions');
foreach ($groups as $group): ?>
<section class="section">
  <div class="section__head"><h2 class="section__title"><?= e($group['theme']) ?></h2></div>
  <div class="section__body">
    <div class="faq">
<?php foreach (array_filter($group['items'], fn ($item) => $item['a'] !== '') as $item): ?>
      <details class="faq__item" open>
        <summary class="faq__question">
          <span><?= e($item['q']) ?></span>
          <span class="faq__toggle" aria-hidden="true"></span>
        </summary>
        <div class="faq__answer"><p><?= e($item['a']) ?></p></div>
      </details>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>
