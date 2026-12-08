<?php

/**
 * X-CERT Theme Functions
 */

/**
 * ============================================================
 * Страница настроек темы «Настройки Header»
 * ============================================================
 */
function xcert_header_settings_page() {
    add_menu_page(
        'Настройки Слайдера на главной странице',
        'Настройки Слайдера на главной',
        'manage_options',
        'xcert-header-settings',
        'xcert_header_settings_callback',
        'dashicons-admin-generic',
        57
    );
}
add_action('admin_menu', 'xcert_header_settings_page');

function xcert_header_settings_init() {
    register_setting('xcert_header_settings_group', 'xcert_header_bg_image');
    register_setting('xcert_header_settings_group', 'xcert_header_slide_1_html', ['wp_kses_post']);
    register_setting('xcert_header_settings_group', 'xcert_header_slide_2_html', ['wp_kses_post']);
    register_setting('xcert_header_settings_group', 'xcert_header_slide_3_html', ['wp_kses_post']);
}
add_action('admin_init', 'xcert_header_settings_init');

function xcert_header_settings_callback() {
    if (!current_user_can('manage_options')) {
        return;
    }

    $bg_image_id = get_option('xcert_header_bg_image', '');
    $slide_1_html = get_option('xcert_header_slide_1_html', '');
    $slide_2_html = get_option('xcert_header_slide_2_html', '');
    $slide_3_html = get_option('xcert_header_slide_3_html', '');


    ?>
    <div class="wrap">
        <h1>Настройки главного Header</h1>
        <p>Здесь можно выбрать фоновое изображение и редактировать HTML-контент каждого слайда.</p>

        <form method="post" action="options.php">
            <?php settings_fields('xcert_header_settings_group'); ?>
            <?php do_settings_sections('xcert_header_settings_group'); ?>

            <table class="form-table">
                <!-- Фоновое изображение -->
                <tr>
                    <th scope="row">Фоновое изображение</th>
                    <td>
                        <input type="hidden" id="xcert_bg_image_url" name="xcert_header_bg_image_url" value="<?php echo esc_url(wp_get_attachment_url($bg_image_id)); ?>" />
                        <input type="text" id="xcert_bg_image_id" name="xcert_header_bg_image" value="<?php echo esc_attr($bg_image_id); ?>" style="display:none;" />
                        <button type="button" class="button xcert-upload-bg-btn" id="xcert_upload_bg_btn">Выбрать из медиабиблиотеки</button>
                        <?php if (!empty($bg_image_id)): ?>
                            <br /><img id="xcert_bg_preview" src="<?php echo esc_url(wp_get_attachment_url($bg_image_id)); ?>" style="max-width: 400px; margin-top: 10px; border: 1px solid #ccc;" />
                            <button type="button" class="button xcert-remove-bg-btn" style="margin-top: 10px;">Удалить</button>
                        <?php endif; ?>
                        <p class="description">Фоновое изображение блока #header_wrapper на главной странице.</p>
                    </td>
                </tr>

                <!-- Слайд 1 -->
                <tr>
                    <th scope="row"><h3>Слайд 1</h3></th>
                    <td>
                        <?php
                        wp_editor(
                            $slide_1_html,
                            'xcert_header_slide_1_html',
                            array(
                                'textarea_name' => 'xcert_header_slide_1_html',
                                'media_buttons' => true,
                                'teeny'         => false,
                                'textarea_rows' => 6,
                                'editor_class'  => 'xcert-slide-editor',
                            )
                        );
                        ?>
                    </td>
                </tr>

                <!-- Слайд 2 -->
                <tr>
                    <th scope="row"><h3>Слайд 2</h3></th>
                    <td>
                        <?php
                        wp_editor(
                            $slide_2_html,
                            'xcert_header_slide_2_html',
                            array(
                                'textarea_name' => 'xcert_header_slide_2_html',
                                'media_buttons' => true,
                                'teeny'         => false,
                                'textarea_rows' => 6,
                                'editor_class'  => 'xcert-slide-editor',
                            )
                        );
                        ?>
                    </td>
                </tr>

                <!-- Слайд 3 -->
                <tr>
                    <th scope="row"><h3>Слайд 3</h3></th>
                    <td>
                        <?php
                        wp_editor(
                            $slide_3_html,
                            'xcert_header_slide_3_html',
                            array(
                                'textarea_name' => 'xcert_header_slide_3_html',
                                'media_buttons' => true,
                                'teeny'         => false,
                                'textarea_rows' => 6,
                                'editor_class'  => 'xcert-slide-editor',
                            )
                        );
                        ?>
                    </td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>

    <script type="text/javascript">
        jQuery(document).ready(function($) {
            var frame;
            $('#xcert_upload_bg_btn').on('click', function(e) {
                e.preventDefault();
                if (frame) {
                    frame.open();
                    return;
                }
                frame = wp.media({
                    title: 'Выберите фоновое изображение',
                    button: { text: 'Использовать' },
                    multiple: false,
                    library: { type: 'image' }
                });
                frame.on('select', function() {
                    var attachment = frame.state().get('selection').first().toJSON();
                    $('#xcert_bg_image_id').val(attachment.id);
                    $('#xcert_bg_image_url').val(attachment.url);
                    $('#xcert_bg_preview').attr('src', attachment.url).show();
                    $('.xcert-remove-bg-btn').show();
                });
                frame.open();
            });
            $(document).on('click', '.xcert-remove-bg-btn', function() {
                $('#xcert_bg_image_id').val('');
                $('#xcert_bg_image_url').val('');
                $('#xcert_bg_preview').hide();
                $(this).hide();
            });
        });
    </script>
    <style>
        .xcert-slide-editor .wp-editor-wrap { width: 100%; }
        .xcert-slide-editor .wp-editor-container { width: 100%; }
        .xcert-slide-editor textarea.wp-editor-area { width: 100%; }
    </style>
    <?php
}

/**
 * ============================================================
 * Helper — получить настройки Header
 * ============================================================
 */
function xcert_get_header_settings() {
    static $settings = null;
    if (null === $settings) {
        $bg_image_id = get_option('xcert_header_bg_image', 0);
        $bg_image_url = !empty($bg_image_id) ? wp_get_attachment_url($bg_image_id) : '/wp-content/themes/x-cert/img/bg01.jpg';

        $settings = array(
            'bg_image_url'   => $bg_image_url,
            'slide_1_html'   => get_option('xcert_header_slide_1_html', ''),
            'slide_2_html'   => get_option('xcert_header_slide_2_html', ''),
            'slide_3_html'   => get_option('xcert_header_slide_3_html', ''),
        );
    }
    return $settings;
}
