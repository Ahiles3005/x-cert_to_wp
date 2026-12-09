<?php

if (file_exists(ABSPATH . '/wp-content/themes/x-cert/includes/index-slider-config.php')) {
    include_once(ABSPATH . '/wp-content/themes/x-cert/includes/index-slider-config.php');
}


add_filter('wpcf7_autop_or_not', '__return_false');

/**
 * Подключаем скрипт обработки формы обратной связи
 */
function x_cert_contact_form_scripts() {
    if (is_front_page()) {
        wp_enqueue_script(
            'x-cert-contact',
            get_stylesheet_directory_uri() . '/js/contact-form.js',
            array('jquery'),
            filemtime(get_stylesheet_directory() . '/js/contact-form.js'),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'x_cert_contact_form_scripts');


