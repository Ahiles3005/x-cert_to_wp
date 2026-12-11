<?php

if (file_exists(ABSPATH . '/wp-content/themes/x-cert/includes/index-slider-config.php')) {
    include_once(ABSPATH . '/wp-content/themes/x-cert/includes/index-slider-config.php');
}


add_filter('wpcf7_autop_or_not', '__return_false');

/**
 * Подключаем скрипт обработки формы обратной связи
 */
function x_cert_contact_form_scripts() {
        wp_enqueue_script(
            'x-cert-contact',
            get_stylesheet_directory_uri() . '/js/contact-form.js',
            array('jquery'),
            filemtime(get_stylesheet_directory() . '/js/contact-form.js'),
            true
        );
}
add_action('wp_enqueue_scripts', 'x_cert_contact_form_scripts');



add_theme_support( 'menus' );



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

        $output .= '<a href="' . esc_url( $item->url ) . '" title="' . esc_attr( $item->attr_title ) . '" class="' . esc_attr( implode( ' ', $link_classes ) ) . '">';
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

        $output .= '<a href="' . esc_url( $item->url ) . '" title="' . esc_attr( $item->attr_title ) . '" class="' . esc_attr( $link_classes ) . '">';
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
