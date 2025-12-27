<?php
/**
 * Bootstrap 5 Navwalker
 *
 * @package Apex
 */

if ( ! class_exists( 'WP_Bootstrap_Navwalker' ) ) :

class WP_Bootstrap_Navwalker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $indent = str_repeat( "\t", $depth );
        $output .= "\n$indent<ul class=\"dropdown-menu\">\n";
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {

        $indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $classes[] = 'nav-item';

        $has_children = ! empty( $args->has_children );

        if ( $has_children && $depth === 0 ) {
            $classes[] = 'dropdown';
        }

        if ( in_array( 'current-menu-item', $classes ) ) {
            $classes[] = 'active';
        }

        $class_names = implode( ' ', array_map( 'esc_attr', $classes ) );
        $output .= $indent . '<li class="' . $class_names . '">';

        $atts           = array();
        $atts['title']  = $item->attr_title ?? '';
        $atts['target'] = $item->target ?? '';
        $atts['rel']    = $item->xfn ?? '';
        $atts['href']   = $item->url ?? '#';

if ( $has_children && $depth === 0 ) {
    $atts['class']          = 'nav-link dropdown-toggle';
    $atts['data-bs-toggle'] = 'dropdown';
    $atts['aria-expanded']  = 'false';
} else {
    $atts['class'] = ( $depth > 0 ) ? 'dropdown-item' : 'nav-link';
}

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $item_output  = '<a' . $attributes . '>';
        $item_output .= esc_html( $item->title );
        $item_output .= '</a>';

        $output .= $item_output;
    }

    public function display_element( $element, &$children_elements, $max_depth, $depth = 0, $args, &$output ) {

        if ( ! $element ) {
            return;
        }

        $id_field = $this->db_fields['id'];

        if ( isset( $args[0] ) && is_object( $args[0] ) ) {
            $args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );
        }

        parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
    }
}

endif;
