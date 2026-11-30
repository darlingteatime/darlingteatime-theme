<?php
/**
 * Title: Header
 * Slug: twentytwentyfive/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Site header with site title, navigation, customer account, mini-cart, and search.
 *
 * @package WordPress
 * @subpackage Darling_Teatime
 */

?>
<!-- wp:group {"align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull">
	<!-- wp:group {"layout":{"type":"constrained"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
			<!-- wp:site-title {"textAlign":"center","level":0} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:navigation {"overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"center"}} -->
				<!-- wp:navigation-link {"label":"FAQs","url":"/faq/"} /-->

				<!-- wp:navigation-submenu {"label":"Shop","url":"/shop/"} -->
					<!-- wp:navigation-link {"label":"Shop All","url":"/shop/"} /-->

					<!-- wp:navigation-submenu {"label":"Jewelry","url":"/product-category/jewelry/"} -->
						<!-- wp:navigation-link {"label":"Rings","url":"/product-category/jewelry/ring/"} /-->
						<!-- wp:navigation-link {"label":"Earrings","url":"/product-category/jewelry/earrings/"} /-->
						<!-- wp:navigation-link {"label":"Necklaces","url":"/product-category/jewelry/necklace/"} /-->
						<!-- wp:navigation-link {"label":"Bracelets","url":"/product-category/jewelry/bracelet/"} /-->
					<!-- /wp:navigation-submenu -->

					<!-- wp:navigation-submenu {"label":"Clothing","url":"/product-category/clothing/"} -->
						<!-- wp:navigation-link {"label":"Dresses","url":"/product-category/clothing/dresses/"} /-->
						<!-- wp:navigation-link {"label":"Bloomers","url":"/product-category/clothing/bloomers/"} /-->
						<!-- wp:navigation-link {"label":"Skirts","url":"/product-category/clothing/skirt/"} /-->
						<!-- wp:navigation-link {"label":"Tops","url":"/product-category/clothing/tops/"} /-->
						<!-- wp:navigation-link {"label":"Aprons","url":"/product-category/clothing/aprons/"} /-->
					<!-- /wp:navigation-submenu -->
				<!-- /wp:navigation-submenu -->

				<!-- wp:navigation-submenu {"label":"My account","url":"/my-account/"} -->
					<!-- wp:navigation-link {"label":"Privacy Policy","url":"/privacy-policy/"} /-->
					<!-- wp:navigation-link {"label":"Login","url":"/my-account/"} /-->
				<!-- /wp:navigation-submenu -->

				<!-- wp:navigation-link {"label":"Checkout","url":"/checkout/"} /-->
			<!-- /wp:navigation -->

			<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","style":{"typography":{"fontSize":"1rem"}}} /-->

			<!-- wp:woocommerce/mini-cart {"style":{"typography":{"fontSize":"1rem"}}} /-->

			<!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search","buttonPosition":"button-only","width":220,"widthUnit":"px"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
