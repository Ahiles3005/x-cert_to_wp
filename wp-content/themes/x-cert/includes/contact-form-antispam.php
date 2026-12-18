<?php
/**
 * Анти-спам защита формы обратной связи (send.php).
 *
 * Слои защиты:
 *  - honeypot: скрытое поле, которое заполняет только бот;
 *  - токен формы: выдан при отдаче страницы, привязан к солению сайта и текущим суткам;
 *  - задержка отправки: человек не может отправить форму мгновенно;
 *  - лимиты частоты: по IP (час/интервал) и по email-адресу (сутки);
 *  - фильтр содержимого: ссылки, сокращатели ссылок и типичные спам-темы;
 *  - ограничение длины полей.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Лимиты можно переопределить в wp-config.php
if (!defined('XC_CF_IP_MAX_PER_HOUR'))  define('XC_CF_IP_MAX_PER_HOUR', 10);     // писем с одного IP в час
if (!defined('XC_CF_IP_MIN_INTERVAL'))  define('XC_CF_IP_MIN_INTERVAL', 30);     // секунд между письмами с одного IP
if (!defined('XC_CF_MAIL_MAX_PER_DAY')) define('XC_CF_MAIL_MAX_PER_DAY', 3);     // писем с одного email в сутки
if (!defined('XC_CF_MIN_FILL_TIME'))    define('XC_CF_MIN_FILL_TIME', 3);        // минимальное время заполнения формы, сек
if (!defined('XC_CF_MAX_AGE'))          define('XC_CF_MAX_AGE', 86400);          // максимальный возраст формы, сек
if (!defined('XC_CF_MAX_LINKS'))        define('XC_CF_MAX_LINKS', 2);            // максимум ссылок в сообщении
if (!defined('XC_CF_MAX_MESSAGE_LEN'))  define('XC_CF_MAX_MESSAGE_LEN', 5000);   // максимум символов в сообщении

/**
 * Токен формы. Привязан к солению сайта и текущим суткам,
 * поэтому Prepared-скрипты не могут использовать один токен бесконечно.
 *
 * @return string
 */
function xcert_contact_form_token()
{
    $seed = 'xcert_contact_form|' . wp_salt('nonce') . '|' . gmdate('Ymd');

    return substr(hash('sha256', $seed), 0, 24);
}

/**
 * Скрытые поля защиты. Вставляются внутрь <form>.
 */
function xcert_contact_form_fields()
{
    printf(
        '<input type="hidden" name="xc_form_token" value="%s">' .
        '<input type="hidden" name="xc_form_ts" value="%d">',
        esc_attr(xcert_contact_form_token()),
        time()
    );
}

/**
 * Honeypot-поле. Скрыто через CSS, боты его заполняют.
 */
function xcert_contact_form_honeypot()
{
    echo '<div class="xc-honeypot" aria-hidden="true">'
        . '<label for="xc_website">Не заполняйте это поле</label>'
        . '<input type="text" id="xc_website" name="website" value="" tabindex="-1" autocomplete="off">'
        . '</div>';
}

/**
 * Реальный IP посетителя. X-Forwarded-For учитываем только когда запрос
 * приходит на локальный адрес (то есть за прокси/веб-сервером).
 *
 * @return string
 */
function xcert_contact_form_client_ip()
{
    $ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';

    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $is_local = in_array($ip, array('127.0.0.1', '::1'), true)
            || (bool)preg_match('/^(10\.|192\.168\.|172\.(1[6-9]|2\d|3[01])\.)/', $ip);

        if ($is_local) {
            $parts = explode(',', (string)$_SERVER['HTTP_X_FORWARDED_FOR']);
            $first = trim($parts[0]);
            if (filter_var($first, FILTER_VALIDATE_IP)) {
                $ip = $first;
            }
        }
    }

    return $ip;
}

/**
 * Признаки спам-содержимого.
 *
 * @return array
 */
function xcert_contact_form_spam_patterns()
{
    return array(
        'казино|casino|букмек|bookmaker|ставк\w*\s+на\s+спорт',
        'binary\s*options|бинар\w*\s+опцион',
        'forex|биткоин|bitcoin|криптовалют',
        'заработ\w*\s+в\s+интернете|пассивн\w*\s+доход|доход\s+без\s+вложений',
        'viagra|pharmacy|pharma|казино\s+онлайн',
        'продвижение\s+сайта|раскрут\w*|под\s+ключ\s+под\s+seo|seo\s+продвижение',
        'треб\w*\s+вложений|инвестици\w*\s+под\s+процент',
    );
}

/**
 * Проверка запроса на спам.
 *
 * @param array $fields Имя, email, тема, сообщение из $_POST.
 * @return array{ok:bool,quiet:bool,message:string,reason:string}
 *               quiet = true означает «не показывать пользователю причину» (бот).
 */
