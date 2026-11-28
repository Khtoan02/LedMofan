<?php
/**
 * Product category archive — light UI.
 *
 * @var WP_Term|null $current_term
 * @var string $category_name
 * @var string $description
 * @var array  $navigation_categories
 * @var array  $breadcrumbs
 * @var array  $latest_articles
 * @var array  $faq
 */

defined('ABSPATH') || exit;

$this->renderHeader($header_type ?? 'default');

$crumbs = [[__('Sản phẩm', 'ledmofan'), wc_get_page_permalink('shop')]];
foreach ($breadcrumbs ?? [] as $breadcrumb) {
    $crumbs[] = [$breadcrumb['name'], is_wp_error($breadcrumb['url']) ? null : $breadcrumb['url']];
}
$crumbs[] = [$category_name, null];

$parent_url = '';
if ($current_term instanceof WP_Term && $current_term->parent) {
    $parent_link = get_term_link((int) $current_term->parent, 'product_cat');
    $parent_url = is_wp_error($parent_link) ? '' : $parent_link;
}
$has_children = $current_term instanceof WP_Term && get_terms(['taxonomy' => 'product_cat', 'parent' => $current_term->term_id, 'fields' => 'ids', 'hide_empty' => true]);

$plain = trim(wp_strip_all_tags((string) $description));
$lead = $plain !== '' ? wp_trim_words($plain, 26, '…') : '';
?>
<main id="primary" class="overflow-x-clip">
  <?php
  $title = $category_name;
  $nav = $navigation_categories ?? [];
  $active_id = $current_term instanceof WP_Term ? (int) $current_term->term_id : 0;
  // Children are listed under the current term; siblings link back to their parent.
  $all_url = $has_children ? '' : $parent_url;
  $content_html = $plain !== '' ? apply_filters('the_content', $description) : '';
  $articles = $latest_articles ?? [];
  include __DIR__ . '/partials/listing.php';
  ?>
  <?php do_action('woocommerce_after_main_content'); ?>
</main>
<?php
$this->renderFooter($footer_type ?? 'default');
