<?php
/*
 * Formulaire de contact (FR et EN) : traitement de l'envoi et affichage.
 * La page Contact appelle contact_form_handle() AVANT inc/header.php (redirection après envoi),
 * puis contact_form_render($form) à l'endroit du formulaire.
 */
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/mailer.php';

/** Identifiants SMTP : ../guji-config.php (hors du site) ou inc/config.local.php. */
function contact_mail_config(): ?array
{
    foreach ([ROOT . '/../guji-config.php', INC . '/config.local.php'] as $file) {
        if (is_file($file)) {
            return require $file;
        }
    }
    return null;
}

/** @return array{values: array, error: string, sent: bool} */
function contact_form_handle(): array
{
    $form = ['values' => [], 'error' => '', 'sent' => isset($_GET['envoye'])];
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return $form;
    }

    $field = fn (string $name, int $max = 200) => mb_substr(trim((string) ($_POST[$name] ?? '')), 0, $max);
    $values = [
        'consent' => ($_POST['consent'] ?? '') === '1' ? '1' : '',
        'prenom' => $field('prenom'),
        'nom' => $field('nom'),
        'courriel' => $field('courriel'),
        'nature' => $field('nature'),
        'pays' => $field('pays'),
        'budget' => $field('budget'),
        'message' => $field('message', 10000),
    ];
    $form['values'] = $values;

    // Robot : champ piège rempli, ou formulaire envoyé moins de 3 secondes après affichage.
    if ($field('site_web') !== '' || time() - (int) ($_POST['t'] ?? 0) < 3) {
        contact_redirect_sent();
    }

    if (in_array('', [$values['prenom'], $values['nom'], $values['courriel'], $values['message']], true)) {
        $form['error'] = t('form.error.required');
        return $form;
    }
    if ($values['consent'] !== '1') {
        $form['error'] = t('form.error.consent');
        return $form;
    }
    if (!filter_var($values['courriel'], FILTER_VALIDATE_EMAIL)) {
        $form['error'] = t('form.error.email');
        return $form;
    }
    if (!in_array($values['nature'], t('form.nature.options'), true)) {
        $values['nature'] = '';
    }
    if (!in_array($values['budget'], t('form.budget.options'), true)) {
        $values['budget'] = '';
    }

    $attachments = contact_attachments($form['error']);
    if ($form['error']) {
        return $form;
    }

    $mail = contact_mail_config();
    if (!$mail || empty($mail['contact_to']) || empty($mail['smtp']['host'])) {
        $form['error'] = t('form.error.unconfigured');
        return $form;
    }

    $name = $values['prenom'] . ' ' . $values['nom'];
    $body = implode("\n", [
        'Prénom : ' . $values['prenom'],
        'Nom : ' . $values['nom'],
        'Courriel : ' . $values['courriel'],
        'Nature de la demande : ' . ($values['nature'] ?: '—'),
        'Pays de livraison : ' . ($values['pays'] ?: '—'),
        'Budget indicatif : ' . ($values['budget'] ?: '—'),
        'Langue du site : ' . lang(),
        'Pièces jointes : ' . (count($attachments) ?: '—'),
        '',
        $values['message'],
    ]);

    try {
        (new SmtpMailer($mail['smtp']))->send(
            $mail['contact_to'],
            sprintf($GLOBALS['strings']['fr']['mail.subject'], $name),
            $body,
            $values['courriel'],
            $attachments
        );
    } catch (Throwable $exception) {
        error_log('[guji contact] ' . $exception->getMessage());
        $form['error'] = t('form.error.send');
        return $form;
    }

    contact_redirect_sent();
}

/** Pièces jointes valides ; renseigne $error en cas de refus. */
function contact_attachments(string &$error): array
{
    $upload = $_FILES['pieces_jointes'] ?? null;
    if (!$upload || !is_array($upload['name'])) {
        return [];
    }

    $rules = config('attachments');
    $files = [];
    $total = 0;
    foreach ($upload['name'] as $i => $name) {
        if ($upload['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ($upload['error'][$i] !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'][$i])) {
            $error = in_array($upload['error'][$i], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                ? contact_files_error()
                : t('form.error.upload');
            return [];
        }
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $total += $upload['size'][$i];
        if (!in_array($extension, $rules['extensions'], true)) {
            $error = contact_files_error();
            return [];
        }
        $files[] = [
            'name' => basename($name),
            'path' => $upload['tmp_name'][$i],
            'type' => (string) (mime_content_type($upload['tmp_name'][$i]) ?: 'application/octet-stream'),
        ];
    }

    if (count($files) > $rules['maxFiles'] || $total > $rules['maxTotalMb'] * 1024 * 1024) {
        $error = contact_files_error();
        return [];
    }
    return $files;
}

function contact_files_error(): string
{
    $rules = config('attachments');
    return t('form.error.files', $rules['maxFiles'], $rules['maxTotalMb'], implode(', ', $rules['extensions']));
}

