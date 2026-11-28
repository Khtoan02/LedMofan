<?php
/**
 * Shop page (all LED Mofan products) — light UI.
 *
 * @var string $title
 * @var array  $navigation_categories
 * @var string $shop_description
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');
?>
<main id="primary" class="overflow-x-clip">
  <?php
  $title = $title ?: __('Sản phẩm', 'ledmofan');
  $lead = __('Màn hình LED, màn hình ghép và âm thanh cho mọi không gian.', 'ledmofan');
  $crumbs = [[$title, null]];
  $nav = $navigation_categories ?? [];
  $active_id = 0;
  $all_url = wc_get_page_permalink('shop');
  $shop_description = trim((string) ($shop_description ?? ''));
  $content_html = $shop_description !== '' ? apply_filters('the_content', $shop_description) : '';
  $faq = ['items' => []];
  $articles = [];
  include __DIR__ . '/partials/listing.php';
  ?>
</main>
<?php
$this->renderFooter($footer_type ?? 'default');
