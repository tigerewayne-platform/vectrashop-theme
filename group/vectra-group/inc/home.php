<?php
/**
 * Business category carousel. Same markup as the shop's category carousel, so it picks up
 * the parent theme's styles and scrolling, but it shows a fixed list of office categories
 * instead of every top-level category (no gaming or 3D printing on the business site).
 *
 * @package VectraGroup
 */

defined( 'ABSPATH' ) || exit;

/**
 * Office categories by slug. Filter 'vectra_group_categories' to change the list.
 */
function vectra_group_categories(): array {
	return apply_filters( 'vectra_group_categories', array(
		'office-notebooks'              => __( 'Laptops', 'vectra-group' ),
		'office-desktops'               => __( 'Desktops', 'vectra-group' ),
		'office-monitors'               => __( 'Monitors', 'vectra-group' ),
		'hubs-docking-stations'         => __( 'Docks and hubs', 'vectra-group' ),
		'office-headsets'               => __( 'Headsets', 'vectra-group' ),
		'keyboard-combos'               => __( 'Keyboards and mice', 'vectra-group' ),
		'webcams'                       => __( 'Webcams', 'vectra-group' ),
		'network-switches'              => __( 'Network switches', 'vectra-group' ),
		'range-extenders-access-points' => __( 'Wi-Fi access points', 'vectra-group' ),
		'ups-inverters'                 => __( 'UPS and power', 'vectra-group' ),
		'monitor-arms'                  => __( 'Monitor arms', 'vectra-group' ),
	) );
}

function vectra_group_render_categories(): string {
	if ( ! function_exists( 'vectra_home_products' ) ) {
		return ''; // Needs the Vectra parent theme 0.3 or later.
	}
	$items = '';
	foreach ( vectra_group_categories() as $slug => $label ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			continue;
		}
		$ids = vectra_home_products( array( 'cats' => array( $slug ), 'limit' => 500, 'orderby' => 'price' ) );
		if ( ! $ids ) {
			continue;
		}
		$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
		$img   = $thumb ? wp_get_attachment_image( $thumb, 'woocommerce_thumbnail', false, array( 'loading' => 'lazy', 'alt' => '' ) ) : vectra_home_img( $ids[0], 'woocommerce_thumbnail', 'lazy', '' );
		$items .= sprintf(
			'<li class="vectra-cat"><a href="%1$s"><span class="vectra-cat__img">%2$s</span><span class="vectra-cat__name">%3$s</span><span class="vectra-cat__count">%4$s</span></a></li>',
			esc_url( get_term_link( $term ) ),
			$img,
			esc_html( $label ),
			esc_html( sprintf( _n( '%d in stock', '%d in stock', count( $ids ), 'vectra-group' ), count( $ids ) ) )
		);
	}
	if ( ! $items ) {
		return '';
	}
	return '<section class="vectra-rail vectra-rail--cats" data-vectra-carousel>'
		. '<div class="vectra-rail__head"><h2>' . esc_html__( 'Shop by category', 'vectra-group' ) . '</h2>' . vectra_home_arrows( __( 'categories', 'vectra-group' ) ) . '</div>'
		. '<ul class="vectra-rail__track" role="list">' . $items . '</ul></section>';
}

add_action( 'init', function () {
	wp_register_script( 'vectra-group-editor', get_stylesheet_directory_uri() . '/assets/js/editor.js', array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor' ), wp_get_theme()->get( 'Version' ), true );
	register_block_type( 'vectra-group/categories', array(
		'api_version'     => 3,
		'title'           => __( 'Vectra Group categories', 'vectra-group' ),
		'category'        => 'woocommerce',
		'editor_script'   => 'vectra-group-editor',
		'supports'        => array( 'html' => false, 'align' => array( 'wide', 'full' ) ),
		'render_callback' => 'vectra_group_render_categories',
	) );
}, 20 );
