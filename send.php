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

$is_ajax = (
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
);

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

// Валидация
$errors = [];

if (empty($name)) {
    $errors[] = 'Укажите ваше имя';
}
if (empty($mail) || !is_email($mail)) {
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
        wp_safe_redirect(add_query_arg('form_status', 'error', wp_get_referer()) . '#contact-site-form');
    }
    exit;
}

// Формируем тело письма
$body = sprintf(
    "<strong>Имя:</strong> %s<br>\n" .
    "<strong>Email:</strong> %s<br>\n" .
    "<strong>Тема:</strong> %s<br>\n" .
    "<strong>Сообщение:</strong><br>%s",
    esc_html($name),
    esc_html($mail),
    esc_html($subject),
    nl2br(esc_html($message))
);

// Заголовки письма
$headers = [
    'Content-Type: text/html; charset=UTF-8',
    'From: ' . $mail,
];

// Отправляем через wp_mail
//$to = get_option('admin_email');
$to = 'info@x-cert.ru, r.odnogulov@hardkod.com';
$result = wp_mail($to, '[' . wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES) . '] ' . $subject, $body, $headers);

if ($result) {
    if ($is_ajax) {
        echo json_encode(['success' => true, 'message' => 'Сообщение отправлено']);
    } else {
        wp_safe_redirect(add_query_arg('form_status', 'success', wp_get_referer()) . '#contact-site-form');
    }
} else {
    if ($is_ajax) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Ошибка отправки письма']);
    } else {
        wp_safe_redirect(add_query_arg(['form_status' => 'error', 'form_error' => urlencode('Ошибка отправки письма')], wp_get_referer()) . '#contact-site-form');
    }
}