function xcert_contact_form_verify(array $fields)
{
    $token   = isset($fields['xc_form_token']) ? (string)$fields['xc_form_token'] : '';
    $form_ts = isset($fields['xc_form_ts']) ? (int)$fields['xc_form_ts'] : 0;
    $mail    = isset($fields['mail']) ? (string)$fields['mail'] : '';
    $message = isset($fields['message']) ? (string)$fields['message'] : '';

    // 1. Honeypot заполнен — это бот.
    if (!empty($fields['website']) || !empty($fields['url'])) {
        xcert_contact_form_log('honeypot', $fields);

        return array('ok' => false, 'quiet' => true, 'message' => '', 'reason' => 'honeypot');
    }

    // 2. Токен формы.
    if ($token === '' || !hash_equals(xcert_contact_form_token(), $token)) {
        return array(
            'ok'      => false,
            'quiet'   => false,
            'message' => 'Форма устарела. Обновите страницу и отправьте сообщение ещё раз.',
            'reason'  => 'token',
        );
    }

    // 3. Время заполнения формы.
    $age = time() - $form_ts;
    if ($form_ts <= 0 || $age < XC_CF_MIN_FILL_TIME || $age > XC_CF_MAX_AGE) {
        return array(
            'ok'      => false,
            'quiet'   => false,
            'message' => 'Форма устарела. Обновите страницу и отправьте сообщение ещё раз.',
            'reason'  => 'form_age',
        );
    }

    // 4. Источник запроса: чужой Referer отклоняем (пустой Referer допустим).
    if (!empty($_SERVER['HTTP_REFERER'])) {
        $referer_host = wp_parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);
        $site_host    = wp_parse_url(home_url(), PHP_URL_HOST);

        if ($referer_host && $site_host && strcasecmp($referer_host, $site_host) !== 0) {
            xcert_contact_form_log('referer:' . $referer_host, $fields);

            return array('ok' => false, 'quiet' => true, 'message' => '', 'reason' => 'referer');
        }
    }

    // 5. Длина полей.
    if (mb_strlen($message) > XC_CF_MAX_MESSAGE_LEN) {
        return array(
            'ok'      => false,
            'quiet'   => false,
            'message' => 'Сообщение слишком длинное. Сократите текст и отправьте ещё раз.',
            'reason'  => 'message_length',
        );
    }

    // 6. Ссылки и сокращатели ссылок.
    $links = preg_match_all('#https?://#i', $message . ' ' . $fields['subject']);
    $shorteners = preg_grep('#bit\.ly|tinyurl|cutt\.ly|clck\.ru|goo\.gl|t\.me/#i', array($message));

    if ($links > XC_CF_MAX_LINKS || $shorteners) {
        xcert_contact_form_log('links', $fields);

        return array('ok' => false, 'quiet' => true, 'message' => '', 'reason' => 'links');
    }

    // 7. Спам-tema в тексте.
    $haystack = mb_strtolower($message . ' ' . $fields['subject'] . ' ' . $fields['name']);
    foreach (xcert_contact_form_spam_patterns() as $pattern) {
        if (preg_match('#' . $pattern . '#iu', $haystack)) {
            xcert_contact_form_log('content:' . $pattern, $fields);

            return array('ok' => false, 'quiet' => true, 'message' => '', 'reason' => 'content');
        }
    }

    // 8. Лимиты частоты.
    $ip = xcert_contact_form_client_ip();
    $limit = xcert_contact_form_rate_limit($ip, $mail);

    if ($limit !== '') {
        xcert_contact_form_log('ratelimit:' . $limit, $fields);

        return array(
            'ok'      => false,
            'quiet'   => false,
            'message' => 'Слишком много сообщений. Попробуйте отправить форму позже.',
            'reason'  => 'ratelimit',
        );
    }

    return array('ok' => true, 'quiet' => false, 'message' => '', 'reason' => '');
}

/**
 * Проверка и обновление счётчиков частоты отправки.
 *
 * @param string $ip   IP отправителя.
 * @param string $mail Email отправителя.
 * @return string Пустая строка — лимиты не превышены, иначе причина отказа.
 */
function xcert_contact_form_rate_limit($ip, $mail)
{
    if ($ip === '') {
        return '';
    }

    $ip_key  = 'xc_cf_ip_' . md5($ip);
    $time_key = 'xc_cf_time_' . md5($ip);
    $mail_key = 'xc_cf_mail_' . md5(mb_strtolower($mail));

    $last_sent = (int)get_transient($time_key);
    if ($last_sent && (time() - $last_sent) < XC_CF_IP_MIN_INTERVAL) {
        return 'interval';
    }

    $ip_count = (int)get_transient($ip_key);
    if ($ip_count >= XC_CF_IP_MAX_PER_HOUR) {
        return 'ip_hour';
    }

    $mail_count = (int)get_transient($mail_key);
    if ($mail_count >= XC_CF_MAIL_MAX_PER_DAY) {
        return 'mail_day';
    }

    // Лимиты не превышены — фиксируем отправку.
    set_transient($time_key, time(), XC_CF_IP_MIN_INTERVAL * 2);
    set_transient($ip_key, $ip_count + 1, HOUR_IN_SECONDS);
    set_transient($mail_key, $mail_count + 1, DAY_IN_SECONDS);

    return '';
}

/**
 * Запись заблокированных попыток в лог (error_log).
 *
 * @param string $reason Что сработало.
 * @param array  $fields Данные формы.
 */
function xcert_contact_form_log($reason, array $fields)
{
    $ip = xcert_contact_form_client_ip();
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? substr((string)$_SERVER['HTTP_USER_AGENT'], 0, 200) : '-';

    error_log(sprintf(
        '[contact-form] blocked (%s) ip=%s mail=%s ua=%s',
        $reason,
        $ip,
        isset($fields['mail']) ? sanitize_text_field($fields['mail']) : '-',
        $ua
    ));
}