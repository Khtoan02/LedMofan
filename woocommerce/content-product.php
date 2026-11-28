<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$terms = get_the_terms( $product->get_id(), 'product_cat' );
$category_name = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->name : __('Màn hình LED', 'ledmofan');

// Instantiate controller to render the component
$controller = new \LedMofan\Theme\Controllers\ProductController();
?>
<div <?php wc_product_class('h-full list-none', $product); ?>>
    <?php
    // Only real data: pitch comes from product meta or the title, never a default.
    $controller->renderComponent('product-card', [
        'title'     => get_the_title(),
        'permalink' => get_permalink(),
        'image_id'  => (int) $product->get_image_id(),
        'category'  => $category_name,
        'post_id'   => $product->get_id(),
        'sizes'     => '(max-width: 640px) 46vw, (max-width: 1024px) 30vw, 300px',
    ]);
    ?>
</div>
