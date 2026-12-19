<?php
/**
 * Работа сайта на нескольких доменах одновременно (один сайт, два адреса).
 *
 * Клиенту нужно, чтобы x-cert.ru и икссерт.рф открывали один и тот же сайт,
 * без редиректа одного домена на другой.
 *
 * Основная идея: все ссылки на сайте делаются ОТНОСИТЕЛЬНЫМИ (без схемы и хоста).
 * Тогда браузер сам подставляет текущий домен — и на x-cert.ru, и на икссерт.рф
 * ссылки ведут на тот домен, с которого открыта страница.
 *
 * Абсолютные URL остаются только там, где они обязательны:
 *  - canonical (всегда главный домен — чтобы поисковики не считали дублями);
 *  - sitemap, RSS, REST, robots — там стандарт требует абсолютные URL;
 *  - письма с формы обратной связи (From: noreply@главный-домен).
 *
 * Настройки (задаются в wp-config.php до подключения WordPress):
 *
 *  define('XC_MAIN_DOMAIN', 'x-cert.ru');                 // главный домен, он же в canonical
 *  define('XC_ALT_DOMAINS', array('икссерт.рф'));          // дополнительные домены, без редиректа
 *  define('XC_FORCE_HTTPS', true);                         // true на боевом сайте с SSL
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Главный домен сайта. По умолчанию — тот, что задан в настройках WordPress.
 *
 * @return string Домен без схемы и слэшей, в punycode.
 */
function xcert_main_domain()
{
    if (defined('XC_MAIN_DOMAIN') && XC_MAIN_DOMAIN !== '') {
        $domain = XC_MAIN_DOMAIN;
    } else {
        $domain = wp_parse_url(home_url(), PHP_URL_HOST);
    }

    return strtolower(xcert_domain_to_punycode((string)$domain));
}

/**
 * Дополнительные домены, которые тоже открывают сайт (без редиректа).
 *
 * @return array
 */
function xcert_alt_domains()
{
    if (!defined('XC_ALT_DOMAINS') || !is_array(XC_ALT_DOMAINS)) {
        return array();
    }

    $result = array();
    foreach (XC_ALT_DOMAINS as $domain) {
        $domain = xcert_domain_to_punycode(trim((string)$domain));
        if ($domain !== '') {
            $result[] = strtolower($domain);
        }
    }

    return $result;
}

/**
 * Все домены сайта: главный + дополнительные (в punycode, нижний регистр).
 *
 * @return array
 */
function xcert_all_domains()
{
    return array_values(array_unique(array_merge(array(xcert_main_domain()), xcert_alt_domains())));
}

/**
 * Домен текущего запроса.
 *
 * @return string
 */
function xcert_request_domain()
{
    $host = isset($_SERVER['HTTP_HOST']) ? (string)$_SERVER['HTTP_HOST'] : '';

    // Убираем порт, если он есть
    if ($host !== '' && strpos($host, ':') !== false) {
        $host = substr($host, 0, strpos($host, ':'));
    }

    return strtolower(xcert_domain_to_punycode($host));
}

/**
 * Текущий домен один из разрешённых (главный или дополнительный)?
 *
 * @return bool
 */
function xcert_is_known_domain()
{
    $current = xcert_request_domain();

    if ($current === '') {
        return false;
    }

    return in_array($current, xcert_all_domains(), true);
}

/**
 * Конвертирует UTF-8 домен в punycode.
 *
 * Порядок попыток:
 *  1. idn_to_ascii() — если установлен модуль intl;
 *  2. WpOrg\Requests\IdnaEncoder — встроенная реализация WordPress
 *     (работает без intl, ядро WP загружает её само);
 *  3. возврат строки как есть.
 *
 * @param string $domain
 * @return string
 */
