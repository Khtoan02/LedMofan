<?php
/**
 * Product Loop Start
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/loop/loop-start.php.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$columns = wc_get_loop_prop( 'columns' );
$grid_class = 'grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-x-4 sm:gap-x-5 gap-y-10';
?>
<div class="grid <?php echo esc_attr( $grid_class ); ?> products columns-<?php echo esc_attr( $columns ); ?>">
