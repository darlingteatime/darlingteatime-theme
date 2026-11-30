<?php
/**
 * Render the Custom Project Carousel block.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 */

// If WooCommerce is not active, don't render anything or show a warning.
if ( ! class_exists( 'WooCommerce' ) ) {
	if ( is_user_logged_in() ) {
		echo '<p>' . esc_html__( 'Please install and activate WooCommerce to use the Custom Project Carousel.', 'darlingteatime' ) . '</p>';
	}
	return;
}

// Fetch the Custom Project product by slug.
$product_slug = 'custom-project';

$args = array(
	'name'        => $product_slug,
	'post_type'   => 'product',
	'post_status' => 'publish',
	'numberposts' => 1,
);
$product_posts = get_posts( $args );

if ( empty( $product_posts ) ) {
	if ( is_user_logged_in() ) {
		echo '<p>' . esc_html__( 'Custom Project product not found.', 'darlingteatime' ) . '</p>';
	}
	return;
}

$product = wc_get_product( $product_posts[0]->ID );

if ( ! $product ) {
	return;
}

$image_ids = array();
$featured_image_id = $product->get_image_id();
if ( $featured_image_id ) {
    $image_ids[] = $featured_image_id;
}

$gallery_image_ids = $product->get_gallery_image_ids();
if ( ! empty( $gallery_image_ids ) ) {
    $image_ids = array_merge( $image_ids, $gallery_image_ids );
}

if ( empty( $image_ids ) ) {
	if ( is_user_logged_in() ) {
		echo '<p>' . esc_html__( 'No images found for the Custom Project product.', 'darlingteatime' ) . '</p>';
	}
	return;
}

$display_images = array_slice( $image_ids, 0, 4 );
$image_count    = count( $display_images );

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'wp-block-darlingteatime-custom-project-carousel dt-custom-project-showcase',
	)
);

$product_url  = $product->get_permalink();
$product_name = $product->get_name();

?>
<div <?php echo $wrapper_attributes; ?>>
	<div class="dt-custom-project-grid dt-cp-count-<?php echo esc_attr( $image_count ); ?>">
		<?php foreach ( $display_images as $image_id ) : ?>
			<a class="dt-custom-project-thumb" href="<?php echo esc_url( $product_url ); ?>" title="<?php echo esc_attr( $product_name ); ?>">
				<?php echo wp_get_attachment_image( $image_id, 'woocommerce_thumbnail' ); ?>
			</a>
		<?php endforeach; ?>
	</div>

	<div class="dt-custom-project-content">
		<div class="dt-custom-project-mediums" aria-label="<?php esc_attr_e( 'Available mediums', 'darlingteatime' ); ?>">
			<span class="dt-medium-pill"><?php esc_html_e( '3D Printing', 'darlingteatime' ); ?></span>
			<span class="dt-medium-pill"><?php esc_html_e( 'Crochet', 'darlingteatime' ); ?></span>
			<span class="dt-medium-pill"><?php esc_html_e( 'Sewing', 'darlingteatime' ); ?></span>
		</div>

		<h2 class="dt-custom-project-heading"><?php echo esc_html( $product_name ); ?></h2>

		<p class="dt-custom-project-description">
			<?php esc_html_e( 'Custom project can be anything you want made in the mediums I use (3D printing, crochet & sewing).', 'darlingteatime' ); ?>
		</p>

		<div class="dt-custom-project-actions">
			<a class="dt-custom-project-cta" href="<?php echo esc_url( $product_url ); ?>">
				<?php esc_html_e( 'Request a Custom Project', 'darlingteatime' ); ?>
			</a>
		</div>
	</div>
</div>
