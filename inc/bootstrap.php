<?php
/*
 * Chargé par inc/header.php. Fournit les réglages, les traductions et les composants
 * (photo, boutons, étapes, « Une demande ? ») utilisés par les pages.
 * La page courante est décrite par $page, défini en tête de chaque index.php :
 *   key         clé de inc/routes.php (null pour la page 404)
 *   lang        'fr' ou 'en'
 *   title       titre de l'onglet (omis sur l'accueil)
 *   description résumé pour les moteurs de recherche
 *   class       (facultatif) classe ajoutée à <body> : page-<class>
 */

const ROOT = __DIR__ . '/..';
const INC = __DIR__;

$config = require INC . '/config.php';
$routes = require INC . '/routes.php';
$strings = require INC . '/i18n.php';

function config(string $key, mixed $default = null): mixed
{
    return $GLOBALS['config'][$key] ?? $default;
}

function lang(): string
{
    $lang = $GLOBALS['page']['lang'] ?? 'fr';
    return in_array($lang, config('langs'), true) ? $lang : 'fr';
}

function other_lang(): string
{
    return lang() === 'fr' ? 'en' : 'fr';
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/** Texte commun traduit (inc/i18n.php). Arguments éventuels passés à sprintf. */
function t(string $key, mixed ...$args): mixed
{
    $value = $GLOBALS['strings'][lang()][$key] ?? $GLOBALS['strings']['fr'][$key] ?? $key;
    return $args ? sprintf($value, ...$args) : $value;
}

/** Adresse d'une page (clé de inc/routes.php) dans la langue courante ou demandée. */
function url(string $key, ?string $lang = null, string $anchor = ''): string
{
    $route = $GLOBALS['routes'][$key] ?? null;
    if (!$route) {
        throw new InvalidArgumentException("Page inconnue : $key");
    }
    return $route[$lang ?? lang()] . ($anchor ? "#$anchor" : '');
}

function nav_key(): string
{
    $key = $GLOBALS['page']['key'] ?? '';
    return $GLOBALS['routes'][$key]['nav'] ?? $key;
}

/** Données d'un fichier data/<nom>.<langue>.json, ou data/<nom>.json s'il n'est pas traduit. */
function data(string $name): mixed
{
    static $cache = [];
    $file = ROOT . "/data/$name." . lang() . '.json';
    if (!is_file($file)) {
        $file = ROOT . "/data/$name.json";
    }
    return $cache[$file] ??= json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
}

/** Lit un champ traduit : « caption_en » en anglais, sinon « caption ». */
function localized(array $item, string $field): string
{
    return (lang() !== 'fr' ? ($item[$field . '_' . lang()] ?? null) : null) ?? $item[$field] ?? '';
}

/*
 * Photo numérotée de data/photos.json : <?= photo(7) ?> ou <?= photo(7, 'photo--short is-eager') ?>
 */
function photo(int $number, string $classes = ''): string
{
    $photo = data('photos')[(string) $number] ?? null;
    if (!$photo) {
        throw new InvalidArgumentException("Photo n° $number absente de data/photos.json");
    }

    $eager = str_contains($classes, 'is-eager');
    $frameStyle = !empty($photo['background']) ? ' style="background:' . e($photo['background']) . '"' : '';
    $fitClass = ($photo['fit'] ?? '') === 'contain' ? ' photo--contain' : '';

    if (!empty($photo['file'])) {
        $imgStyle = !empty($photo['position']) ? ' style="object-position:' . e($photo['position']) . '"' : '';
        $media = sprintf(
            '<img src="/assets/photos/%s" alt="%s" width="%d" height="%d"%s decoding="async"%s>',
            e($photo['file']),
            e(localized($photo, 'alt')),
            $photo['width'],
            $photo['height'],
            $eager ? ' fetchpriority="high"' : ' loading="lazy"',
            $imgStyle
        );
    } else {
        $media = '<span class="photo__placeholder">' . e(localized($photo, 'placeholder')) . '</span>';
    }

    // Vignettes sans bouton de galerie, utilisables dans un lien.
    if (in_array($classes, ['pub-list__cover', 'civic-archive__cover', 'video__cover'], true)) {
        return '<span class="' . e($classes) . '">' . $media . '</span>';
    }

    $caption = localized($photo, 'caption');
    $caption = $caption !== '' ? '<span class="photo__caption">' . e($caption) . '</span>' : '';

    $hasImage = !empty($photo['file']);
    $frame = $hasImage
        ? '<button class="photo__frame photo__trigger" type="button" aria-label="' . e(t('photo.open', $number)) . '"' . $frameStyle . '>' . $media . '</button>'
        : '<div class="photo__frame"' . $frameStyle . '>' . $media . '</div>';

    return sprintf(
        '<figure class="photo%s %s">%s<figcaption class="photo__legend"><span class="photo__num note-maquette">%s</span>%s</figcaption></figure>',
        $fitClass,
        e($classes),
        $frame,
        e(t('photo.num', $number)),
        $caption
    );
}

/** Pictogrammes : 'ne' (↗), 'down', 'right', 'plus'. */
function arrow(string $direction = 'ne'): string
{
    $paths = [
        'down' => '<path d="M6 1.5v9M2.5 7 6 10.5 9.5 7" fill="none" stroke="currentColor" stroke-width="1.1"/>',
        'right' => '<path d="M1.5 6h9M7 2.5 10.5 6 7 9.5" fill="none" stroke="currentColor" stroke-width="1.1"/>',
        'plus' => '<path d="M6 2v8M2 6h8" fill="none" stroke="currentColor" stroke-width="1.1"/>',
        'ne' => '<path d="M3 9 9 3M4.2 3H9v4.8" fill="none" stroke="currentColor" stroke-width="1.2"/>',
    ];
    return '<svg class="icon" viewBox="0 0 12 12" aria-hidden="true">' . ($paths[$direction] ?? $paths['ne']) . '</svg>';
}

/** Bouton principal : pilule marine + pastille ivoire avec flèche ↗. Avec $type, rend un <button>. */
function btn(string $label, string $url = '', string $extraClass = '', string $type = ''): string
{
    $inner = '<span class="btn__label">' . e($label) . '</span><span class="btn__icon">' . arrow() . '</span>';
    return $type
        ? sprintf('<button class="btn %s" type="%s">%s</button>', e($extraClass), e($type), $inner)
        : sprintf('<a class="btn %s" href="%s">%s</a>', e($extraClass), e($url), $inner);
}

/** Bouton secondaire : pilule à contour marine. */
function btn_outline(string $label, string $url, string $icon = 'plus', string $extraClass = ''): string
{
    return sprintf('<a class="btn-outline %s" href="%s"><span>%s</span>%s</a>', e($extraClass), e($url), e($label), arrow($icon));
}

/** Lien de texte souligné d'un filet argent. */
function text_link(string $label, string $url): string
{
    return sprintf('<a class="text-link" href="%s">%s</a>', e($url), e($label));
}

/** Étapes numérotées 01, 02… : liste de chaînes, ou de ['title' => …, 'text' => …]. */
function steps(array $items): string
{
    $html = '<ol class="steps">';
    foreach (array_values($items) as $i => $item) {
        $text = is_array($item)
            ? '<strong class="steps__title">' . e($item['title']) . '</strong><br>' . e($item['text'])
            : e($item);
        $html .= sprintf('<li class="steps__item"><span class="steps__num">%02d</span><div class="steps__text">%s</div></li>', $i + 1, $text);
    }
    return $html . '</ol>';
}

/** Dernière section de page : « Une demande ? » + bouton vers Contact. */
function cta(): string
{
    return '<section class="section section--cta"><div class="section__head"><h2 class="section__title">'
        . e(t('cta.title')) . '</h2></div><div class="section__body">'
        . '<p>' . e(t('cta.prompt')) . '</p>' . btn(t('cta.button'), url('contact')) . '</div></section>';
}
