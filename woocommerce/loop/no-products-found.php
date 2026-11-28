<?php
/**
 * Displayed when no products are found matching the current query
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/loop/no-products-found.php.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.8.0
 */

defined('ABSPATH') || exit;
?>
<div class="woocommerce-no-products-found ui-card p-10 sm:p-14 text-center">
    <span class="grid place-items-center w-14 h-14 mx-auto rounded-2xl bg-brand-50 text-brand-600"><i class="ph ph-package text-[28px]" aria-hidden="true"></i></span>
    <h3 class="ui-h3 mt-6"><?php esc_html_e('Danh mục đang được cập nhật', 'ledmofan'); ?></h3>
    <p class="mt-2 text-[15px] text-ui-muted max-w-md mx-auto"><?php esc_html_e('Liên hệ để được tư vấn sản phẩm phù hợp với không gian của bạn.', 'ledmofan'); ?></p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="ui-btn ui-btn--light"><?php esc_html_e('Xem danh mục khác', 'ledmofan'); ?></a>
        <a href="<?php echo esc_url(LEDMOFAN_HOTLINE_TEL); ?>" class="ui-btn ui-btn--primary"><i class="ph ph-phone" aria-hidden="true"></i><?php echo esc_html(LEDMOFAN_HOTLINE); ?></a>
    </div>
</div>
