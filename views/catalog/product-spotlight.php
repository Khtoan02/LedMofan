<?php
/**
 * Spotlight layout for individually selected WooCommerce products.
 *
 * @var string $header_type
 * @var string $footer_type
 */

defined('ABSPATH') || exit;

global $product;

$product_id = get_queried_object_id();
$product    = function_exists('wc_get_product') ? wc_get_product($product_id) : false;

if (!$product) {
    $this->render('catalog/product', compact('header_type', 'footer_type'));
    return;
}

$this->renderHeader($header_type ?? 'default');

$image_url = get_the_post_thumbnail_url($product_id, 'full') ?: wc_placeholder_img_src('woocommerce_single');
?>

<main class="bg-white text-slate-800 pt-36 md:pt-64">
    <section class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-b from-slate-50 via-cyan-50/20 to-white">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <img src="<?php echo esc_url($image_url); ?>" alt="" class="h-full w-full object-cover blur-md scale-105">
        </div>
        <div class="absolute inset-0 mofan-tech-grid opacity-15 pointer-events-none"></div>

        <div class="relative z-10 mx-auto grid max-w-[1440px] grid-cols-1 items-center gap-10 px-4 py-16 lg:grid-cols-2 lg:px-8 lg:py-24">
            <div>
                <span class="inline-flex rounded-full border border-cyan-200 bg-cyan-50 px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.2em] text-mofan-cyan shadow-xs">
                    <?php echo esc_html__('Sản phẩm nổi bật', 'ledmofan'); ?>
                </span>
                <h1 class="mt-6 text-4xl font-black leading-tight sm:text-6xl text-slate-900">
                    <?php echo esc_html($product->get_name()); ?>
                </h1>
                <?php if ($product->get_short_description()) : ?>
                    <div class="mt-6 max-w-2xl text-base leading-8 text-slate-600">
                        <?php echo wp_kses_post(apply_filters('woocommerce_short_description', $product->get_short_description())); ?>
                    </div>
                <?php endif; ?>
                <?php if ($product->get_price_html()) : ?>
                    <div class="mt-7 text-2xl font-extrabold text-mofan-cyan">
                        <?php echo wp_kses_post($product->get_price_html()); ?>
                    </div>
                <?php endif; ?>
                <a href="#chi-tiet-san-pham" class="mt-8 inline-flex items-center rounded-full bg-mofan-cyan px-7 py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-mofan-cyanDark hover:shadow-cyan-500/25">
                    <?php echo esc_html__('Xem cấu hình và báo giá', 'ledmofan'); ?>
                </a>
            </div>

            <div class="relative mx-auto w-full max-w-xl">
                <div class="absolute inset-8 rounded-full bg-mofan-cyan/15 blur-3xl pointer-events-none"></div>
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" class="relative aspect-square w-full rounded-3xl border border-slate-200 object-cover shadow-xl bg-white">
            </div>
        </div>
    </section>

    <section id="chi-tiet-san-pham" class="bg-[#FAFAFA] py-16 text-slate-800">
        <div class="mx-auto max-w-[1440px] px-4 lg:px-8">
            <div class="mb-6 text-xs text-slate-500">
                <?php do_action('woocommerce_before_main_content'); ?>
            </div>
            <div class="woocommerce-content-container">
                <?php woocommerce_content(); ?>
            </div>
            <?php do_action('woocommerce_after_main_content'); ?>
        </div>
    </section>
</main>

<?php $this->renderFooter($footer_type ?? 'default'); ?>
