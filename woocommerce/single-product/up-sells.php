<?php
/**
 * Single Product Up-Sells Template Override for LED Mofan Theme
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     4.0.0
 *
 * @var array $upsells
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( $upsells ) : ?>

	<section class="ui-section bg-white">
		<div class="ui-container">
			<?php ledmofan_ui_section_head(__('Gợi ý', 'ledmofan'), __('Có thể bạn quan tâm', 'ledmofan')); ?>
			<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-x-4 sm:gap-x-5 gap-y-10" data-reveal-group>
				<?php foreach ( $upsells as $item_product ) :
					$post_object = get_post( $item_product->get_id() );
					setup_postdata( $GLOBALS['post'] =& $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					wc_get_template_part( 'content', 'product' );
				endforeach; ?>
			</div>
		</div>
	</section>
	<?php
endif;

wp_reset_postdata();