function xcert_domain_to_punycode($domain)
{
    $domain = trim($domain);

    if ($domain === '') {
        return $domain;
    }

    // Если домен уже в ASCII — возвращаем как есть
    if (preg_match('/^[\x20-\x7E]+$/', $domain)) {
        return $domain;
    }

    // 1. Модуль intl доступен
    if (function_exists('idn_to_ascii')) {
        $result = @idn_to_ascii($domain, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
        if ($result !== false) {
            return $result;
        }
    }

    // 2. Встроенный IdnaEncoder из ядра WordPress (без intl)
    if (class_exists('WpOrg\Requests\IdnaEncoder')) {
        try {
            return \WpOrg\Requests\IdnaEncoder::encode($domain);
        } catch (\Exception $e) {
            // fall through
        }
    }

    // 3. Последний fallback: возвращаем как есть
    return $domain;
}

/**
 * Пересобирает URL из частей parse_url().
 *
 * @param array $parts Результат wp_parse_url().
 * @return string
 */
function xcert_rebuild_url($parts)
{
    $result = '';

    if (!empty($parts['scheme'])) {
        $result .= $parts['scheme'] . '://';
    }
    if (!empty($parts['user'])) {
        $result .= $parts['user'];
    }
    if (!empty($parts['pass'])) {
        $result .= ':' . $parts['pass'];
    }
    if (!empty($parts['user']) || !empty($parts['pass'])) {
        $result .= '@';
    }
    if (!empty($parts['host'])) {
        $result .= $parts['host'];
    }
    if (!empty($parts['port'])) {
        $result .= ':' . $parts['port'];
    }

    $result .= isset($parts['path']) ? $parts['path'] : '';

    if (!empty($parts['query'])) {
        $result .= '?' . $parts['query'];
    }
    if (!empty($parts['fragment'])) {
        $result .= '#' . $parts['fragment'];
    }

    return $result;
}

/**
 * Делает URL относительным, если он ведёт на один из наших доменов.
 *
 * https://x-cert.ru/contacts/?a=1  ->  /contacts/?a=1
 * https://google.com/page          ->  без изменений
 * /contacts/                       ->  без изменений
 *
 * @param string $url Исходный URL.
 * @return string
 */
function xcert_make_relative($url)
{
    $url = (string)$url;

    if ($url === '') {
        return $url;
    }

    $parts = wp_parse_url($url);

    // Уже относительный или без хоста — не трогаем
    if (empty($parts['host'])) {
        return $url;
    }

    $host = strtolower(xcert_domain_to_punycode($parts['host']));

    // Только если хост — один из наших доменов
    if (!in_array($host, xcert_all_domains(), true)) {
        return $url;
    }

    $result = isset($parts['path']) ? $parts['path'] : '/';

    if (!empty($parts['query'])) {
        $result .= '?' . $parts['query'];
    }
    if (!empty($parts['fragment'])) {
        $result .= '#' . $parts['fragment'];
    }

    return $result;
}

/**
 * Делает относительными все ссылки на наши домены внутри HTML-строки.
 *
 * https://x-cert.ru/contacts/  ->  /contacts/
 * https://x-cert.ru"           ->  /"
 *
 * @param string $html HTML или текст.
 * @return string
 */
function xcert_make_relative_in_html($html)
{
    $html = (string)$html;

    if ($html === '') {
        return $html;
    }

    $domains = xcert_all_domains();

    if (empty($domains)) {
        return $html;
    }

    $alternation = implode('|', array_map(function ($domain) {
        return preg_quote($domain, '#');
    }, $domains));

    // Схема + домен + слеш  ->  /
    // https://x-cert.ru/contacts/  ->  /contacts/
    $html = preg_replace('#https?://(?:' . $alternation . ')/#i', '/', $html);

    // Схема + домен без пути (в конце атрибута)  ->  /
    // href="https://x-cert.ru"  ->  href="/"
    $html = preg_replace('#https?://(?:' . $alternation . ')(?=["\'\s>])#i', '/', $html);

    return $html;
}

/**
 * Делать ли ссылки относительными в текущем контексте?
 *
 * Не делаем там, где стандарт требует абсолютные URL:
 *  - админка;
 *  - REST API, XML-RPC;
 *  - RSS/Atom-ленты;
 *  - robots.txt;
 *  - sitemap.xml (в том числе Yoast SEO).
 *
 * @return bool
 */
function xcert_should_make_relative()
{
    if (is_admin()) {
        return false;
    }

    if (defined('REST_REQUEST') && REST_REQUEST) {
        return false;
    }

    if (defined('XMLRPC_REQUEST') && XMLRPC_REQUEST) {
        return false;
    }

    if (function_exists('is_feed') && did_action('parse_query') && is_feed()) {
        return false;
    }

    if (function_exists('is_robots') && is_robots()) {
        return false;
    }

    if (isset($_SERVER['REQUEST_URI'])) {
        $uri = strtolower((string)$_SERVER['REQUEST_URI']);

        if (strpos($uri, 'sitemap') !== false || strpos($uri, 'robots.txt') !== false) {
            return false;
        }
    }

    return true;
}

/**
 * Приводит URL к главному домену (для canonical).
 *
 * Абсолютные URL на дополнительных доменах и относительные URL
 * пересобираются на главный домен. Внешние URL не трогаем.
 *
 * @param string $url Исходный URL.
 * @return string
 */
function xcert_url_to_main_domain($url)
{
    $url = (string)$url;

    if ($url === '') {
        return $url;
    }

    $scheme = (defined('XC_FORCE_HTTPS') && XC_FORCE_HTTPS) ? 'https' : 'http';
    $main   = xcert_main_domain();
    $parts  = wp_parse_url($url);

    // Относительный URL — добавляем главный домен
    if (empty($parts['host'])) {
        $result = $scheme . '://' . $main;
        $result .= isset($parts['path']) ? $parts['path'] : '/';

        if (!empty($parts['query'])) {
            $result .= '?' . $parts['query'];
        }
        if (!empty($parts['fragment'])) {
            $result .= '#' . $parts['fragment'];
        }

        return $result;
    }

    $host = strtolower(xcert_domain_to_punycode($parts['host']));

    // Внешний домен — не трогаем
    if (!in_array($host, xcert_all_domains(), true)) {
        return $url;
    }

    $parts['host']   = $main;
    $parts['scheme'] = $scheme;

    return xcert_rebuild_url($parts);
}

// ------------------------------------------------------------------
// Хуки WordPress
// ------------------------------------------------------------------

/**
 * Отключает редирект между доменами.
 *
 * WordPress по умолчанию редиректит любой домен на home_url() из БД.
 * Для мультименного сайта это нужно отключить.
 */
add_filter('redirect_canonical', '__return_false');

/**
 * Разрешаем редиректы (wp_safe_redirect) на все домены сайта.
 *
 * По умолчанию WordPress разрешает только хост home_url(), поэтому
 * на втором домене wp_safe_redirect отбрасывал корректный URL.
 */
add_filter('allowed_redirect_hosts', function ($hosts) {
    return array_values(array_unique(array_merge((array)$hosts, xcert_all_domains())));
});

// canonical в HTML: всегда главный домен (Yoast SEO фильтрует через wpseo_canonical,
// ядро WordPress 5.x+ — через rel_canonical).
add_filter('wpseo_canonical', 'xcert_url_to_main_domain');
add_filter('rel_canonical', 'xcert_url_to_main_domain');

/**
 * Ссылки меню: делаем относительными.
 */
add_filter('nav_menu_link_attributes', function ($atts, $item, $args) {
    if (!empty($atts['href']) && xcert_should_make_relative()) {
        $atts['href'] = xcert_make_relative($atts['href']);
    }

    return $atts;
}, 10, 3);

/**
 * Контент страниц: делаем относительными все ссылки на наши домены.
 */
add_filter('the_content', function ($content) {
    if (xcert_should_make_relative()) {
        $content = xcert_make_relative_in_html($content);
    }

    return $content;
}, 20);

/**
 * URL вложений (картинок, файлов): делаем относительными.
 */
add_filter('wp_get_attachment_url', function ($url) {
    return xcert_should_make_relative() ? xcert_make_relative($url) : $url;
}, 20);

/**
 * wp_get_attachment_image_src() — возвращает [url, width, height].
 */
add_filter('wp_get_attachment_image_src', function ($image, $attachment_id, $size, $icon) {
    if (is_array($image) && !empty($image[0]) && xcert_should_make_relative()) {
        $image[0] = xcert_make_relative($image[0]);
    }

    return $image;
}, 20, 4);

/**
 * srcset и src у картинок: делаем относительными.
 */
add_filter('wp_get_attachment_image_attributes', function ($attr, $attachment, $size) {
    if (!xcert_should_make_relative()) {
        return $attr;
    }

    if (!empty($attr['srcset'])) {
        $attr['srcset'] = xcert_make_relative_in_html($attr['srcset']);
    }
    if (!empty($attr['src'])) {
        $attr['src'] = xcert_make_relative($attr['src']);
    }

    return $attr;
}, 20, 3);

/**
 * HTML img-тега, где WordPress добавляет srcset/sizes.
 */
add_filter('wp_img_tag_add_srcset_and_sizes_attributes', function ($html, $image_meta, $attachment_id) {
    if (xcert_should_make_relative()) {
        $html = xcert_make_relative_in_html($html);
    }

    return $html;
}, 20, 3);

/**
 * URL темы, плагинов, инклюдов, контента: делаем относительными.
 */
foreach (array(
    'theme_root_uri',
    'stylesheet_directory_uri',
    'template_directory_uri',
    'plugins_url',
    'includes_url',
    'content_url',
) as $xcert_uri_hook) {
    add_filter($xcert_uri_hook, function ($url) {
        return xcert_should_make_relative() ? xcert_make_relative($url) : $url;
    }, 20);
}

/**
 * upload_dir — массив с url и baseurl.
 */
add_filter('upload_dir', function ($uploads) {
    if (xcert_should_make_relative()) {
        if (!empty($uploads['url'])) {
            $uploads['url'] = xcert_make_relative($uploads['url']);
        }
        if (!empty($uploads['baseurl'])) {
            $uploads['baseurl'] = xcert_make_relative($uploads['baseurl']);
        }
    }

    return $uploads;
}, 20);

/**
 * Permalink'и и прочие ссылки: делаем относительными.
 *
 * В контексте sitemap/feed/REST фильтр xcert_should_make_relative() вернёт false,
 * и URL останутся абсолютными (этого требуют стандарты SEO).
 */
foreach (array(
    'page_link',
    'post_link',
    'post_type_link',
    'term_link',
    'category_link',
    'tag_link',
    'author_link',
    'comment_link',
    'search_link',
    'day_link',
    'month_link',
    'year_link',
    'feed_link',
) as $xcert_link_hook) {
    add_filter($xcert_link_hook, function ($url) {
        return xcert_should_make_relative() ? xcert_make_relative($url) : $url;
    }, 20);
}

/**
 * Письма с формы уходят с адреса главного домена, независимо от того,
 * с какого домена их отправили.
 */
add_filter('wp_mail_from', function ($email) {
    return 'noreply@' . xcert_main_domain();
});

add_filter('wp_mail_from_name', function ($name) {
    $site = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);

    return 'Форма обратной связи — ' . $site;
});