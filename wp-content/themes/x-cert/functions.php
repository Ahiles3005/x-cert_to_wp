<?php

if (file_exists(ABSPATH . '/wp-content/themes/x-cert/includes/index-slider-config.php')) {
    include_once(ABSPATH . '/wp-content/themes/x-cert/includes/index-slider-config.php');
}

if (file_exists(ABSPATH . '/wp-content/themes/x-cert/includes/contact-form-antispam.php')) {
    include_once(ABSPATH . '/wp-content/themes/x-cert/includes/contact-form-antispam.php');
}

// Сайт работает на нескольких доменах одновременно (x-cert.ru и икссерт.рф)
if (file_exists(ABSPATH . '/wp-content/themes/x-cert/includes/multi-domain.php')) {
    include_once(ABSPATH . '/wp-content/themes/x-cert/includes/multi-domain.php');
}

//// ДИАГНОСТИКА: показать какой домен активен (убрать после отладки)
//add_action('wp_head', function() {
//    if (!function_exists('xcert_request_domain')) return;
//
//    echo "<!-- MULTI-DOMAIN DIAGNOSTICS -->\n";
//    echo "<!-- current_host: " . esc_html(xcert_request_domain()) . " -->\n";
//    echo "<!-- main_domain: " . esc_html(xcert_main_domain()) . " -->\n";
//    echo "<!-- all_domains: " . esc_html(implode(', ', xcert_all_domains())) . " -->\n";
//    echo "<!-- is_known_domain: " . (xcert_is_known_domain() ? 'YES' : 'NO') . " -->\n";
//    echo "<!-- intl available: " . (function_exists('idn_to_ascii') ? 'YES' : 'NO') . " -->\n";
//    echo "<!-- make_relative test: " . esc_html(function_exists('xcert_make_relative') ? xcert_make_relative('https://x-cert.ru/test/') : 'function not found') . " -->\n";
//    echo "<!-- /MULTI-DOMAIN DIAGNOSTICS -->\n";
//}, 1);


add_filter('wpcf7_autop_or_not', '__return_false');


add_theme_support( 'menus' );
add_theme_support( 'title-tag' );


class Custom_Header_Menu extends Walker_Nav_Menu {

    private $counter = 0;
    private $total = 0;

    public function walk( $elements, $max_depth, ...$args ) {
        $this->counter = 0;
        $this->total = count( $elements );

        return parent::walk( $elements, $max_depth, ...$args );
    }

    public function start_lvl( &$output, $depth = 0, $args = null ) {}

    public function end_lvl( &$output, $depth = 0, $args = null ) {}

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {

        if ( $depth > 0 ) {
            return;
        }

        $this->counter++;
        $counter = $this->counter;

        $position = 'middle';

        if ( $counter === 1 ) {
            $position = 'first';
        } elseif ( $counter === $this->total ) {
            $position = 'last';
        }

        $odd_even = ( $counter % 2 ) ? 'odd' : 'even';

        $classes = array(
            $position,
            $odd_even,
            'sf-item-' . $counter,
            'sf-depth-1',
        );

        if ( ! in_array( 'menu-item-has-children', $item->classes, true ) ) {
            $classes[] = 'sf-no-children';
        }

        $active = (
            in_array( 'current-menu-item', $item->classes, true ) ||
            in_array( 'current-menu-ancestor', $item->classes, true ) ||
            in_array( 'current_page_item', $item->classes, true )
        );

        if ( $active ) {
            $classes[] = 'active-trail';
        }

        $output .= '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">';

        $link_classes = array( 'sf-depth-1' );

        if ( $active ) {
            $link_classes[] = 'active';
        }

        // Подменяем хост на текущий домен (для мультименного сайта)
        $url = function_exists('xcert_make_relative')
            ? xcert_make_relative($item->url)
            : $item->url;

        $output .= '<a href="' . esc_url( $url ) . '" title="' . esc_attr( $item->attr_title ) . '" class="' . esc_attr( implode( ' ', $link_classes ) ) . '">';
        $output .= esc_html( $item->title );
        $output .= '</a>';
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ( $depth === 0 ) {
            $output .= '</li>';
        }
    }
}


class Custom_Footer_Menu extends Walker_Nav_Menu {

    private $counter = 0;
    private $total = 0;

    public function walk( $elements, $max_depth, ...$args ) {
        $this->counter = 0;
        $this->total = count( $elements );

        return parent::walk( $elements, $max_depth, ...$args );
    }

    public function start_lvl( &$output, $depth = 0, $args = null ) {}

    public function end_lvl( &$output, $depth = 0, $args = null ) {}

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {

        if ( $depth > 0 ) {
            return;
        }

        $this->counter++;

        $classes = array();

        if ( $this->counter === 1 ) {
            $classes[] = 'first';
        }

        if ( $this->counter === $this->total ) {
            $classes[] = 'last';
        }

        $has_children = in_array( 'menu-item-has-children', $item->classes, true );

        $classes[] = $has_children ? 'has-children' : 'leaf';

        $active = (
            in_array( 'current-menu-item', $item->classes, true ) ||
            in_array( 'current-menu-ancestor', $item->classes, true ) ||
            in_array( 'current_page_item', $item->classes, true )
        );

        if ( $active ) {
            $classes[] = 'active';
        }

        $menu_id = (int) $item->ID;

        $classes[] = 'menu-mlid-' . $menu_id;
        $classes[] = 'id-';
        $classes[] = 'mid-' . $menu_id;

        $output .= '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">';

        $link_classes = $active ? 'active' : '';

        // Подменяем хост на текущий домен (для мультименного сайта)
        $url = function_exists('xcert_make_relative')
            ? xcert_make_relative($item->url)
            : $item->url;

        $output .= '<a href="' . esc_url( $url ) . '" title="' . esc_attr( $item->attr_title ) . '" class="' . esc_attr( $link_classes ) . '">';
        $output .= esc_html( $item->title );
        $output .= '</a>';
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ( $depth === 0 ) {
            $output .= '</li>';
        }
    }
}


add_action( 'after_setup_theme', function () {
    add_theme_support( 'post-thumbnails' );
} );
