<?php
/**
 * Shared product listing (shop + product category) — light UI.
 *
 * @var string $title
 * @var string $lead
 * @var array  $crumbs        [[label, url]]
 * @var array  $nav           [{id,name,url}]
 * @var int    $active_id     current term id (0 = all)
 * @var string $all_url       "Tất cả" link
 * @var string $content_html  SEO description (trusted HTML)
 * @var array  $faq           {title,intro,items[{question,answer}]}
 * @var array  $articles
 */

defined('ABSPATH') || exit;

$nav = $nav ?? [];
$faq = $faq ?? ['items' => []];
$articles = $articles ?? [];
$active_id = (int) ($active_id ?? 0);

ledmofan_ui_page_hero([
    'title'  => esc_html($title),
    'lead'   => $lead ?? '',
    'crumbs' => $crumbs ?? [],
]);
?>

<section class="pb-[var(--ui-section)]">
  <div class="ui-container">

    <?php if ($nav): ?>
      <nav class="ui-scroller !grid-flow-col !auto-cols-max !gap-2 mb-8 sm:mb-10" aria-label="<?php esc_attr_e('Danh mục', 'ledmofan'); ?>" data-reveal>
        <?php if (!empty($all_url)): ?>
          <a href="<?php echo esc_url($all_url); ?>" class="ui-pill <?php echo $active_id === 0 ? 'is-active' : ''; ?>"><?php esc_html_e('Tất cả', 'ledmofan'); ?></a>
        <?php endif; ?>
        <?php foreach ($nav as $item): ?>
          <a href="<?php echo esc_url($item['url']); ?>" class="ui-pill <?php echo (int) $item['id'] === $active_id ? 'is-active' : ''; ?>"><?php echo esc_html(ledmofan_ui_short_cat($item['name'])); ?></a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>

    <div class="ui-shop">
      <?php
      if (woocommerce_product_loop()) {
          echo '<div class="ui-shop-toolbar">';
          echo '<p class="text-[14px] text-ui-muted">' . esc_html(sprintf(__('%d sản phẩm', 'ledmofan'), (int) wc_get_loop_prop('total'))) . '</p>';
          do_action('woocommerce_before_shop_loop');
          echo '</div>';

          woocommerce_product_loop_start();
          if (wc_get_loop_prop('total')) {
              while (have_posts()) {
                  the_post();
                  do_action('woocommerce_shop_loop');
                  wc_get_template_part('content', 'product');
              }
          }
          woocommerce_product_loop_end();
          do_action('woocommerce_after_shop_loop');
      } else {
          do_action('woocommerce_no_products_found');
      }
      ?>
    </div>
  </div>
</section>

<?php if (!empty($content_html) || !empty($faq['items'])): ?>
<section class="ui-section bg-white">
  <div class="ui-container grid lg:grid-cols-[1.2fr_1fr] gap-12 lg:gap-20 items-start">
    <?php if (!empty($content_html)): ?>
      <div x-data="{ open: false }" data-reveal>
        <p class="ui-eyebrow"><?php esc_html_e('Tìm hiểu thêm', 'ledmofan'); ?></p>
        <div class="relative overflow-hidden transition-[max-height] duration-700 ease-out" :class="open ? 'max-h-[9999px]' : 'max-h-[420px]'">
          <div class="ui-prose"><?php echo $content_html; ?></div>
          <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-white to-transparent pointer-events-none" x-show="!open" x-transition.opacity></div>
        </div>
        <button type="button" class="ui-btn ui-btn--light mt-6" @click="open = !open">
          <span x-text="open ? '<?php echo esc_js(__('Thu gọn', 'ledmofan')); ?>' : '<?php echo esc_js(__('Đọc tiếp', 'ledmofan')); ?>'"><?php esc_html_e('Đọc tiếp', 'ledmofan'); ?></span>
          <i class="ph ph-caret-down transition-transform duration-450 ease-out" :class="open && 'rotate-180'" aria-hidden="true"></i>
        </button>
      </div>
    <?php endif; ?>

    <?php if (!empty($faq['items'])): ?>
      <div data-reveal>
        <p class="ui-eyebrow"><?php esc_html_e('Hỏi đáp', 'ledmofan'); ?></p>
        <h2 class="ui-h2 !text-[clamp(1.6rem,1.3rem+1vw,2.25rem)]"><?php echo esc_html($faq['title'] ?: __('Câu hỏi thường gặp', 'ledmofan')); ?></h2>
        <?php if (!empty($faq['intro'])): ?><div class="ui-lead mt-3"><?php echo wp_kses_post($faq['intro']); ?></div><?php endif; ?>
        <div class="mt-6 border-t border-ui-line">
          <?php foreach ($faq['items'] as $item): ?>
            <details class="ui-faq">
              <summary><?php echo esc_html($item['question']); ?><i class="ph ph-plus" aria-hidden="true"></i></summary>
              <div class="ui-faq-body"><?php echo wp_kses_post($item['answer']); ?></div>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($articles): ?>
<section class="ui-section">
  <div class="ui-container">
    <?php ledmofan_ui_section_head(__('Kiến thức', 'ledmofan'), __('Bài viết liên quan', 'ledmofan'), __('Xem tất cả', 'ledmofan'), ledmofan_managed_page_url('blog')); ?>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-group>
      <?php foreach (array_slice($articles, 0, 4) as $article): ?>
        <?php $this->renderComponent('blog-card', [
            'title' => $article['title'] ?? '', 'permalink' => $article['url'] ?? '#',
            'thumbnail' => $article['thumbnail'] ?? '', 'date' => $article['date'] ?? '',
        ]); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php ledmofan_ui_cta(); ?>