function contact_redirect_sent(): never
{
    $path = strtok($_SERVER['REQUEST_URI'] ?? url('contact'), '?');
    header('Location: ' . $path . '?envoye=1#formulaire', true, 303);
    exit;
}

function contact_form_render(array $form): void
{
    $v = fn (string $name) => e($form['values'][$name] ?? '');
    $checked = fn (string $name, string $option) => ($form['values'][$name] ?? '') === $option ? ' checked' : '';
    $rules = config('attachments');
    $accept = implode(',', array_map(fn ($ext) => ".$ext", $rules['extensions']));
    ?>
    <form class="form" id="formulaire" action="<?= e(url('contact')) ?>#formulaire" method="post" enctype="multipart/form-data" data-contact-form>
      <?php if ($form['sent']): ?>
      <p class="form__notice form__notice--ok" role="status"><?= e(t('form.sent')) ?></p>
      <?php elseif ($form['error']): ?>
      <p class="form__notice form__notice--error" role="alert"><?= e($form['error']) ?></p>
      <?php endif; ?>
      <div class="form__row form__row--3">
        <div class="field">
          <label class="field__label" for="prenom"><?= e(t('form.firstname')) ?></label>
          <input class="field__input" id="prenom" name="prenom" type="text" autocomplete="given-name" maxlength="200" required value="<?= $v('prenom') ?>">
        </div>
        <div class="field">
          <label class="field__label" for="nom"><?= e(t('form.lastname')) ?></label>
          <input class="field__input" id="nom" name="nom" type="text" autocomplete="family-name" maxlength="200" required value="<?= $v('nom') ?>">
        </div>
        <div class="field">
          <label class="field__label" for="courriel"><?= e(t('form.email')) ?></label>
          <input class="field__input" id="courriel" name="courriel" type="email" autocomplete="email" maxlength="200" required value="<?= $v('courriel') ?>">
        </div>
      </div>

      <fieldset class="field field--choices">
        <legend class="field__label"><?= e(t('form.nature')) ?></legend>
        <div class="choices">
          <?php foreach (t('form.nature.options') as $option): ?>
          <label class="choice"><input type="radio" name="nature" value="<?= e($option) ?>"<?= $checked('nature', $option) ?>><span><?= e($option) ?></span></label>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <div class="field">
        <label class="field__label" for="pays"><?= e(t('form.country')) ?></label>
        <input class="field__input" id="pays" name="pays" type="text" autocomplete="country-name" maxlength="200" value="<?= $v('pays') ?>">
      </div>

      <fieldset class="field field--choices field--spaced">
        <legend class="field__label"><?= e(t('form.budget')) ?></legend>
        <div class="choices">
          <?php foreach (t('form.budget.options') as $option): ?>
          <label class="choice"><input type="radio" name="budget" value="<?= e($option) ?>"<?= $checked('budget', $option) ?>><span><?= e($option) ?></span></label>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <div class="field">
        <label class="field__label" for="message"><?= e(t('form.message')) ?></label>
        <textarea class="field__input field__input--area" id="message" name="message" maxlength="10000" required><?= $v('message') ?></textarea>
      </div>

      <div class="field">
        <p class="field__label" id="pj-label"><?= e(t('form.files')) ?></p>
        <div class="dropzone">
          <label class="btn-outline btn-outline--sm dropzone__button">
            <input class="visually-hidden" type="file" name="pieces_jointes[]" multiple accept="<?= e($accept) ?>" aria-labelledby="pj-label" aria-describedby="pj-aide" data-file-input>
            <span><?= e(t('form.files.button')) ?></span><?= arrow('plus') ?>
          </label>
          <span class="dropzone__files" data-file-list></span>
        </div>
        <p class="visually-hidden" id="pj-aide"><?= e(t('form.files.hint', $rules['maxFiles'], $rules['maxTotalMb'], implode(', ', $rules['extensions']))) ?></p>
      </div>

      <div class="field--trap" aria-hidden="true">
        <label for="site_web"><?= e(t('form.honeypot')) ?></label>
        <input id="site_web" name="site_web" type="text" tabindex="-1" autocomplete="off">
      </div>
      <input type="hidden" name="t" value="<?= time() ?>">

      <div class="form__consent">
        <input id="consent" name="consent" type="checkbox" value="1" required<?= $checked('consent', '1') ?>>
        <div>
          <label for="consent"><?= e(t('form.consent')) ?></label>
          <a href="<?= e(url('confidentialite')) ?>" target="_blank" rel="noopener"><?= e(t('form.privacy')) ?></a>
        </div>
      </div>

      <div class="form__submit">
        <?= btn(t('form.submit'), '', '', 'submit') ?>
        <p class="form__status" role="status" data-form-status></p>
      </div>
    </form>
    <?php
}
