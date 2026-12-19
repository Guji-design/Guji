<?php
$page = [
    'key' => 'confidentialite',
    'lang' => 'en',
    'title' => 'Privacy',
    'class' => 'legal',
    'description' => 'Privacy policy of the guji.fr website.',
];
require __DIR__ . '/../../inc/header.php';
?>
<header class="hero">
  <p class="eyebrow">Privacy</p>
  <h1 class="hero__title">Privacy policy.</h1>
  <p class="hero__lead">How Guji uses the information you share.</p>
</header>

<section class="section">
  <div class="section__head"><h2 class="section__title">Your enquiry</h2></div>
  <div class="section__body"><p>Guji needs your first name, surname, email address and message to reply. The type of enquiry, delivery country, budget and attachments are optional.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Sending and storage</h2></div>
  <div class="section__body"><p>The form sends your enquiry and any files to Guji by email. The website does not save a copy of your message in a database. Emails and attachments remain in Guji’s mailbox. To ask how long your correspondence is kept or request its deletion, you can reply directly to my email.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Your information</h2></div>
  <div class="section__body"><p>To request a copy, correction or deletion of your information, or to withdraw your consent, reply to an email from Guji or use the <a href="<?= e(url('contact')) ?>">contact form</a>.</p></div>
</section>

<section class="section">
  <div class="section__head"><h2 class="section__title">Cookies</h2></div>
  <div class="section__body"><p>The site does not set analytics cookies.</p></div>
</section>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
