<?php
function darlingteatime_enqueue_styles() {
	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
	$style_path = get_stylesheet_directory() . '/style.css';
	$style_ver  = file_exists( $style_path ) ? (string) filemtime( $style_path ) : wp_get_theme()->get( 'Version' );
	wp_enqueue_style(
		'child-style',
		get_stylesheet_directory_uri() . '/style.css',
		array( 'parent-style' ),
		$style_ver
	);

	// Enqueue Google Fonts
	wp_enqueue_style( 'darlingteatime-fonts', 'https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,700;1,400&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap', array(), null );
}
add_action( 'wp_enqueue_scripts', 'darlingteatime_enqueue_styles' );

function darlingteatime_register_blocks() {
	register_block_type( __DIR__ . '/blocks/top-products-carousel' );
	register_block_type( __DIR__ . '/blocks/custom-project-carousel' );
}
add_action( 'init', 'darlingteatime_register_blocks' );

/* Removed old PHP action hooks that were targeting classic WooCommerce templates since this is a block theme. */

function darlingteatime_excerpt_more( $more ) {
	if ( ! is_admin() ) {
		return '... <a class="read-more" href="' . get_permalink( get_the_ID() ) . '">' . __( 'Continue reading', 'darlingteatime' ) . '</a>';
	}
	return $more;
}
add_filter( 'excerpt_more', 'darlingteatime_excerpt_more' );

// Change number of products displayed per page
add_filter( 'loop_shop_per_page', 'darlingteatime_loop_shop_per_page', 20 );
function darlingteatime_loop_shop_per_page( $cols ) {
  // Return the number of products you wanna show per page.
  $cols = 18;
  return $cols;
}

/**
 * Output an HTML comment in wp_footer to verify the deployed theme release.
 */
function darlingteatime_release_marker() {
	$theme = wp_get_theme();
	$ver   = $theme->get( 'Version' );
	$mtime = max(
		(int) @filemtime( get_stylesheet_directory() . '/style.css' ),
		(int) @filemtime( get_stylesheet_directory() . '/parts/header.html' ),
		(int) @filemtime( get_stylesheet_directory() . '/parts/footer.html' )
	);
	echo "\n<!-- darlingteatime-theme v" . esc_html( $ver ) . ' | ' . esc_html( gmdate( 'Y-m-d H:i:s', $mtime ) ) . " UTC -->\n";
}
add_action( 'wp_footer', 'darlingteatime_release_marker', 99 );

/**
 * Prevent WooCommerce Block Hooks from auto-inserting a duplicate Customer Account
 * block after core/navigation, since parts/header.html already includes it.
 */
function darlingteatime_disable_hooked_customer_account( $hooked_block_types, $relative_position, $anchor_block_type, $context ) {
	if ( 'core/navigation' === $anchor_block_type && 'after' === $relative_position ) {
		$hooked_block_types = array_values( array_diff( $hooked_block_types, array( 'woocommerce/customer-account' ) ) );
	}
	return $hooked_block_types;
}
add_filter( 'hooked_block_types', 'darlingteatime_disable_hooked_customer_account', 20, 4 );
