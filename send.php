<?php
/**
 * Обработка формы обратной связи с отправкой через wp_mail
 */

// Загружаем WordPress
define('WP_USE_THEMES', false);
require_once __DIR__ . '/wp-load.php';

// Проверяем что WordPress загрузился
if (!did_action('init')) {
    http_response_code(500);
    echo 'Ошибка загрузки WordPress';
    exit;
}

// Анти-спам модуль (обычно уже подключён из functions.php темы)
if (!function_exists('xcert_contact_form_verify')) {
    $antispam = __DIR__ . '/wp-content/themes/x-cert/includes/contact-form-antispam.php';
    if (file_exists($antispam)) {
        require_once $antispam;
    }
}

$is_ajax = (
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
    || !empty($_POST['is_ajax'])
);

/**
 * URL для редиректа после обычного (не AJAX) POST.
 *
 * wp_get_referer() не подходит: он проверяет хост referer по home_url()
 * и на втором домене возвращает false, из-за чего редирект уходит
 * на сам /send.php. Здесь разрешаем все домены сайта.
 *
 * @return string
 */
function xcert_contact_form_referer()
{
    $allowed = array();

    $home_host = wp_parse_url(home_url(), PHP_URL_HOST);
    if ($home_host) {
        $allowed[] = strtolower($home_host);
    }

    if (function_exists('xcert_all_domains')) {
        $allowed = array_merge($allowed, xcert_all_domains());
    }

    if (!empty($_SERVER['HTTP_REFERER'])) {
        $referer_host = wp_parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);

        if ($referer_host && in_array(strtolower($referer_host), $allowed, true)) {
            return $_SERVER['HTTP_REFERER'];
        }
    }

    // Fallback: главная страница текущего домена
    $scheme = is_ssl() ? 'https' : 'http';
    $host   = !empty($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : $home_host;

    return $scheme . '://' . $host . '/';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Метод не разрешён']);
    }
    exit;
}


if ($is_ajax) {
    header('Content-Type: application/json');
}

$name    = isset($_POST['name'])    ? trim($_POST['name'])    : '';
$mail    = isset($_POST['mail'])    ? trim($_POST['mail'])    : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';
$agree   = isset($_POST['agree']);

// Ограничиваем длину полей, чтобы через форму не слали мегабайтные письма
$name    = mb_substr($name, 0, 255);
$subject = mb_substr($subject, 0, 255);
$message = mb_substr($message, 0, 10000);

// Валидация
$errors = [];

if (empty($name)) {
    $errors[] = 'Укажите ваше имя';
}
if (empty($mail) || !is_email($mail) || preg_match('/[\r\n]/', $mail)) {
    $errors[] = 'Укажите корректный email';
}
if (empty($subject)) {
    $errors[] = 'Укажите тему сообщения';
}
if (empty($message)) {
    $errors[] = 'Введите сообщение';
}
if (!$agree) {
    $errors[] = 'Необходимо дать согласие на обработку персональных данных';
}

if (!empty($errors)) {
    if ($is_ajax) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    } else {
        wp_safe_redirect(add_query_arg('form_status', 'error', xcert_contact_form_referer()) . '#contact-site-form');
    }
    exit;
}

// Анти-спам проверки: honeypot, токен формы, задержка отправки, лимиты, содержимое
if (function_exists('xcert_contact_form_verify')) {
    $verdict = xcert_contact_form_verify([
        'website'       => isset($_POST['website']) ? $_POST['website'] : '',
        'xc_form_token' => isset($_POST['xc_form_token']) ? $_POST['xc_form_token'] : '',
        'xc_form_ts'    => isset($_POST['xc_form_ts']) ? $_POST['xc_form_ts'] : 0,
        'name'          => $name,
        'mail'          => $mail,
        'subject'       => $subject,
        'message'       => $message,
    ]);

    if (!$verdict['ok']) {
        // Бот: отвечаем «успех», но письмо не отправляем, чтобы не подсказывать ему причину отказа
        if (!empty($verdict['quiet'])) {
            if ($is_ajax) {
                echo json_encode(['success' => true, 'message' => 'Сообщение отправлено']);
            } else {
                wp_safe_redirect(add_query_arg('form_status', 'success', xcert_contact_form_referer()) . '#contact-site-form');
            }
            exit;
        }

        if ($is_ajax) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => $verdict['message']]);
        } else {
            wp_safe_redirect(add_query_arg('form_status', 'error', xcert_contact_form_referer()) . '#contact-site-form');
        }
        exit;
    }
}

// Формируем тело письма
$body = sprintf(
    "<strong>Имя:</strong> %s<br>\n" .
    "<strong>Email:</strong> %s<br>\n" .
    "<strong>Тема:</strong> %s<br>\n" .
    "<strong>Сообщение:</strong><br>%s<br>\n" .
    "<hr><small>Отправлено: %s, IP: %s</small>",
    esc_html($name),
    esc_html($mail),
    esc_html($subject),
    nl2br(esc_html($message)),
    esc_html(current_time('d.m.Y H:i:s')),
    esc_html(function_exists('xcert_contact_form_client_ip') ? xcert_contact_form_client_ip() : '')
);

// Заголовки письма
// From — адрес сайта (иначе сайт работает как open relay для подставных адресов),
// адрес отправителя уходит в Reply-To.
$site_host  = wp_parse_url(home_url(), PHP_URL_HOST);
$from_email = 'noreply@' . ($site_host ? $site_host : 'localhost');
$from_name  = 'Форма обратной связи — ' . wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);

$headers = [
    'Content-Type: text/html; charset=UTF-8',
    'From: ' . $from_name . ' <' . $from_email . '>',
    'Reply-To: ' . $mail,
];

// Отправляем через wp_mail
//$to = get_option('admin_email');
$to = 'info@x-cert.ru, r.odnogulov@hardkod.com';
$result = wp_mail($to, '[' . wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES) . '] ' . $subject, $body, $headers);

if ($result) {
    if ($is_ajax) {
        echo json_encode(['success' => true, 'message' => 'Сообщение отправлено']);
    } else {
        wp_safe_redirect(add_query_arg('form_status', 'success', xcert_contact_form_referer()) . '#contact-site-form');
    }
} else {
    if ($is_ajax) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Ошибка отправки письма']);
    } else {
        wp_safe_redirect(add_query_arg(['form_status' => 'error', 'form_error' => urlencode('Ошибка отправки письма')], xcert_contact_form_referer()) . '#contact-site-form');
    }
}
