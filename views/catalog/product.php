<?php
/**
 * Single product wrapper — light UI. Layout lives in woocommerce/content-single-product.php.
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
?>
<main id="primary" class="overflow-x-clip">
  <?php
  while (have_posts()) {
      the_post();
      wc_get_template_part('content', 'single-product');
  }
  ?>
  <?php ledmofan_ui_cta(['class' => 'py-[var(--ui-section)]']); ?>
</main>
<?php $this->renderFooter($footer_type ?? 'default');
