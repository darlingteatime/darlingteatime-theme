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

/**
 * Add preconnect resource hints for Google Fonts to improve FCP/LCP.
 */
function darlingteatime_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.googleapis.com',
			'crossorigin' => false,
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'darlingteatime_resource_hints', 10, 2 );

/**
 * Check whether a dedicated SEO plugin is active so theme fallbacks do not duplicate meta tags.
 */
function darlingteatime_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' )
		|| defined( 'AIOSEO_VERSION' );
}

/**
 * Build a clean meta description string for the current request.
 */
function darlingteatime_get_meta_description() {
	if ( is_front_page() || is_home() ) {
		$tagline = get_bloginfo( 'description' );
		$base    = $tagline ? $tagline : 'Making the world more kawaii and colorful one piece at a time!';
		return $base . ' Shop handmade kawaii jewelry, crochet, 3D-printed accessories, clothing, and custom projects.';
	}

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$text = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
			$text = wp_strip_all_tags( strip_shortcodes( $text ) );
			$text = preg_replace( '/\s+/', ' ', trim( $text ) );
			if ( $text ) {
				return wp_html_excerpt( $text, 155, '...' );
			}
		}
	}

	if ( is_tax() || is_category() || is_tag() ) {
		$term_desc = term_description();
		if ( $term_desc ) {
			$clean = preg_replace( '/\s+/', ' ', trim( wp_strip_all_tags( $term_desc ) ) );
			return wp_html_excerpt( $clean, 155, '...' );
		}
		$term = get_queried_object();
		if ( $term && ! empty( $term->name ) ) {
			return sprintf( 'Browse handmade %s at %s.', $term->name, get_bloginfo( 'name' ) );
		}
	}

	return get_bloginfo( 'description' );
}

/**
 * Output meta description and Open Graph / Twitter Card fallback tags when no SEO plugin is active.
 */
function darlingteatime_seo_meta_tags() {
	if ( darlingteatime_has_seo_plugin() ) {
		return;
	}

	global $wp;
	$site_name   = get_bloginfo( 'name' );
	$title       = wp_get_document_title();
	$description = darlingteatime_get_meta_description();
	$url         = is_singular() ? get_permalink() : home_url( trailingslashit( $wp->request ) );
	$og_type     = ( function_exists( 'is_product' ) && is_product() ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' );

	$image_url = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image_url = get_the_post_thumbnail_url( get_queried_object_id(), 'large' );
	} elseif ( has_custom_logo() ) {
		$logo_id   = get_theme_mod( 'custom_logo' );
		$image_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	}

	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . "\" />\n";
	}
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . "\" />\n";
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . "\" />\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . "\" />\n";
	if ( $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . "\" />\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $url ) . "\" />\n";
	if ( $image_url ) {
		echo '<meta property="og:image" content="' . esc_url( $image_url ) . "\" />\n";
		echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	} else {
		echo '<meta name="twitter:card" content="summary" />' . "\n";
	}
}
add_action( 'wp_head', 'darlingteatime_seo_meta_tags', 5 );

/**
 * Output Organization and WebSite JSON-LD structured data on the front page and sitewide.
 */
function darlingteatime_structured_data() {
	$home_url  = home_url( '/' );
	$site_name = get_bloginfo( 'name' );

	$org = array(
		'@type'  => 'Organization',
		'@id'    => $home_url . '#organization',
		'name'   => $site_name,
		'url'    => $home_url,
		'sameAs' => array(
			'https://www.instagram.com/darlingteatimecrafts_/',
		),
	);

	if ( has_custom_logo() ) {
		$logo_id  = get_theme_mod( 'custom_logo' );
		$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
		if ( $logo_url ) {
			$org['logo'] = $logo_url;
		}
	}

	$website = array(
		'@type'           => 'WebSite',
		'@id'             => $home_url . '#website',
		'url'             => $home_url,
		'name'            => $site_name,
		'description'     => get_bloginfo( 'description' ),
		'publisher'       => array( '@id' => $home_url . '#organization' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => $home_url . '?s={search_term_string}',
			'query-input' => 'required name=search_term_string',
		),
	);

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array( $org, $website ),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'darlingteatime_structured_data', 10 );

/**
 * Ensure attachment images always have a descriptive alt attribute fallback for SEO and accessibility.
 */
function darlingteatime_image_alt_fallback( $attr, $attachment ) {
	if ( empty( $attr['alt'] ) ) {
		$parent_id = wp_get_post_parent_id( $attachment->ID );
		$fallback  = $parent_id ? get_the_title( $parent_id ) : get_the_title( $attachment->ID );
		if ( $fallback ) {
			$attr['alt'] = $fallback;
		}
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'darlingteatime_image_alt_fallback', 10, 2 );
