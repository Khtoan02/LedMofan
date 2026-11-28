<?php
/**
 * Related Products Template Override for LED Mofan Theme
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     3.9.0
 *
 * @var array $related_products
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( $related_products ) : ?>

	<section class="related products mt-16 pt-10 border-t border-gray-200/80 relative">
		<!-- Background ambient glow -->
		<div class="absolute -top-12 left-1/2 -translate-x-1/2 w-[500px] h-48 bg-mofan-cyan/5 rounded-full blur-3xl pointer-events-none -z-10"></div>

		<!-- Section Header -->
		<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 lg:mb-10">
			<div>
				<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-50 border border-mofan-cyan/30 text-mofan-cyan text-[11px] font-extrabold uppercase tracking-widest mb-2.5 shadow-xs">
					<i class="ph-bold ph-squares-four text-xs" aria-hidden="true"></i> Gợi Ý Dự Án
				</div>
				<h2 class="text-2xl lg:text-3xl font-extrabold text-gray-900 tracking-tight">Sản Phẩm Cùng Phân Khúc</h2>
				<p class="text-xs lg:text-sm text-gray-500 font-medium mt-1">Các giải pháp màn hình LED chất lượng cao được nhiều công trình lựa chọn</p>
			</div>
			
			<div class="hidden sm:flex items-center gap-2 pb-1" aria-hidden="true">
				<span class="w-10 h-1 bg-mofan-cyan rounded-full"></span>
				<span class="w-2.5 h-1 bg-cyan-200 rounded-full"></span>
				<span class="w-1.5 h-1 bg-cyan-100 rounded-full"></span>
			</div>
		</div>

		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 lg:gap-7">
			<?php foreach ( $related_products as $related_product ) : ?>

				<?php
				$post_object = get_post( $related_product->get_id() );

				setup_postdata( $GLOBALS['post'] =& $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

				wc_get_template_part( 'content', 'product' );
				?>

			<?php endforeach; ?>
		</div>

	</section>
	<?php
endif;

wp_reset_postdata();
