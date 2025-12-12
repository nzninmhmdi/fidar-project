<?php
/**
 * Theme functions and definitions.
 *
 * For additional information on potential customization options,
 * read the developers' documentation:
 *
 * https://developers.elementor.com/docs/hello-elementor-theme/
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_CHILD_VERSION', '2.0.0' );

/**
 * Load child theme scripts & styles.
 *
 * @return void
 */
function hello_elementor_child_scripts_styles() {

	wp_enqueue_style(
		'hello-elementor-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		[
			'hello-elementor-theme-style',
		],
		HELLO_ELEMENTOR_CHILD_VERSION
	);

}
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_scripts_styles', 20 );

/* Color show */
add_shortcode('custom_product_attributes', function() {
    if ( ! is_singular('product') || ! function_exists('wc_get_product') ) {
        return '';
    }

    global $post;
    $product = wc_get_product($post->ID);
    if ( ! $product ) return '';

    $attributes = $product->get_attributes();
    $html = '<table class="woocommerce-product-attributes shop_attributes">';

    foreach($attributes as $attribute) {
        $name = wc_attribute_label($attribute->get_name());
        $terms = wc_get_product_terms($product->get_id(), $attribute->get_name(), array('fields'=>'all'));

        $tr_class = 'woocommerce-product-attributes-item woocommerce-product-attributes-item--attribute_' . esc_attr( $attribute->get_name() );
        $th_class = 'woocommerce-product-attributes-item__label';
        $td_class = 'woocommerce-product-attributes-item__value';
        $html .= '<tr class="'. $tr_class .'"><th class="'. $th_class .'" scope="row">'. $name .'</th><td class="'. $td_class .'"><p style="font-weight:500;">';

        if($attribute->get_name() == 'pa_color') {
            foreach($terms as $term){
                $color = get_term_meta($term->term_id, 'product_attribute_color', true);
                $color = $color ?: '#000';
                $html .= '<span style="
                    display:inline-block;
                    width:15px;
                    height:15px;
                    border-radius:50%;
                    background:'.$color.';
                    border:1px solid #ccc;
                    margin-right:6px;"
                    title="'.esc_attr($term->name).'"></span>';
            }
        } else {
            $names = wp_list_pluck($terms, 'name');
            $html .= implode(', ', $names);
        }

        $html .= '</p></td></tr>';
    }

    $html .= '</table>';
    return $html;
});

/* product card */
add_shortcode('product_colors', function($atts){
    global $post;
    if( ! $post ) return '';

    $product_id = $post->ID;
    $terms = wp_get_post_terms($product_id, 'pa_color');
    if( empty($terms) ) return '';

    $html = '<div class="product-colors" style="margin-top:5px; display:flex; flex-wrap:wrap; align-items:center;">';
    $html .= '<strong style="margin-right:6px; font-size: 15px; color: #0c0c0c; font-family: "Roboto";">Color:</strong>'; 

    foreach($terms as $term) {
        $color = get_term_meta($term->term_id, 'product_attribute_color', true);
        $color = $color ?: '#000';
        $html .= '<span style="
            display:inline-block;
            width:14px;
            height:14px;
            border-radius:50%;
            background:'.$color.';
            border:1px solid #ccc;
            margin-right:4px;"
            title="'.esc_attr($term->name).'"></span>';
    }
    $html .= '</div>';
    return $html;
});


/* */
add_action('elementor/init', function() {
    if ( class_exists('Elementor\Modules\CloudLibrary\Module') ) {
        remove_action( 'elementor/init', [ \Elementor\Modules\CloudLibrary\Module::instance(), 'init' ], 10 );
    }
});



